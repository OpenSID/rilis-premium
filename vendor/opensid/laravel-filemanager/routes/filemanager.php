<?php

use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Route;
use OpenSID\LaravelFilemanager\Http\Controllers\AjaxController;
use OpenSID\LaravelFilemanager\Http\Controllers\DialogController;
use OpenSID\LaravelFilemanager\Http\Controllers\DownloadController;
use OpenSID\LaravelFilemanager\Http\Controllers\ExecuteController;
use OpenSID\LaravelFilemanager\Http\Controllers\UploadController;
use OpenSID\LaravelFilemanager\Http\Middleware\DropNonScalarInput;
use OpenSID\LaravelFilemanager\Http\Middleware\EnsureFilemanagerAccess;

/*
|--------------------------------------------------------------------------
| Filemanager routes
|--------------------------------------------------------------------------
|
| Plain Laravel route names — no ".php"-styled URIs. The vendored legacy
| bundle (resources/dist/js/include.js) is a static file that can't resolve
| a Laravel route by name, so dialog.blade.php hands it the real URLs via
| `window.FILEMANAGER_ROUTES` (ajax/execute/upload, built with route()).
| Changing filemanager.route_prefix or serving the app from a sub-folder
| therefore needs no re-patching of the package's JS. A host-side TinyMCE
| plugin that opens the dialog should likewise build its URL from
| route('filemanager.dialog') rather than a literal "/filemanager".
|
*/

// Rate limit for the two state-changing endpoints (upload + execute).
// "maxAttempts,decayMinutes" per authenticated user; null/false disables.
// Chunked uploads count one hit per 2 MB chunk, so keep this generous.
$throttle = config('filemanager.throttle', '120,1');
$writeMiddleware = $throttle ? [ThrottleRequests::class.':'.$throttle] : [];

Route::prefix(config('filemanager.route_prefix', 'filemanager'))
    ->middleware(array_merge(config('filemanager.middleware', ['web', 'auth']), [EnsureFilemanagerAccess::class, DropNonScalarInput::class]))
    ->group(function () use ($writeMiddleware): void {
        Route::get('/', [DialogController::class, 'show'])->name('filemanager.dialog');

        Route::match(['get', 'post'], 'ajax', [AjaxController::class, 'handle'])
            ->middleware($writeMiddleware)
            ->name('filemanager.ajax');

        Route::post('execute', [ExecuteController::class, 'handle'])
            ->middleware($writeMiddleware)
            ->name('filemanager.execute');

        Route::match(['get', 'post'], 'upload', [UploadController::class, 'handle'])
            ->middleware($writeMiddleware)
            ->name('filemanager.upload');

        Route::post('download', [DownloadController::class, 'stream'])
            ->name('filemanager.download');
    });
