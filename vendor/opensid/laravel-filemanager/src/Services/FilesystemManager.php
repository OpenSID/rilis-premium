<?php

namespace OpenSID\LaravelFilemanager\Services;

use Illuminate\Contracts\Cache\LockProvider;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use League\Flysystem\DirectoryAttributes;
use League\Flysystem\FileAttributes;
use League\Flysystem\StorageAttributes;
use League\Flysystem\SymbolicLinkEncountered;
use League\Flysystem\UnableToListContents;
use OpenSID\LaravelFilemanager\Support\FilemanagerConfig;

/**
 * Central Storage/Flysystem wrapper — replaces rfm's include/utils.php path
 * functions (deleteFile, deleteDir, rename_file, rename_folder,
 * duplicate_file, create_folder, folder_info, ...) and the dual local/FTP
 * code paths those carried. Any FTP need is met by pointing the "disk" /
 * "thumbs_disk" config at an ftp/sftp Flysystem disk — no package-specific
 * FTP code.
 *
 * Every $path here is relative to the configured disk's root, matching how
 * rfm's legacy frontend already thinks of paths (relative to upload_dir).
 * Thumbnails mirror the same relative path on the thumbs disk.
 */
class FilesystemManager
{
    protected FilemanagerConfig $config;

    protected ?string $appHostMemo = null;

    public function __construct(?FilemanagerConfig $config = null)
    {
        $this->config = $config ?? new FilemanagerConfig;
    }

    public function disk(): Filesystem
    {
        return Storage::disk($this->config->disk());
    }

    /**
     * @return list<StorageAttributes>
     */
    protected function listDirectory(Filesystem $disk, string $directory): array
    {
        try {
            return iterator_to_array($disk->listContents($directory, false), false);
        } catch (UnableToListContents $e) {
            if (! $e->getPrevious() instanceof SymbolicLinkEncountered) {
                throw $e;
            }

            // The local adapter refuses to list a folder that contains a
            // symbolic link, which would make the whole folder unusable
            // because of one link. List it again, leaving the links out.
            if (config('filesystems.disks.'.$this->config->disk().'.driver') !== 'local') {
                throw $e;
            }

            return $this->listLocalWithoutLinks($directory);
        }
    }

    /**
     * @return list<StorageAttributes>
     */
    protected function listLocalWithoutLinks(string $directory): array
    {
        $root = rtrim((string) config('filesystems.disks.'.$this->config->disk().'.root'), '/\\');
        $directory = trim($directory, '/');
        $base = $root.($directory === '' ? '' : '/'.$directory);
        $items = [];

        foreach (scandir($base) ?: [] as $name) {
            $full = $base.'/'.$name;

            if ($name === '.' || $name === '..' || is_link($full)) {
                continue;
            }

            $path = $directory === '' ? $name : $directory.'/'.$name;
            $items[] = is_dir($full)
                ? new DirectoryAttributes($path, null, (int) filemtime($full))
                : new FileAttributes($path, (int) filesize($full), null, (int) filemtime($full));
        }

        return $items;
    }

    public function thumbsDisk(): Filesystem
    {
        return Storage::disk($this->config->thumbsDisk());
    }

    public function config(): FilemanagerConfig
    {
        return $this->config;
    }

    /**
     * Get the public URL for a file on the main disk, dynamically matching
     * the current request host and port.
     */
    public function url(string $path): string
    {
        $rawUrl = $this->disk()->url($this->encodeLocalUrlPath($path, $this->config->disk()));

        return $this->normalizeDiskUrl($rawUrl);
    }

    /**
     * Get the public URL for a thumbnail on the thumbs disk, dynamically
     * matching the current request host and port.
     */
    public function thumbUrl(string $path): string
    {
        $rawUrl = $this->thumbsDisk()->url($this->encodeLocalUrlPath($path, $this->config->thumbsDisk()));

        return $this->normalizeDiskUrl($rawUrl);
    }

    /**
     * The local driver appends the path to its base URL verbatim, so a name
     * containing "?" or "%" would corrupt the link. Remote adapters encode
     * on their own, so only local disks are pre-encoded.
     */
    protected function encodeLocalUrlPath(string $path, string $diskName): string
    {
        if (config('filesystems.disks.'.$diskName.'.driver') !== 'local') {
            return $path;
        }

        return implode('/', array_map('rawurlencode', explode('/', $path)));
    }

    protected function normalizeDiskUrl(string $url): string
    {
        $parsed = parse_url($url);
        $path = $parsed['path'] ?? $url;

        // If it's a remote URL (e.g. S3 / external CDN with custom host),
        // keep it as-is unless it was generated with a default localhost/127.0.0.1
        $host = $parsed['host'] ?? '';
        if ($host !== '' && ! in_array($host, ['localhost', '127.0.0.1'], true) && ($parsed['scheme'] ?? '') !== '') {
            // Called once per grid entry — parse app.url only once.
            $this->appHostMemo ??= (string) parse_url((string) config('app.url', ''), PHP_URL_HOST);
            if ($host !== $this->appHostMemo) {
                return $url;
            }
        }

        $url = FilemanagerConfig::withoutIndexPhp(url($path));

        return config('filemanager.use_app_url') ? $this->withAppUrlOrigin($url) : $url;
    }

    /**
     * Swaps the scheme/host/port url() took from the request (i.e. from the
     * client-controlled Host header) for those of config('app.url'), so a
     * forged Host can't end up baked into content. No-op when app.url is
     * empty or has no host.
     */
    protected function withAppUrlOrigin(string $url): string
    {
        $app = parse_url((string) config('app.url', ''));

        if (empty($app['host'])) {
            return $url;
        }

        $origin = ($app['scheme'] ?? 'https').'://'.$app['host'].(isset($app['port']) ? ':'.$app['port'] : '');

        return (string) preg_replace('#^[a-z][a-z0-9+.\-]*://[^/]+#i', $origin, $url);
    }

    /**
     * List the immediate contents of a directory (files + subdirectories),
     * excluding hidden entries and unallowed formats per config in a single filesystem pass.
     *
     * @return array<int, array<string, mixed>>
     */
    public function list(string $directory, ?int $type = null): array
    {
        $baseFolder = $this->config->baseFolder();
        $directory = trim($directory, '/');

        if ($directory === '' && $baseFolder !== '') {
            $directory = $baseFolder;
        }

        PathGuard::assertSafe($directory);
        PathGuard::assertInsideBaseFolder($directory, $baseFolder);

        $disk = $this->disk();
        $entries = [];
        $allowedExtensions = $this->config->allowedExtensionsForType($type);

        foreach ($this->listDirectory($disk, $directory) as $item) {
            $path = $item->path();
            $name = basename($path);

            if ($item instanceof DirectoryAttributes) {
                if ($this->config->isHiddenFolder($name)) {
                    continue;
                }

                $entries[] = [
                    'name' => $name,
                    'path' => $path,
                    'is_dir' => true,
                    'size' => null,
                    'date' => $item->lastModified() ?? 0,
                    'extension' => null,
                ];
            } elseif ($item instanceof FileAttributes) {
                if ($this->config->isHiddenFile($name)) {
                    continue;
                }

                $extension = mb_strtolower(pathinfo($name, PATHINFO_EXTENSION));
                if ($this->config->isHiddenExtension($extension)) {
                    continue;
                }

                if (! in_array($extension, $allowedExtensions, true)) {
                    continue;
                }

                $entries[] = [
                    'name' => $name,
                    'path' => $path,
                    'is_dir' => false,
                    'size' => $item->fileSize() ?? 0,
                    'date' => $item->lastModified() ?? 0,
                    'extension' => $extension,
                ];
            }
        }

        return $entries;
    }

    /**
     * Set of thumbnail paths that exist directly inside $directory on the
     * thumbs disk, keyed by path (value is always true) — one listContents
     * round-trip per folder instead of one exists() per image in the grid,
     * which on S3/FTP/SFTP is one network request each.
     *
     * @return array<string, true>
     */
    public function thumbnailIndex(string $directory): array
    {
        $index = [];

        try {
            foreach ($this->thumbsDisk()->listContents(trim($directory, '/'), false) as $item) {
                if ($item instanceof FileAttributes) {
                    $index[$item->path()] = true;
                }
            }
        } catch (\Throwable) {
            // thumbs folder missing / thumbs disk unreachable: no thumbnails,
            // the grid falls back to file-type icons
        }

        return $index;
    }

    public function exists(string $path): bool
    {
        return $this->disk()->exists($path);
    }

    /**
     * exists() is Flysystem's has(): true for a file OR a directory. Use
     * this wherever the path must be a file (e.g. before download/get()).
     */
    public function fileExists(string $path): bool
    {
        return $this->disk()->fileExists($path);
    }

    public function isDirectory(string $path): bool
    {
        return $this->disk()->directoryExists($path);
    }

    public function makeDirectory(string $path): bool
    {
        if ($this->disk()->exists($path)) {
            return false;
        }

        $ok = $this->disk()->makeDirectory($path);

        if ($ok) {
            $this->protectDirectory($path);
        }

        // best-effort mirrored thumbs directory; not fatal if it fails
        try {
            $this->thumbsDisk()->makeDirectory($path);
            $this->protectDirectory($path, isThumbDisk: true);
        } catch (\Throwable) {
            // ignore
        }

        return $ok;
    }

    /**
     * Places a hardened .htaccess file and index.html inside the directory
     * to prevent script execution (PHP, CGI, ASP, shell scripts, etc.) and
     * directory listing on Apache, OpenLiteSpeed, and LiteSpeed.
     *
     * Nginx ignores .htaccess entirely — for Nginx/OLS-native setups the
     * host MUST also add the server-level location block documented in the
     * package README ("Keamanan Web Server"). This file is one layer, not
     * the whole defence.
     */
    public function protectDirectory(string $path, bool $isThumbDisk = false): void
    {
        // `Options` can't be wrapped in <IfModule>, and Apache 500s every
        // request in the folder when AllowOverride lacks Options — so it's
        // opt-out via config('filemanager.htaccess_options').
        $optionsBlock = config('filemanager.htaccess_options', true)
            ? <<<'OPTIONS'
# ----------------------------------------------------------------------
# 4. Disable CGI Execution & Directory Indexing
#    (needs "AllowOverride Options" — see config filemanager.htaccess_options)
# ----------------------------------------------------------------------
Options -ExecCGI -Indexes
OPTIONS
            : <<<'OPTIONS'
# ----------------------------------------------------------------------
# 4. CGI/indexing directive omitted (filemanager.htaccess_options =
#    false) — disable CGI & indexes at the vhost level instead.
# ----------------------------------------------------------------------
OPTIONS;

        $htaccessContent = <<<HTACCESS
# ----------------------------------------------------------------------
# 1. Block Access to Dangerous Files (Apache 2.2, 2.4, OpenLiteSpeed, LiteSpeed)
# ----------------------------------------------------------------------
<FilesMatch "(?i)\.(php|php\.|php[0-9]*|phtml|phtm|phps|pht|phpt|phar|pgif|hphp|ctp|module|inc|pl|py|pyc|jsp|asp|aspx|htm|html|shtml|xhtml|sh|bash|cgi|exe|bat|cmd|com|scr|env|htaccess|htpasswd|ini)$">
    <IfModule !mod_authz_core.c>
        Order allow,deny
        Deny from all
    </IfModule>
    <IfModule mod_authz_core.c>
        Require all denied
    </IfModule>
</FilesMatch>

# ----------------------------------------------------------------------
# 2. Rewrite-Based Denial (Fully supported by OpenLiteSpeed, LiteSpeed, Apache)
# ----------------------------------------------------------------------
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule (?i)\.(php|php\.|php[0-9]*|phtml|phtm|phps|pht|phpt|phar|pgif|hphp|ctp|module|inc|pl|py|pyc|jsp|asp|aspx|htm|html|shtml|xhtml|sh|bash|cgi|exe|bat|cmd|com|scr|env|htaccess|htpasswd|ini)$ - [F,L]
</IfModule>

# ----------------------------------------------------------------------
# 3. Disable Script Handlers & Force Plain Handling
# ----------------------------------------------------------------------
<IfModule mod_mime.c>
    RemoveHandler .php .php3 .php4 .php5 .php7 .php8 .phtml .phtm .phps .pht .phpt .phar .pgif .cgi .pl .py .inc .module
    RemoveType .php .php3 .php4 .php5 .php7 .php8 .phtml .phtm .phps .pht .phpt .phar .pgif .cgi .pl .py .inc .module
    AddType text/plain .php .php3 .php4 .php5 .php7 .php8 .phtml .phtm .phps .pht .phpt .phar .inc .module
</IfModule>

<FilesMatch "(?i)\.(php|php[0-9]*|phtml|phtm|phps|pht|phpt|phar|pgif|hphp|ctp|module|inc)$">
    SetHandler None
    ForceType text/plain
</FilesMatch>

{$optionsBlock}

# ----------------------------------------------------------------------
# 4b. Stop MIME sniffing (an uploaded .svg / polyglot won't be re-typed
#     as HTML/JS by the browser) and neutralise inline rendering.
# ----------------------------------------------------------------------
<IfModule mod_headers.c>
    Header set X-Content-Type-Options "nosniff"
    <FilesMatch "(?i)\.(svg|svgz|xml|html?|xht|xhtml)$">
        Header set Content-Disposition "attachment"
        Header set Content-Security-Policy "default-src 'none'; style-src 'unsafe-inline'; sandbox"
    </FilesMatch>
    # PDF/Office documents: download instead of rendering inline on the
    # site's own origin (PDF viewers run embedded JavaScript/forms).
    <FilesMatch "(?i)\.(pdf|docx?|xlsx?|pptx?|odt|ods|odp|rtf)$">
        Header set Content-Disposition "attachment"
    </FilesMatch>
</IfModule>

# ----------------------------------------------------------------------
# 5. Disable PHP Engine Execution (mod_php)
# ----------------------------------------------------------------------
<IfModule mod_php.c>
    php_flag engine off
</IfModule>
<IfModule mod_php7.c>
    php_flag engine off
</IfModule>
<IfModule mod_php8.c>
    php_flag engine off
</IfModule>
HTACCESS;

        $indexContent = '<!DOCTYPE html><html><head><title>403 Forbidden</title></head><body><h1>Directory Access is Forbidden</h1></body></html>'.PHP_EOL;

        try {
            $disk = $isThumbDisk ? $this->thumbsDisk() : $this->disk();
            $base = trim($path, '/');
            $htaccessPath = $base === '' ? '.htaccess' : $base.'/.htaccess';
            $indexPath = $base === '' ? 'index.html' : $base.'/index.html';

            $this->putIfChanged($disk, $htaccessPath, $htaccessContent);
            $this->putIfChanged($disk, $indexPath, $indexContent);
        } catch (\Throwable $e) {
            // Not fatal (remote/read-only disks), but the folder is left
            // without its protective files, so leave a trace.
            Log::warning('[filemanager] Gagal menulis .htaccess/index.html di "'.$path.'": '.$e->getMessage());
        }
    }

    /**
     * Writes $contents only when the file is missing or differs, so
     * re-running `filemanager:harden` (or re-protecting an existing folder)
     * costs one read per file instead of a rewrite.
     *
     * @return bool true when the file was (re)written
     */
    protected function putIfChanged(Filesystem $disk, string $path, string $contents): bool
    {
        try {
            if ($disk->get($path) === $contents) {
                return false;
            }
        } catch (\Throwable) {
            // missing/unreadable: (re)write below
        }

        $disk->put($path, $contents);

        return true;
    }

    /**
     * Re-stamps the hardened .htaccess / index.html into the disk root and
     * every existing sub-directory (both the main disk and the thumbs
     * disk), overwriting any old/weak file. For installs that predate the
     * per-makeDirectory() protection, or whose upload tree was created
     * outside this package. Driven by the `filemanager:harden` command.
     *
     * @return array{disk:int, thumbs:int} directories processed per disk
     */
    public function hardenAllDirectories(): array
    {
        $base = $this->config->baseFolder();
        $counts = ['disk' => 0, 'thumbs' => 0];

        $this->protectDirectory($base);
        $counts['disk']++;

        foreach ($this->disk()->allDirectories($base) as $dir) {
            $this->protectDirectory($dir);
            $counts['disk']++;
        }

        try {
            $this->protectDirectory($base, isThumbDisk: true);
            $counts['thumbs']++;

            foreach ($this->thumbsDisk()->allDirectories($base) as $dir) {
                $this->protectDirectory($dir, isThumbDisk: true);
                $counts['thumbs']++;
            }
        } catch (\Throwable) {
            // thumbs disk may be remote/read-only — main disk is what matters
        }

        return $counts;
    }

    public function deleteFile(string $path): bool
    {
        $ok = $this->disk()->delete($path);

        $this->mirrorOnThumbs(fn (Filesystem $thumbs) => $thumbs->delete($path));

        return $ok;
    }

    /**
     * Removes the thumbnail of $path, e.g. when it is stale because the
     * original changed and a new thumbnail could not be made.
     */
    public function deleteThumbnail(string $path): void
    {
        $this->mirrorOnThumbs(fn (Filesystem $thumbs) => $thumbs->delete($path));
    }

    public function deleteDirectory(string $path): bool
    {
        $ok = $this->disk()->deleteDirectory($path);

        $this->mirrorOnThumbs(fn (Filesystem $thumbs) => $thumbs->deleteDirectory($path));

        return $ok;
    }

    public function move(string $from, string $to): bool
    {
        return $this->withTargetLock($to, function () use ($from, $to): bool {
            if ($this->disk()->exists($to)) {
                return false;
            }

            $ok = $this->disk()->move($from, $to);

            $this->mirrorOnThumbs(fn (Filesystem $thumbs) => $thumbs->move($from, $to));

            return $ok;
        });
    }

    /**
     * exists() followed by move()/copy() is check-then-act, and Flysystem
     * overwrites silently, so two concurrent operations onto the same target
     * are serialised per target path. A store without lock support runs the
     * operation unlocked; a lock that cannot be obtained in time fails the
     * operation rather than risk an overwrite.
     *
     * @param  callable(): bool  $operation
     */
    protected function withTargetLock(string $target, callable $operation): bool
    {
        $store = Cache::getStore();

        if (! $store instanceof LockProvider) {
            return $operation();
        }

        $lock = $store->lock('filemanager:target:'.sha1($this->config->disk().'|'.mb_strtolower(trim($target, '/'))), 30);

        try {
            $lock->block(10);
        } catch (LockTimeoutException) {
            return false;
        }

        try {
            return $operation();
        } finally {
            $lock->release();
        }
    }

    public function copy(string $from, string $to): bool
    {
        return $this->withTargetLock($to, function () use ($from, $to): bool {
            if ($this->disk()->exists($to)) {
                return false;
            }

            // Flysystem's copy() is file-only (the local adapter's PHP copy()
            // fails on a directory), yet the UI offers copy/paste for folders.
            if ($this->isDirectory($from)) {
                return $this->copyDirectory($from, $to);
            }

            $ok = $this->disk()->copy($from, $to);

            $this->mirrorOnThumbs(fn (Filesystem $thumbs) => $thumbs->copy($from, $to));

            return $ok;
        });
    }

    /**
     * Best-effort mirror of a main-disk operation onto the thumbs disk.
     * Not every file has a thumbnail, but probing with exists() first
     * doubles the round-trips on remote disks — just attempt it and treat
     * "nothing there" (false / exception) as a no-op.
     */
    protected function mirrorOnThumbs(callable $operation): void
    {
        try {
            $operation($this->thumbsDisk());
        } catch (\Throwable) {
            // no thumbnail for this path, or thumbs disk unavailable
        }
    }

    /**
     * Recursively copies a directory (and its mirrored thumbnails). Every
     * target directory goes through makeDirectory(), so it gets a fresh
     * hardened .htaccess/index.html; the source's copies of those files are
     * skipped rather than allowed to overwrite them.
     */
    protected function copyDirectory(string $from, string $to): bool
    {
        $from = trim($from, '/');
        $to = trim($to, '/');
        $disk = $this->disk();

        if (! $this->makeDirectory($to)) {
            return false;
        }

        $relative = fn (string $path): string => ltrim(substr($path, strlen($from)), '/');

        foreach ($disk->allDirectories($from) as $dir) {
            $this->makeDirectory($to.'/'.$relative($dir));
        }

        $ok = true;

        foreach ($disk->allFiles($from) as $file) {
            if (in_array(basename($file), ['.htaccess', 'index.html'], true)) {
                continue;
            }

            $ok = $disk->copy($file, $to.'/'.$relative($file)) && $ok;
        }

        // best-effort, like the single-file thumbnail copy
        try {
            $thumbs = $this->thumbsDisk();

            if ($thumbs->directoryExists($from)) {
                foreach ($thumbs->allFiles($from) as $file) {
                    if (in_array(basename($file), ['.htaccess', 'index.html'], true)) {
                        continue;
                    }

                    $thumbs->copy($file, $to.'/'.$relative($file));
                }
            }
        } catch (\Throwable) {
            // ignore
        }

        return $ok;
    }

    public function put(string $path, string $contents): bool
    {
        return $this->disk()->put($path, $contents) !== false;
    }

    public function get(string $path): string
    {
        return $this->disk()->get($path);
    }

    /**
     * Recursive size/file-count/folder-count for a directory, mirroring
     * rfm's folder_info().
     *
     * @return array{0: int, 1: int, 2: int} [totalBytes, fileCount, folderCount]
     */
    public function directoryStats(string $directory): array
    {
        $directory = trim($directory, '/');

        // One recursive listing carries fileSize() for every entry — no
        // separate allFiles()/allDirectories() walks or size() per file.
        $totalSize = 0;
        $fileCount = 0;
        $folderCount = 0;

        foreach ($this->disk()->listContents($directory, true) as $item) {
            if ($item instanceof FileAttributes) {
                $totalSize += $item->fileSize() ?? 0;
                $fileCount++;
            } elseif ($item instanceof DirectoryAttributes) {
                $folderCount++;
            }
        }

        return [$totalSize, $fileCount, $folderCount];
    }

    public function humanFileSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $unit = 0;

        // Step up only once a full unit is reached — round($bytes / 1024) > 0
        // used to turn 512 B into "1 KB".
        while ($bytes >= 1024 && $unit < count($units) - 1) {
            $bytes /= 1024;
            $unit++;
        }

        if ($unit === 0) {
            return number_format($bytes, 0).' '.$units[$unit];
        }

        // Up to 2 decimals for KB and above, without trailing zeros
        // ("5.57 MB", "1.5 KB", "1 MB").
        $formatted = rtrim(rtrim(number_format($bytes, 2), '0'), '.');

        return $formatted.' '.$units[$unit];
    }
}
