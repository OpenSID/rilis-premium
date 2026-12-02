<?php

namespace OpenSID\LaravelFilemanager\Http\Controllers;

use Illuminate\Contracts\Cache\LockProvider;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Log;
use OpenSID\LaravelFilemanager\Exceptions\UnsafePathException;
use OpenSID\LaravelFilemanager\Jobs\GenerateThumbnail;
use OpenSID\LaravelFilemanager\Services\AuditLogger;
use OpenSID\LaravelFilemanager\Services\FileContentValidator;
use OpenSID\LaravelFilemanager\Services\FilenameSanitizer;
use OpenSID\LaravelFilemanager\Services\FilesystemManager;
use OpenSID\LaravelFilemanager\Services\PathGuard;
use OpenSID\LaravelFilemanager\Services\ThumbnailGenerator;
use OpenSID\LaravelFilemanager\Support\FilemanagerConfig;
use OpenSID\LaravelFilemanager\Support\ResolvesFilemanagerContext;

/**
 * Replaces rfm/upload.php + rfm/UploadHandler.php (the 1600-line blueimp
 * jQuery-File-Upload PHP handler). Returns the same blueimp-compatible JSON
 * shape ({"files": [{name, size, url, thumbnailUrl, error?}]}) so the
 * existing jquery.fileupload-ui.js widget (unchanged) renders results as-is.
 *
 * The legacy JS bundle initialises the widget with maxChunkSize:2097152
 * (rfm/js/include.js, makeUploader()) — any file over 2MB arrives as a
 * sequence of Content-Range chunked requests, not a single upload. Since
 * that bundle is kept unmodified (see routes/filemanager.php), this
 * controller has to speak that chunk protocol: chunks are appended to a
 * local staging file keyed by session+user+folder+filename and only handed to
 * Storage/ThumbnailGenerator once the final chunk lands.
 *
 * Dropped vs. upstream: URL-based upload (fetching a remote file by URL) is
 * not supported at all — this app's existing rfm/config/config.php already
 * had 'url_upload' => false, the upload panel view never renders the
 * URL-upload tab, and a request carrying only `url` (no `files`) simply
 * yields an empty result. There is deliberately no config switch for it.
 */
class UploadController extends Controller
{
    use ResolvesFilemanagerContext;

    public function __construct(
        protected FilesystemManager $files,
        protected FilenameSanitizer $names,
        protected ThumbnailGenerator $thumbnails,
        protected FilemanagerConfig $config,
        protected FileContentValidator $contentValidator,
    ) {}

    /**
     * Single entry point for the upload route (a controller method, unlike a
     * closure, keeps the routes cacheable with route:cache).
     */
    public function handle(Request $request): JsonResponse
    {
        return $request->isMethod('GET') ? $this->index($request) : $this->store($request);
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json(['files' => []]);
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize('filemanager.upload', $this->filemanagerContext());

        try {
            $folder = trim(str_replace('\\', '/', (string) $request->input('fldr', '')), '/');

            // Strip the disk root / media path prefix if mistakenly passed. Matched on whole
            // segments, so a folder like 'media-extra' under disk root '.../media' is kept.
            $relativeDiskRoot = $this->config->relativeDiskRoot();
            if ($relativeDiskRoot !== '') {
                $folder = FilemanagerConfig::stripPathPrefix($folder, $relativeDiskRoot) ?? $folder;
            }

            PathGuard::assertSafe($folder);
            PathGuard::assertInsideBaseFolder($folder, $this->config->baseFolder());
        } catch (UnsafePathException) {
            return response()->json(['files' => [['error' => trans('filemanager::filemanager.wrong path')]]]);
        }

        // The local Flysystem driver creates missing parent directories on
        // put(), so an upload to fldr=media/new/sub would silently create
        // folders that never got protectDirectory()'s .htaccess/index.html
        // (only makeDirectory() stamps those). Folders must be created
        // through the "new folder" action first.
        if ($folder !== '' && ! $this->files->isDirectory($folder)) {
            return response()->json(['files' => [['error' => trans('filemanager::filemanager.wrong path')]]]);
        }

        $uploaded = $request->file('files', []);
        $results = [];

        foreach ((is_array($uploaded) ? $uploaded : [$uploaded]) as $file) {
            // Nested input (files[a][b]) yields arrays, not uploads.
            if (! $file instanceof UploadedFile) {
                continue;
            }

            // A file PHP itself rejected (upload_max_filesize, partial
            // upload, no tmp dir, ...) used to be dropped from the response,
            // leaving the widget with files: [] and no reason why.
            if (! $file->isValid()) {
                $results[] = [
                    'name' => $this->names->sanitize($file->getClientOriginalName()),
                    'error' => $this->uploadErrorMessage($file),
                ];

                continue;
            }

            try {
                $results[] = $this->handleUpload($request, $file, $folder);
            } catch (\Throwable $e) {
                // Disks with 'throw' => true (S3/SFTP/...) raise instead of
                // returning false; keep the blueimp contract (HTTP 200 +
                // per-file "error") instead of a 500 the widget can't show.
                report($e);
                $results[] = [
                    'name' => $this->names->sanitize($file->getClientOriginalName()),
                    'error' => trans('filemanager::filemanager.storage_error'),
                ];
            }
        }

        return response()->json(['files' => $results]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function handleUpload(Request $request, UploadedFile $file, string $folder): array
    {
        $originalName = $this->names->sanitize($file->getClientOriginalName());
        $extension = mb_strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        $type = $request->filled('type') ? (int) $request->input('type') : null;
        $allowedExtensions = $this->config->allowedExtensionsForType($type);

        if (! in_array($extension, $allowedExtensions, true) || ! $this->config->isExtensionAllowed($extension) || ! $this->config->isFilenameSafe($originalName)) {
            return ['name' => $originalName, 'error' => trans('filemanager::filemanager.wrong extension')];
        }

        $range = $this->parseContentRange($request);

        if ($range === null) {
            if ($file->getSize() > $this->config->maxUploadSizeBytes()) {
                return ['name' => $originalName, 'error' => trans('filemanager::filemanager.max_size_reached', ['size' => $this->config->maxUploadSizeMb()])];
            }

            if ($this->exceedsTotalSize((int) $file->getSize())) {
                return ['name' => $originalName, 'error' => $this->totalSizeError()];
            }

            return $this->finalize($file->getRealPath(), $originalName, $folder);
        }

        [$start, $end, $total] = $range;

        if ($total > $this->config->maxUploadSizeBytes()) {
            return ['name' => $originalName, 'error' => trans('filemanager::filemanager.max_size_reached', ['size' => $this->config->maxUploadSizeMb()])];
        }

        // Checked on the first chunk (against the declared total) so a
        // client doesn't stream megabytes into staging only to be refused
        // at the end; finalize() re-checks against the real byte count.
        if ($start === 0 && $this->exceedsTotalSize($total)) {
            return ['name' => $originalName, 'error' => $this->totalSizeError()];
        }

        $stagingPath = $this->stagingPath($request, $folder, $originalName);
        File::ensureDirectoryExists(dirname($stagingPath));

        // Each new upload opens a staging file that is only validated at the
        // end; cap how many may be open at once so they cannot fill the disk.
        if ($start === 0 && ! is_file($stagingPath) && $this->stagingFileCount() >= $this->config->maxStagingFiles()) {
            return ['name' => $originalName, 'error' => trans('filemanager::filemanager.too_many_uploads')];
        }

        // Chunks must arrive in order and be contiguous: the new chunk has
        // to start exactly where the staging file currently ends. This
        // stops a client from (a) piling far more bytes into staging than
        // `total` claims — an 8 MB "total" streamed as 50×8 MB chunks would
        // otherwise fill the disk — and (b) rewinding/overlapping an
        // already-validated region.
        clearstatcache(true, $stagingPath);
        $currentSize = ($start > 0 && is_file($stagingPath)) ? (int) filesize($stagingPath) : 0;

        // A mismatch is rejected without touching the staging file: a
        // duplicated or retried request must not destroy the progress of
        // the upload that is actually in flight.
        if ($start !== $currentSize) {
            return ['name' => $originalName, 'error' => trans('filemanager::filemanager.wrong path')];
        }

        // Stream the chunk onto the staging file instead of loading it into
        // memory with file_get_contents().
        $chunk = fopen($stagingPath, $start === 0 ? 'wb' : 'ab');
        $incoming = fopen($file->getRealPath(), 'rb');
        if ($incoming !== false) {
            stream_copy_to_stream($incoming, $chunk);
            fclose($incoming);
        }
        fclose($chunk);

        clearstatcache(true, $stagingPath);
        if (filesize($stagingPath) > min($total, $this->config->maxUploadSizeBytes())) {
            @unlink($stagingPath);

            return ['name' => $originalName, 'error' => trans('filemanager::filemanager.max_size_reached', ['size' => $this->config->maxUploadSizeMb()])];
        }

        if ($end + 1 < $total) {
            return ['name' => $originalName, 'size' => $end + 1];
        }

        try {
            return $this->finalize($stagingPath, $originalName, $folder);
        } finally {
            @unlink($stagingPath);
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function finalize(string $localPath, string $originalName, string $folder): array
    {
        $extension = mb_strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        // The filename-only checks in handleUpload() happen before a
        // chunked upload's bytes even exist locally — this is the one
        // place both the single-shot and chunked paths converge with the
        // full file on disk, so it's the only place content can actually
        // be verified against what the extension claims.
        if ($this->thumbnails->isImage($originalName) && $this->contentValidator->exceedsPixelLimit($localPath)) {
            return ['name' => $originalName, 'error' => trans('filemanager::filemanager.image_too_large', ['pixels' => $this->config->maxImageMegapixelsLabel()])];
        }

        $rejection = $this->contentValidator->rejectionReason($localPath, $extension);
        if ($rejection !== null) {
            // A wrong extension and hidden script content are different
            // problems for whoever is uploading; say which one it is.
            $key = $rejection === FileContentValidator::REJECTED_CONTENT ? 'file_dangerous' : 'wrong extension';

            return ['name' => $originalName, 'error' => trans('filemanager::filemanager.'.$key)];
        }

        if ($this->exceedsTotalSize((int) filesize($localPath))) {
            return ['name' => $originalName, 'error' => $this->totalSizeError()];
        }

        $disk = $this->files->disk();
        $target = trim($folder.'/'.$originalName, '/');

        $stored = false;
        // uniquePath() + put() is check-then-act: two parallel uploads of
        // the same name could both see "free" and overwrite each other.
        // Serialise them per target path so the second one sees the first
        // one's file and picks the next "_N" suffix instead.
        $path = $this->withPathLock($target, function () use ($disk, $target, $localPath, &$stored) {
            $path = $this->uniquePath($disk, $target);

            $stream = fopen($localPath, 'r');
            $stored = $disk->put($path, $stream);
            if (is_resource($stream)) {
                fclose($stream);
            }

            return $path;
        });

        // 'throw' => false disks report failure by returning false
        if ($stored === false) {
            return ['name' => $originalName, 'error' => trans('filemanager::filemanager.storage_error')];
        }

        app(AuditLogger::class)->record('upload', [$path]);

        $entry = [
            'name' => basename($path),
            'size' => filesize($localPath),
            'url' => $this->files->url($path),
        ];

        if ($this->thumbnails->isImage($path)) {
            $queue = config('filemanager.thumbnail_queue', false);

            if ($queue) {
                // Off the request: the upload response returns as soon as
                // the original is stored; the grid shows the file-type icon
                // until the worker has written the thumbnail.
                $job = new GenerateThumbnail($this->config->disk(), $path, $this->config->thumbsDisk(), $path);
                if (is_string($queue)) {
                    $job->onQueue($queue);
                }
                dispatch($job);
            } elseif ($this->thumbnails->make($this->config->disk(), $path, $this->config->thumbsDisk(), $path)) {
                $entry['thumbnailUrl'] = $this->files->thumbUrl($path);
            }
        }

        return $entry;
    }

    protected function uploadErrorMessage(UploadedFile $file): string
    {
        $key = 'filemanager::filemanager.Upload_error_messages.'.$file->getError();

        return Lang::has($key) ? trans($key) : $file->getErrorMessage();
    }

    /**
     * @return array{int, int, int}|null
     */
    protected function parseContentRange(Request $request): ?array
    {
        $header = $request->header('Content-Range');

        if (! $header || ! preg_match('/bytes\s+(\d+)-(\d+)\/(\d+)/', $header, $matches)) {
            return null;
        }

        return [(int) $matches[1], (int) $matches[2], (int) $matches[3]];
    }

    /**
     * Keyed by session + user as well as folder+name: two operators
     * uploading "foto.jpg" into the same folder at the same time must not
     * append into (and corrupt or hijack) each other's staging file.
     * Leftovers from abandoned uploads are swept by filemanager:prune-chunks.
     */
    protected function stagingFileCount(): int
    {
        return count(glob($this->config->chunkStagingDirectory().'/*') ?: []);
    }

    protected function stagingPath(Request $request, string $folder, string $name): string
    {
        $sessionId = $request->hasSession() ? $request->session()->getId() : '';
        $userId = (string) ($request->user()?->getAuthIdentifier() ?? '');

        return $this->config->chunkStagingDirectory().'/'.sha1($sessionId.'|'.$userId.'|'.$folder.'|'.$name);
    }

    /**
     * Enforces config('filemanager.max_total_size') — the combined size of
     * everything under the base folder, including the incoming bytes.
     */
    protected function exceedsTotalSize(int $incomingBytes): bool
    {
        $limit = $this->config->maxTotalSizeBytes();

        if ($limit === false) {
            return false;
        }

        [$used] = $this->files->directoryStats($this->config->baseFolder());

        return $used + $incomingBytes > $limit;
    }

    protected function totalSizeError(): string
    {
        return trans('filemanager::filemanager.max_total_size_reached', ['size' => (int) config('filemanager.max_total_size')]);
    }

    /**
     * Runs $callback while holding a cache lock on $path when the default
     * cache store supports atomic locks (file, redis, database, array…).
     * If the store can't lock, or the lock can't be acquired in time, the
     * callback still runs — unlocked, i.e. the pre-existing behaviour —
     * rather than failing an otherwise valid upload.
     *
     * @template T
     *
     * @param  callable(): T  $callback
     * @return T
     */
    protected function withPathLock(string $path, callable $callback): mixed
    {
        $store = Cache::getStore();

        if (! $store instanceof LockProvider) {
            return $callback();
        }

        $lock = $store->lock('filemanager:upload:'.sha1($this->config->disk().'|'.mb_strtolower($path)), 30);

        try {
            $lock->block(10);
        } catch (LockTimeoutException) {
            Log::warning('[filemanager] Lock unggahan tidak didapat dalam 10 detik untuk "'.$path.'"; dilanjutkan tanpa lock.');

            return $callback();
        }

        try {
            return $callback();
        } finally {
            $lock->release();
        }
    }

    /**
     * Free name for $path: itself, or "name_N.ext" with the lowest free N.
     * One exists() for the common no-collision case; on a collision the
     * folder is listed once instead of probing exists() per candidate,
     * which on a remote disk (S3/FTP) was one round-trip per "_N" tried.
     */
    protected function uniquePath(Filesystem $disk, string $path): string
    {
        if (! $disk->exists($path)) {
            return $path;
        }

        $info = pathinfo($path);
        $dir = $info['dirname'] === '.' ? '' : $info['dirname'].'/';
        $extension = isset($info['extension']) ? '.'.$info['extension'] : '';

        // Compared case-insensitively so a case-insensitive disk (Windows,
        // macOS) never gets "Foto_1.jpg" when "foto_1.jpg" already exists.
        $taken = array_flip(array_map('mb_strtolower', $disk->files(rtrim($dir, '/'))));
        $i = 1;

        do {
            $candidate = "{$dir}{$info['filename']}_{$i}{$extension}";
            $i++;
        } while (isset($taken[mb_strtolower($candidate)]));

        return $candidate;
    }
}
