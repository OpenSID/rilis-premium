<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Route prefix & middleware
    |--------------------------------------------------------------------------
    */
    'route_prefix' => env('FILEMANAGER_ROUTE_PREFIX', 'filemanager'),

    'middleware' => ['web', 'auth'],

    // Rate limit for the upload + execute routes, as "maxAttempts,decayMinutes"
    // per user (Laravel's ThrottleRequests). Every 2 MB upload chunk is one
    // hit. null/false disables.
    'throttle' => env('FILEMANAGER_THROTTLE', '120,1'),

    /*
    |--------------------------------------------------------------------------
    | Allowed embedding origins
    |--------------------------------------------------------------------------
    |
    | Origin (scheme://host[:port], tanpa path) yang boleh membingkai dialog
    | di <iframe> dan menerima URL berkas terpilih lewat postMessage pada mode
    | `crossdomain=1`. Origin aplikasi sendiri ('self') selalu diizinkan.
    | Kosong = dialog hanya bisa di-iframe oleh origin sendiri dan
    | postMessage tidak pernah dikirim ke origin lain. Entri yang bukan
    | origin valid diabaikan. Contoh .env:
    |   FILEMANAGER_ALLOWED_ORIGINS="https://desa.example.id,https://cms.example.id"
    |
    */
    'allowed_origins' => explode(',', (string) env('FILEMANAGER_ALLOWED_ORIGINS', '')),

    /*
    |--------------------------------------------------------------------------
    | Permissions
    |--------------------------------------------------------------------------
    |
    | Default Gate wiring — no host AuthServiceProvider code required. Each
    | value is the "akses" level passed to this app's global can($akses,
    | $modul) helper (OpenSID convention: 'b' baca/view, 'u' ubah/upload,
    | 'h' hapus/delete), checked against whatever module slug the embedding
    | page stamped via filemanager_authorize('slug'). Set a value to null to
    | always allow regardless of module context (e.g. 'access' => null lets
    | any authenticated admin browse, matching upstream rfm's always-on
    | download_files).
    |
    | RISK of 'access' => null: EVERY authenticated user of the host app
    | (any role, any module) can open the dialog and browse/download the
    | whole disk — the module context is ignored. Kept as the default only
    | for backward compatibility; set it to 'b' to require read access on
    | the module stamped by filemanager_authorize() (a request without any
    | stamped context is still let through, as before).
    |
    | The module context is NOT a security boundary: it is one session key
    | ("filemanager.context"), overwritten by whichever page last called
    | filemanager_authorize() — with two tabs open, the dialog in tab A
    | runs under tab B's module. All modules also share one disk/base
    | folder, so per-module rights gate actions, not which files are seen.
    |
    | To use a different permission system entirely, override the
    | Gate::define('filemanager.access'|'upload'|'delete', ...) calls
    | yourself (e.g. in your own AuthServiceProvider) — that simply
    | replaces this package's default, config-driven definition.
    |
    */
    'permissions' => [
        'access' => null,
        'upload' => 'u',
        'delete' => 'h',
    ],

    /*
    |--------------------------------------------------------------------------
    | Published static assets (CSS/JS/img/svg)
    |--------------------------------------------------------------------------
    |
    | "assets_path" is where `vendor:publish --tag=filemanager-assets` copies
    | the package's JS/CSS/img/svg, relative to base_path(). "assets_url_path"
    | is the URL segment used to reach them, relative to the app's webroot.
    |
    | This app's webroot is the project root itself (assets/ is served
    | directly, not public/ — see donjo-app/helpers/general_helper.php's
    | asset() override), so both default to the same "assets/vendor/..."
    | path. A standard Laravel app (webroot = public/) would instead set:
    |   'assets_path'     => 'public/vendor/filemanager',
    |   'assets_url_path' => 'vendor/filemanager',
    |
    */
    'assets_path' => env('FILEMANAGER_ASSETS_PATH', 'assets/vendor/filemanager'),

    'assets_url_path' => env('FILEMANAGER_ASSETS_URL_PATH', 'assets/vendor/filemanager'),

    /*
    | Cache-busting suffix filemanager_asset() appends as "?v=<version>".
    | null = automatic: the installed package version from Composer (a tag
    | such as "v1.2.0", or a short commit hash for a dev-* install), so the
    | URL changes exactly when the package — and thus its published assets —
    | is updated, letting browsers/CDNs cache the files for a long time.
    | Set a string to pin it manually, or '' to drop the suffix entirely.
    */
    'asset_version' => env('FILEMANAGER_ASSET_VERSION'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem disks
    |--------------------------------------------------------------------------
    |
    | All file operations go through Storage::disk(). Point these at any
    | Flysystem disk configured in the host app's config/filesystems.php
    | (local, s3, ftp, sftp, ...). "thumbs_disk" holds generated thumbnails,
    | mirroring the relative path layout of "disk".
    |
    */
    'disk' => env('FILEMANAGER_DISK', 'filemanager'),

    'thumbs_disk' => env('FILEMANAGER_THUMBS_DISK', 'filemanager_thumbs'),

    /*
    |--------------------------------------------------------------------------
    | Public file URLs
    |--------------------------------------------------------------------------
    |
    | By default a local-disk file URL is rebuilt from the *current request*
    | host (url()), so it follows whatever domain/port the admin is using.
    | That host comes from the client's Host header: without the host app's
    | TrustHosts middleware a forged Host makes the URL TinyMCE inserts into
    | an article point at another domain. Set this to true to take the
    | scheme/host/port from config('app.url') instead (only when app.url is
    | set) — or enable TrustHosts in the host app. See README.
    |
    */
    'use_app_url' => env('FILEMANAGER_USE_APP_URL', false),

    /*
    |--------------------------------------------------------------------------
    | Upload-folder .htaccess
    |--------------------------------------------------------------------------
    |
    | protectDirectory() writes `Options -ExecCGI -Indexes` into every
    | upload folder's .htaccess. Apache answers *every* request under that
    | folder with HTTP 500 when the vhost's AllowOverride does not include
    | Options (e.g. `AllowOverride FileInfo` only) — and an Options line
    | can't be guarded by <IfModule>. Set to false on such servers to omit
    | that line (disable indexes/CGI at vhost level instead), then re-run
    | `php artisan filemanager:harden`.
    |
    */
    'htaccess_options' => env('FILEMANAGER_HTACCESS_OPTIONS', true),

    /*
    |--------------------------------------------------------------------------
    | Audit log
    |--------------------------------------------------------------------------
    |
    | Every mutating action (upload, delete, rename, paste, create, duplicate,
    | crop, save) dispatches a FilemanagerActionPerformed event and, when
    | enabled, writes one Log::info line with user id, action, path(s) and
    | IP. "channel" null = the app's default log channel.
    |
    */
    'audit_log' => [
        'enabled' => env('FILEMANAGER_AUDIT_LOG', true),
        'channel' => env('FILEMANAGER_AUDIT_LOG_CHANNEL'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Size limits (MB)
    |--------------------------------------------------------------------------
    */
    'max_upload_size' => 8,

    // Total size of everything under base_folder (MB). Enforced on upload
    // and crop; computing it walks the whole tree, so only enable it on
    // trees of reasonable size.
    'max_total_size' => false, // false = no limit

    // Decompression-bomb guard: raster images whose header declares more
    // than this many pixels (width x height) are rejected on upload/crop
    // and never thumbnailed. GD needs ~5 bytes/pixel, so 25 MP ~ 125 MB.
    'max_image_pixels' => 12_000_000,

    // Max entries in one bulk action (delete_files paths[]).
    'max_batch_paths' => 200,

    // Show the inline PDF preview (iframe). Off by default because the
    // generated .htaccess and the documented Nginx block force PDFs to
    // download (a PDF viewer runs JavaScript on the site origin); turn it on
    // only after serving PDFs inline from a separate, cookie-less host.
    'pdf_inline_preview' => false,

    // Largest text file (KB) that may be created, saved or opened in the
    // built-in text editor.
    'max_text_edit_size_kb' => 512,

    // Auth guard that identifies the user of the filemanager (null = the
    // application's default guard). Set it when the host signs its admins in
    // through a non-default guard.
    'guard' => env('FILEMANAGER_GUARD'),

    // Maximum number of unfinished chunked uploads (staging files) open at
    // once across all users; further uploads are refused until they finish
    // or filemanager:prune-chunks removes the stale ones.
    'max_staging_files' => 100,

    // Abandoned chunk-upload staging files (storage/app/filemanager-chunks)
    // older than this are removed by the hourly filemanager:prune-chunks.
    'chunk_ttl_minutes' => 60,

    /*
    |--------------------------------------------------------------------------
    | Allowed extensions, by category
    |--------------------------------------------------------------------------
    |
    | Deliberately trimmed to formats a desa operator actually uses AND whose
    | file signature the FileContentValidator can verify against the claimed
    | extension. Adding an extension here is only half the job — if it isn't
    | an image and has no signature in FileContentValidator::KNOWN_SIGNATURES,
    | every upload of it is rejected as "unverifiable" by design.
    |
    | SVG is intentionally absent: it is an XML document that can carry
    | <script>/<style>/event-handler XSS, and regex sanitisation of SVG is
    | historically bypassable. Re-add it only alongside a real sanitiser
    | (enshrined/svg-sanitize) plus nosniff + attachment response headers on
    | the upload folder.
    |
    */
    'extensions' => [
        'image' => ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'ico', 'webp'],
        'document' => ['doc', 'docx', 'pdf', 'xls', 'xlsx'],
        'video' => ['mp4', 'm4v', 'mov', 'webm', 'avi'],
        'audio' => ['mp3', 'm4a', 'ogg', 'wav'],

        // Arsip (zip/rar/gz/tar) sengaja TIDAK diaktifkan secara default —
        // tidak ada gunanya di pemilih media CMS dan hanya menambah
        // permukaan serang. Tanda tangannya tetap dikenali
        // FileContentValidator, jadi cukup tambahkan baris di bawah bila
        // benar-benar perlu:
        // 'archive' => ['zip', 'rar', 'gz', 'tar'],
    ],

    'blacklisted_extensions' => ['php', 'phtml', 'phtm', 'phps', 'pht', 'phpt', 'php3', 'php4', 'php5', 'php7', 'php8', 'phar', 'pgif', 'inc', 'hphp', 'ctp', 'module', 'svg', 'svgz', 'xhtml', 'shtml', 'exe', 'com', 'scr', 'sh', 'bash', 'bat', 'cmd', 'cgi', 'pl', 'py', 'pyc', 'jsp', 'asp', 'aspx', 'htaccess', 'htpasswd', 'ini'],

    // Hanya format teks yang benar-benar inert bila tersaji ke publik.
    // html/htm/js/xml sengaja DIHILANGKAN — membuat berkas seperti itu di
    // folder yang dilayani web = stored XSS.
    'editable_text_extensions' => ['txt', 'log', 'md', 'csv'],

    // Off by default, matching this app's existing rfm/config/config.php
    // (preview_text_files/edit_text_files/create_text_files were hardcoded
    // false there) — flip on if the host app wants the text editor toolbar.
    'text_editing_enabled' => false,

    /*
    |--------------------------------------------------------------------------
    | Thumbnails
    |--------------------------------------------------------------------------
    */
    'thumbnail_width' => 122,
    'thumbnail_height' => 91,

    // Generate upload thumbnails on the queue instead of inside the upload
    // request: false = synchronous (default), true = default queue, or a
    // queue name string. Needs a running queue worker unless the host's
    // queue connection is "sync".
    'thumbnail_queue' => env('FILEMANAGER_THUMBNAIL_QUEUE', false),

    // Image driver spatie/image uses for thumbnails/crop: 'gd' (default,
    // safest for untrusted uploads), 'imagick', or 'vips'. Only switch away
    // from GD if your ImageMagick policy.xml is hardened.
    'image_driver' => env('FILEMANAGER_IMAGE_DRIVER', 'gd'),

    /*
    |--------------------------------------------------------------------------
    | Filename handling
    |--------------------------------------------------------------------------
    */
    'transliterate' => false,
    'convert_spaces' => true,
    'replace_with' => '_',
    'lower_case' => false,

    /*
    |--------------------------------------------------------------------------
    | Language
    |--------------------------------------------------------------------------
    |
    | There is no language setting here on purpose: the dialog's strings are
    | read via trans('filemanager::filemanager.*') and therefore follow the
    | host application's locale (config('app.locale') / app()->setLocale()).
    | Bundled translations: "id" and "en_EN" (resources/lang).
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Default view
    |--------------------------------------------------------------------------
    |
    | Layout the dialog opens with until the user picks another one (the
    | choice is then remembered in the session): 0 = boxes/thumbnails,
    | 1 = detailed list, 2 = columns list.
    |
    */
    'default_view' => 0,

    /*
    |--------------------------------------------------------------------------
    | Icon theme
    |--------------------------------------------------------------------------
    |
    | Available out of the box: "ico" and "ico_dark".
    |
    */
    'icon_theme' => 'ico',

    /*
    |--------------------------------------------------------------------------
    | Base folder / Root directory
    |--------------------------------------------------------------------------
    |
    | The base folder relative to the disk's root that the filemanager is
    | allowed to read and manage. If set (e.g. 'desa/upload/media' or 'media'),
    | all browsing and operations are restricted within this directory.
    | Paths outside this directory will be denied. Leave empty ('') to allow
    | access to the entire root of the configured disk.
    |
    | The value is relative to the disk root. For compatibility, a path
    | relative to base_path() is also accepted when it starts with the disk
    | root (disk root base_path('desa/upload') + 'desa/upload/media' =>
    | 'media'), and a value the disk root already ends with means the whole
    | disk. Prefixes are matched on whole path segments only.
    |
    | WARNING: an empty base_folder is only safe when the disk's root is
    | already a dedicated upload folder. If the disk root is the application
    | root (base_path()), delete/rename/cut/download can reach .env, vendor/,
    | storage/ … — the package logs a warning at boot in that case.
    |
    */
    'base_folder' => env('FILEMANAGER_BASE_FOLDER', ''),

    /*
    |--------------------------------------------------------------------------
    | Hidden files, folders & extensions
    |--------------------------------------------------------------------------
    |
    | Entries listed here are excluded from directory listings in the
    | filemanager dialog. "hidden_files" matches exact filenames,
    | "hidden_folders" matches exact folder names, and
    | "hidden_extensions" hides any file whose extension matches.
    |
    */
    'hidden_files' => ['config.php', '.htaccess', 'index.html', 'index.htm', '.gitignore', '.gitkeep'],

    'hidden_folders' => ['.git', '.svn', '__MACOSX'],

    'hidden_extensions' => ['php', 'phtml', 'phtm', 'phps', 'pht', 'phpt', 'php3', 'php4', 'php5', 'php7', 'php8', 'phar', 'inc', 'module', 'sh', 'bash', 'bat', 'cmd', 'cgi', 'pl', 'py', 'exe', 'htaccess', 'htpasswd'],
];
