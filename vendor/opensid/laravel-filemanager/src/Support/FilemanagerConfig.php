<?php

namespace OpenSID\LaravelFilemanager\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use OpenSID\LaravelFilemanager\Exceptions\UnsafePathException;

class FilemanagerConfig
{
    /**
     * Whitelist for the user-controlled list state stored in the session.
     * Anything else (including array input like sort_by[]=x, which used to
     * reach DialogController::sortEntries(string) and fatal with a 500)
     * collapses to the default.
     */
    public const SORT_FIELDS = ['name', 'date', 'size', 'extension'];

    public const VIEW_TYPES = [0, 1, 2];

    /** Ukuran potongan bawaan blueimp (2 MiB). */
    public const DEFAULT_CHUNK_SIZE = 2097152;

    /** Potongan terkecil yang masih wajar (256 KiB). */
    public const MIN_CHUNK_SIZE = 262144;

    /** Ruang untuk header multipart dan field form per request (128 KiB). */
    public const CHUNK_OVERHEAD_RESERVE = 131072;

    /**
     * Per-instance memo for values derived from config() that are asked for
     * many times per request (list(), every PathGuard check, every upload).
     * The class is resolved fresh from the container (not a singleton), so
     * a runtime config()->set() is still picked up by the next instance.
     */
    protected ?string $baseFolderMemo = null;

    /** @var array<string, array<int, string>> */
    protected array $extensionsMemo = [];

    public function disk(): string
    {
        return (string) config('filemanager.disk', 'filemanager');
    }

    public function thumbsDisk(): string
    {
        return (string) config('filemanager.thumbs_disk', 'filemanager_thumbs');
    }

    public function baseFolder(): string
    {
        return $this->baseFolderMemo ??= $this->resolveBaseFolder();
    }

    protected function resolveBaseFolder(): string
    {
        $baseFolder = trim(str_replace('\\', '/', (string) config('filemanager.base_folder', '')), '/');
        if ($baseFolder === '') {
            return '';
        }

        try {
            $diskRoot = $this->diskRoot();

            // If the disk root already points to or ends with base_folder, relative baseFolder is disk root ('')
            if ($diskRoot !== '' && ($diskRoot === $baseFolder || str_ends_with($diskRoot, '/'.$baseFolder))) {
                $this->warnBaseFolderWidened($baseFolder);

                return '';
            }

            // If base_folder was written relative to base_path() and starts with the disk root
            // (e.g. disk root base_path('desa/upload'), base_folder='desa/upload/media' => 'media').
            // Matched on whole segments: disk root '.../media' must not eat 'media-extra/x'.
            $relativeDiskRoot = $this->relativeDiskRoot();
            if ($relativeDiskRoot !== '') {
                $stripped = self::stripPathPrefix($baseFolder, $relativeDiskRoot);
                if ($stripped !== null) {
                    return $stripped;
                }
            }
        } catch (\Throwable) {
        }

        return $baseFolder;
    }

    /**
     * base_folder that equals the end of the disk root is read as "the whole
     * disk". That is intended for installs that repeat the root, but it is
     * also what an operator who wanted a sub-folder of the same name gets, so
     * say so once.
     */
    protected function warnBaseFolderWidened(string $baseFolder): void
    {
        static $warned = false;

        if ($warned) {
            return;
        }

        $warned = true;

        try {
            Log::warning('[filemanager] base_folder "'.$baseFolder.'" sama dengan akhiran root disk, sehingga dianggap seluruh disk. Bila yang dimaksud adalah sub-folder dengan nama itu, ubah root disk atau nama folder.');
        } catch (\Throwable) {
        }
    }

    /**
     * Disk root relative to base_path() (or the full root when the disk lives
     * outside the project), '/'-separated without surrounding slashes. Lets a
     * path written relative to the project be mapped onto the disk.
     */
    public function relativeDiskRoot(): string
    {
        $diskRoot = $this->diskRoot();
        $basePath = trim(str_replace('\\', '/', (string) base_path()), '/');

        return self::stripPathPrefix($diskRoot, $basePath) ?? $diskRoot;
    }

    /**
     * Remainder of $path below $prefix, or null when $path is neither $prefix
     * itself nor inside it. Matches on whole segments only, so prefix 'desa'
     * does not match 'desa2' and 'media' does not match 'media-extra/x'.
     */
    public static function stripPathPrefix(string $path, string $prefix): ?string
    {
        $path = trim($path, '/');
        $prefix = trim($prefix, '/');

        if ($prefix === '') {
            return $path;
        }

        if ($path === $prefix) {
            return '';
        }

        return str_starts_with($path, $prefix.'/')
            ? substr($path, strlen($prefix) + 1)
            : null;
    }

    protected function diskRoot(): string
    {
        $diskConfig = config('filesystems.disks.'.$this->disk(), []);

        return trim(str_replace('\\', '/', (string) ($diskConfig['root'] ?? '')), '/');
    }

    /**
     * Normalised config('filemanager.allowed_origins'): only well-formed
     * "scheme://host[:port]" entries survive, lower-cased and without a
     * trailing slash, so they are safe to drop verbatim into a
     * Content-Security-Policy header and to compare against a request's
     * Origin/Referer.
     *
     * @return list<string>
     */
    public function allowedOrigins(): array
    {
        $origins = [];

        foreach ((array) config('filemanager.allowed_origins', []) as $origin) {
            $origin = strtolower(rtrim(trim((string) $origin), '/'));

            if (preg_match('#^https?://[a-z0-9.-]+(:\d{1,5})?$#', $origin)) {
                $origins[] = $origin;
            }
        }

        return array_values(array_unique($origins));
    }

    /**
     * @return array<int, string>
     */
    public function allowedExtensions(): array
    {
        return $this->extensionsMemo['all'] ??= array_merge(...array_values(config('filemanager.extensions', [])));
    }

    /**
     * @return array<int, string>
     */
    public function allowedExtensionsForType(?int $type = null): array
    {
        return match ($type) {
            1 => $this->extensionsMemo['image'] ??= config('filemanager.extensions.image', []),
            3 => $this->extensionsMemo['video'] ??= config('filemanager.extensions.video', []),
            default => $this->allowedExtensions(),
        };
    }

    public function acceptAttributeForType(?int $type = null): string
    {
        $exts = $this->allowedExtensionsForType($type);

        return implode(',', array_map(fn ($ext) => '.'.ltrim($ext, '.'), $exts));
    }

    public function isExtensionBlacklisted(string $extension): bool
    {
        return in_array(mb_strtolower(ltrim($extension, '.')), config('filemanager.blacklisted_extensions', []), true);
    }

    public function isExtensionAllowed(string $extension): bool
    {
        $extension = mb_strtolower(ltrim($extension, '.'));

        if ($this->isExtensionBlacklisted($extension)) {
            return false;
        }

        if ($extension === '') {
            return false;
        }

        return in_array($extension, $this->allowedExtensions(), true);
    }

    /**
     * Defense-in-depth against double-extension tricks (e.g. "shell.php.jpg")
     * that pass isExtensionAllowed() (which only looks at the final
     * extension) but embed a blacklisted extension as a middle segment —
     * relevant on servers with legacy multiviews-style execution behaviour.
     * Checked in addition to, not instead of, isExtensionAllowed().
     */
    public function isFilenameSafe(string $filename): bool
    {
        $segments = explode('.', $filename);
        array_pop($segments); // the real, already-validated final extension

        $blacklist = config('filemanager.blacklisted_extensions', []);

        foreach ($segments as $segment) {
            if (in_array(mb_strtolower($segment), $blacklist, true)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Whitelist check for an EXISTING file the user wants to download,
     * copy or move (as opposed to isExtensionAllowed(), which gates new
     * uploads/renames). Editable text extensions are only accepted while
     * text editing is enabled, since that is the only way such files are
     * meant to end up inside the filemanager. A blacklist alone is not
     * enough here: ".env", ".sql", ".log", ".pem" … are not blacklisted.
     */
    public function isExtensionAccessible(string $extension): bool
    {
        $extension = mb_strtolower(ltrim($extension, '.'));

        if ($extension === '' || $this->isExtensionBlacklisted($extension) || $this->isHiddenExtension($extension)) {
            return false;
        }

        if ($this->isExtensionAllowed($extension)) {
            return true;
        }

        return config('filemanager.text_editing_enabled') && $this->isEditableTextExtension($extension);
    }

    /**
     * Same rules deleteFile/renameFile apply, bundled for download and
     * clipboard copy/cut/paste: hidden/protective files (.htaccess,
     * index.html, …) stay put and non-whitelisted extensions are refused.
     */
    public function isFileAccessible(string $name): bool
    {
        return ! $this->isHiddenFile($name)
            && $this->isFilenameSafe($name)
            && $this->isExtensionAccessible(pathinfo($name, PATHINFO_EXTENSION));
    }

    /**
     * Whether $path may be copied/cut to the clipboard (and pasted from
     * it): files go through isFileAccessible(); folders must not be a
     * hidden folder nor the base_folder root itself.
     */
    public function isClipboardSourceAllowed(string $path, bool $isDirectory): bool
    {
        $path = trim(str_replace('\\', '/', $path), '/');
        $name = basename($path);

        if ($path === '' || $name === '') {
            return false;
        }

        if ($isDirectory) {
            return $path !== $this->baseFolder() && ! $this->isHiddenFolder($name);
        }

        return $this->isFileAccessible($name);
    }

    /**
     * True when no base_folder narrows the scope AND the disk root is the
     * application root itself — every operation (download, delete, rename,
     * cut) can then reach .env, vendor/, storage/ and so on.
     */
    /**
     * Drops a "/index.php" front-controller segment right after the host,
     * leaving a file name that happens to contain "/index.php" untouched.
     */
    public static function withoutIndexPhp(string $url): string
    {
        return preg_replace('#^([a-z][a-z0-9+.-]*://[^/]+)/index\.php(?=/|$)#i', '$1', $url) ?? $url;
    }

    /**
     * With base_folder empty nothing confines the disk; when its root is the
     * application root, delete/rename/download can reach .env, vendor/ and
     * storage/. Logs a warning (once a day) instead of failing, so an existing
     * install keeps working while the operator fixes the configuration. Called
     * from the access middleware, i.e. only when the filemanager is used.
     */
    public function warnIfExposesApplicationRoot(): void
    {
        try {
            if (! $this->exposesApplicationRoot()) {
                return;
            }
        } catch (\Throwable) {
            return;
        }

        try {
            if (! Cache::add('filemanager.warned_disk_root_is_app_root', true, now()->addDay())) {
                return;
            }
        } catch (\Throwable) {
            // cache store unavailable — still warn
        }

        Log::warning('[filemanager] Disk "'.config('filemanager.disk').'" berakar di base_path() dan filemanager.base_folder kosong: seluruh berkas aplikasi (.env, vendor/, storage/) dapat dijangkau filemanager. Isi FILEMANAGER_BASE_FOLDER atau arahkan root disk ke folder unggahan.');
    }

    public function exposesApplicationRoot(): bool
    {
        if ($this->baseFolder() !== '') {
            return false;
        }

        $root = config('filesystems.disks.'.$this->disk().'.root');
        if (! is_string($root) || $root === '') {
            return false;
        }

        $normalize = static fn (string $path): string => rtrim(str_replace('\\', '/', (string) (realpath($path) ?: $path)), '/');

        return $normalize($root) === $normalize(base_path());
    }

    /**
     * Rejects paths that pass through a hidden folder (.git, __MACOSX, ...)
     * or that resolve, through a symbolic link, outside the base folder on a
     * local disk. Hidden folders are not listed, so reaching one by typing
     * its path must not work either.
     *
     * @throws UnsafePathException
     */
    public function assertAccessiblePath(string $path, bool $checkHiddenFolders = true): void
    {
        $path = trim($path, '/');

        foreach ($checkHiddenFolders ? explode('/', $path) : [] as $segment) {
            if ($segment !== '' && $this->isHiddenFolder($segment)) {
                throw UnsafePathException::forPath($path);
            }
        }

        if ($path !== '' && $this->escapesBaseThroughLink($path)) {
            throw UnsafePathException::forPath($path);
        }
    }

    protected function escapesBaseThroughLink(string $path): bool
    {
        if (config('filesystems.disks.'.$this->disk().'.driver') !== 'local') {
            return false;
        }

        $root = (string) config('filesystems.disks.'.$this->disk().'.root', '');
        if ($root === '') {
            return false;
        }

        $base = realpath(rtrim($root, '/\\').'/'.$this->baseFolder());
        if ($base === false) {
            return false;
        }

        // Resolve the deepest part of the path that exists; a path that is
        // still to be created is judged by its nearest existing parent.
        $candidate = $path;
        $real = false;
        while ($candidate !== '' && $candidate !== '.') {
            $real = realpath(rtrim($root, '/\\').'/'.$candidate);
            if ($real !== false) {
                break;
            }
            $candidate = dirname($candidate);
        }

        if ($real === false) {
            return false;
        }

        $same = DIRECTORY_SEPARATOR === '\\' ? strcasecmp(...) : strcmp(...);

        return $same($real, $base) !== 0
            && $same(substr($real, 0, strlen($base) + 1), $base.DIRECTORY_SEPARATOR) !== 0;
    }

    public function maxTextEditBytes(): int
    {
        return max(1, (int) config('filemanager.max_text_edit_size_kb', 512)) * 1024;
    }

    public function isEditableTextExtension(string $extension): bool
    {
        return in_array(mb_strtolower(ltrim($extension, '.')), config('filemanager.editable_text_extensions', []), true);
    }

    public function isHiddenFile(string $name): bool
    {
        return $this->isListedName($name, config('filemanager.hidden_files', []));
    }

    public function isHiddenFolder(string $name): bool
    {
        return $this->isListedName($name, config('filemanager.hidden_folders', []));
    }

    /**
     * Case-insensitive match that ignores trailing dots/spaces: case-
     * insensitive filesystems (Windows, macOS) resolve ".HTACCESS" and
     * ".htaccess." to the protected ".htaccess".
     *
     * @param  array<int, string>  $list
     */
    protected function isListedName(string $name, array $list): bool
    {
        $normalize = static fn (string $value): string => mb_strtolower(rtrim($value, ". \t"));
        $needle = $normalize($name);

        foreach ($list as $entry) {
            if ($needle === $normalize((string) $entry)) {
                return true;
            }
        }

        return false;
    }

    public function isHiddenExtension(string $extension): bool
    {
        return in_array(mb_strtolower(ltrim($extension, '.')), config('filemanager.hidden_extensions', []), true);
    }

    public function maxUploadSizeBytes(): int
    {
        return $this->maxUploadSizeMb() * 1024 * 1024;
    }

    public function maxUploadSizeMb(): int
    {
        return (int) config('filemanager.max_upload_size', 8);
    }

    public function maxTotalSizeBytes(): int|false
    {
        $mb = config('filemanager.max_total_size', false);

        return ($mb === false || $mb === null) ? false : ((int) $mb * 1024 * 1024);
    }

    /**
     * Upper bound on width × height for any raster image the package will
     * decode (thumbnail, crop, upload validation). GD allocates ~4-5 bytes
     * per pixel, so a tiny highly-compressed PNG declaring 30000×30000
     * pixels would need ~4 GB — a fatal "Allowed memory size exhausted"
     * that no try/catch can intercept. 0/false disables the check.
     */
    public function maxImagePixels(): int
    {
        return (int) config('filemanager.max_image_pixels', 12_000_000);
    }

    /**
     * maxImagePixels() as a human "25" / "12.5" megapixel label for
     * error messages.
     */
    public function maxImageMegapixelsLabel(): string
    {
        return rtrim(rtrim(number_format($this->maxImagePixels() / 1_000_000, 1, '.', ''), '0'), '.');
    }

    /**
     * Maximum number of entries accepted by a single bulk action
     * (delete_files' paths[]).
     */
    public function maxStagingFiles(): int
    {
        return max(1, (int) config('filemanager.max_staging_files', 100));
    }

    public function maxBatchPaths(): int
    {
        return max(1, (int) config('filemanager.max_batch_paths', 200));
    }

    /**
     * Abandoned chunk-upload staging files older than this are removed by
     * `filemanager:prune-chunks`.
     */
    public function chunkTtlMinutes(): int
    {
        return max(1, (int) config('filemanager.chunk_ttl_minutes', 60));
    }

    /**
     * Local directory where chunked uploads are reassembled before they
     * are validated and handed to the configured disk.
     */
    public function chunkStagingDirectory(): string
    {
        return storage_path('app/filemanager-chunks');
    }

    public function sanitizeSortBy(mixed $value): string
    {
        return is_string($value) && in_array($value, self::SORT_FIELDS, true) ? $value : 'name';
    }

    public function sanitizeViewType(mixed $value, int $default = 0): int
    {
        $default = in_array($default, self::VIEW_TYPES, true) ? $default : 0;

        if (! is_scalar($value) || ! is_numeric($value)) {
            return $default;
        }

        return in_array((int) $value, self::VIEW_TYPES, true) ? (int) $value : $default;
    }

    public function sanitizeFilter(mixed $value): string
    {
        return is_scalar($value) ? mb_substr((string) $value, 0, 100) : '';
    }

    /**
     * Ukuran potongan (byte) uploader chunked agar satu request tetap muat di bawah
     * post_max_size dan upload_max_filesize PHP. Potongan bawaan 2 MiB ditambah
     * overhead multipart melebihi batas 2M yang lazim di hosting dan memicu HTTP 413.
     * Batas tak terbatas ("0", "-1") diabaikan.
     */
    public function maxChunkSizeBytes(?string $postMaxSize = null, ?string $uploadMaxFilesize = null): int
    {
        $limits = array_filter([
            $this->iniSizeToBytes($postMaxSize ?? (string) ini_get('post_max_size')),
            $this->iniSizeToBytes($uploadMaxFilesize ?? (string) ini_get('upload_max_filesize')),
        ], static fn (int $bytes): bool => $bytes > 0);

        if ($limits === []) {
            return self::DEFAULT_CHUNK_SIZE;
        }

        $safe = min($limits) - self::CHUNK_OVERHEAD_RESERVE;

        return max(self::MIN_CHUNK_SIZE, min(self::DEFAULT_CHUNK_SIZE, $safe));
    }

    /**
     * Ubah notasi php.ini ("2M", "512K", "1G", "-1") menjadi byte; 0 bila tak terbatas/tak valid.
     */
    public function iniSizeToBytes(string $value): int
    {
        if (! preg_match('/^\s*(\d+)\s*([kmg])?b?\s*$/i', $value, $matches)) {
            return 0;
        }

        $number = (int) $matches[1];

        return match (strtolower($matches[2] ?? '')) {
            'g' => $number * 1073741824,
            'm' => $number * 1048576,
            'k' => $number * 1024,
            default => $number,
        };
    }
}
