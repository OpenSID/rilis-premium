<?php

use Composer\InstalledVersions;
use Illuminate\Support\Facades\Session;
use OpenSID\LaravelFilemanager\Support\FilemanagerConfig;

if (! function_exists('filemanager_authorize')) {
    /**
     * Stamps the calling admin module's slug into the session so the
     * filemanager's Gate checks (filemanager.upload/filemanager.delete)
     * can be scoped per-module by a host app. Call this from within the
     * Blade view that embeds the picker (iframe or TinyMCE data-filemanager
     * attribute) — NOT from anything driven by request input — since its
     * security value depends entirely on it only running as a side effect
     * of that page's own (already-enforced) access control. Returns void;
     * safe to call unconditionally on every render of the embedding page.
     *
     * Not a security boundary: it is a single session key, so the last
     * page rendered wins (two open tabs share one context), and every
     * module still browses the same disk. See README "Hak akses".
     */
    function filemanager_authorize(string $modul): void
    {
        Session::put('filemanager.context', $modul);
    }
}

if (! function_exists('filemanager_base_url')) {
    /**
     * The dialog route's URL — e.g. for data-filemanager's
     * external_filemanager_path, which the vendored TinyMCE
     * responsivefilemanager plugin appends "?type=4&..." to directly.
     */
    function filemanager_base_url(): string
    {
        return route('filemanager.dialog');
    }
}

if (! function_exists('filemanager_asset')) {
    /**
     * URL for a published filemanager asset (see config('filemanager.
     * assets_url_path')). Uses url() and strips index.php to produce
     * a clean static-asset URL, suffixed with "?v=<filemanager_asset_version()>"
     * so a package update busts long-lived browser/CDN caches.
     */
    function filemanager_asset(string $path = ''): string
    {
        $base = trim((string) config('filemanager.assets_url_path', 'assets/vendor/filemanager'), '/');

        $relative = $base.'/'.ltrim($path, '/');

        // Like file URLs, assets follow app.url when use_app_url is on, so a
        // forged Host header cannot reach <script src> / <link href>.
        $appUrl = (string) config('app.url', '');
        $url = config('filemanager.use_app_url') && $appUrl !== ''
            ? rtrim($appUrl, '/').'/'.$relative
            : FilemanagerConfig::withoutIndexPhp(url($relative));

        $version = filemanager_asset_version();

        if ($version === '') {
            return $url;
        }

        return $url.(str_contains($url, '?') ? '&' : '?').'v='.rawurlencode($version);
    }
}

if (! function_exists('filemanager_asset_version')) {
    /**
     * config('filemanager.asset_version') when set (a string; '' disables
     * versioning), otherwise the installed package version from Composer:
     * the pretty version for a tagged install, or the first 8 chars of the
     * commit hash for a dev-* install (whose "dev-master" label never
     * changes between updates). The Composer lookup is memoized per
     * process since it can't change at runtime.
     */
    function filemanager_asset_version(): string
    {
        $configured = config('filemanager.asset_version');

        if ($configured !== null) {
            return (string) $configured;
        }

        static $installed = null;

        if ($installed === null) {
            $installed = '';
            $package = 'opensid/laravel-filemanager';

            if (class_exists(InstalledVersions::class) && InstalledVersions::isInstalled($package)) {
                $pretty = (string) InstalledVersions::getPrettyVersion($package);
                $reference = (string) InstalledVersions::getReference($package);

                $installed = (str_starts_with($pretty, 'dev-') || $pretty === '') && $reference !== ''
                    ? substr($reference, 0, 8)
                    : $pretty;
            }
        }

        return $installed;
    }
}
