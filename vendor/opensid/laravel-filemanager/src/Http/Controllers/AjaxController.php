<?php

namespace OpenSID\LaravelFilemanager\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Session;
use OpenSID\LaravelFilemanager\Exceptions\UnsafePathException;
use OpenSID\LaravelFilemanager\Services\ClipboardManager;
use OpenSID\LaravelFilemanager\Services\FilesystemManager;
use OpenSID\LaravelFilemanager\Services\PathGuard;
use OpenSID\LaravelFilemanager\Support\ResolvesFilemanagerContext;

/**
 * Replaces rfm/ajax_calls.php. The legacy frontend bundle (rfm/js/include.js,
 * unchanged) treats an EMPTY response body as success and any non-empty body
 * as an error message to alert() — every handler below follows that exact
 * contract (always HTTP 200; jQuery's .done() never fires for the message
 * on a non-2xx response, so a "real" 4xx would silently swallow the error
 * message rather than showing it, unlike the legacy behaviour we're matching).
 *
 * Dropped vs. upstream rfm (per agreed scope trim): extract (zip/tar/gz),
 * cad_preview, media_preview (jPlayer), get_lang/change_lang (host app
 * drives locale via app()->setLocale()), save_img (was TUI-editor-only),
 * chmod (already a dead stub upstream). The include.js code paths for
 * those actions stay in the minified bundle but are unreachable: their
 * triggers (#change_lang_btn, #extract_files=1, #chmod_files_allowed,
 * the URL-upload tab) are never rendered by the dialog views.
 *
 * new_file_form IS kept: the toolbar renders .create-file-btn whenever
 * text_editing_enabled is on, and include.js loads the create-file dialog
 * body from it before posting execute?action=create_file.
 */
class AjaxController extends Controller
{
    use ResolvesFilemanagerContext;

    public function __construct(
        protected FilesystemManager $files,
        protected ClipboardManager $clipboard,
    ) {}

    public function handle(Request $request): Response
    {
        return match ($request->input('action')) {
            'view' => $this->view($request),
            'filter' => $this->filter($request),
            'sort' => $this->sort($request),
            'copy_cut' => $this->postOnly($request, fn () => $this->copyCut($request)),
            'clear_clipboard' => $this->postOnly($request, fn () => $this->clearClipboard()),
            'get_file' => $this->getFile($request),
            'new_file_form' => $this->newFileForm(),
            default => $this->ok(trans('filemanager::filemanager.no action passed')),
        };
    }

    /**
     * Clipboard changes alter what a later paste moves, so a cross-site
     * link (a top-level GET carries the session cookie) must not trigger
     * them. The bundled JavaScript already uses POST, which CSRF covers.
     */
    protected function postOnly(Request $request, callable $action): Response
    {
        abort_unless($request->isMethod('POST'), 405);

        return $action();
    }

    protected function view(Request $request): Response
    {
        if (! $request->has('type') || $request->input('type') === null || $request->input('type') === '') {
            return $this->ok(trans('filemanager::filemanager.view type number missing'));
        }

        Session::put('filemanager.view_type', $this->files->config()->sanitizeViewType($request->input('type')));

        return $this->ok();
    }

    protected function filter(Request $request): Response
    {
        Session::put('filemanager.filter', $this->files->config()->sanitizeFilter($request->input('type', '')));

        return $this->ok();
    }

    protected function sort(Request $request): Response
    {
        if ($request->filled('sort_by')) {
            Session::put('filemanager.sort_by', $this->files->config()->sanitizeSortBy($request->input('sort_by')));
        }

        if ($request->filled('descending')) {
            Session::put('filemanager.descending', $request->boolean('descending'));
        }

        return $this->ok();
    }

    protected function copyCut(Request $request): Response
    {
        $subAction = $request->input('sub_action');

        if (! in_array($subAction, ['copy', 'cut'], true)) {
            return $this->ok(trans('filemanager::filemanager.wrong sub-action'));
        }

        if (! Gate::allows('filemanager.delete', $this->filemanagerContext())) {
            return $this->ok(trans('filemanager::filemanager.File_Permission_Not_Allowed'));
        }

        $path = trim((string) $request->input('path', ''));

        if ($path === '') {
            return $this->ok(trans('filemanager::filemanager.no path'));
        }

        try {
            PathGuard::assertSafe($path);
            PathGuard::assertInsideBaseFolder($path, $this->files->config()->baseFolder());
        } catch (UnsafePathException) {
            return $this->ok(trans('filemanager::filemanager.wrong path'));
        }

        // Same rules as delete/rename: cutting .htaccess / index.html out of
        // a folder would strip its protection, and non-whitelisted files
        // must not be relocated either. Re-checked on paste.
        if (! $this->files->config()->isClipboardSourceAllowed($path, $this->files->isDirectory($path))) {
            return $this->ok(trans('filemanager::filemanager.File_Permission_Not_Allowed'));
        }

        $this->clipboard->set($path, $subAction);

        return $this->ok();
    }

    protected function clearClipboard(): Response
    {
        $this->clipboard->clear();

        return $this->ok();
    }

    protected function getFile(Request $request): Response
    {
        if (! config('filemanager.text_editing_enabled')) {
            return $this->ok(trans('filemanager::filemanager.File_Open_Edit_Not_Allowed'));
        }

        $subAction = $request->input('sub_action');
        if (! in_array($subAction, ['preview', 'edit'], true)) {
            return $this->ok(trans('filemanager::filemanager.wrong action'));
        }

        $path = (string) $request->input('path', $request->query('file', ''));

        try {
            PathGuard::assertSafe($path);
            PathGuard::assertInsideBaseFolder($path, $this->files->config()->baseFolder());
            $this->files->config()->assertAccessiblePath($path);
        } catch (UnsafePathException) {
            return $this->ok(trans('filemanager::filemanager.wrong path'));
        }

        if (! $this->files->exists($path)) {
            return $this->ok(trans('filemanager::filemanager.File_Not_Found'));
        }

        $extension = mb_strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $name = basename($path);
        if (! $this->files->config()->isEditableTextExtension($extension)
            || ! $this->files->config()->isFileAccessible($name)
        ) {
            return $this->ok(trans('filemanager::filemanager.File_Open_Edit_Not_Allowed'));
        }

        if ($this->files->disk()->size($path) > $this->files->config()->maxTextEditBytes()) {
            return $this->ok(trans('filemanager::filemanager.file_too_large_to_edit'));
        }

        $content = e($this->files->get($path));

        return $this->ok('<textarea id="textfile_edit_area" style="width:100%;height:300px;">'.$content.'</textarea>');
    }

    /**
     * Body of the "New File" bootbox dialog — include.js reads
     * #create_text_file_name, #create_text_file_extension and
     * #textfile_create_area from it, then posts execute?action=create_file
     * (which re-checks the same gate and extension list server-side).
     */
    protected function newFileForm(): Response
    {
        if (! config('filemanager.text_editing_enabled') || ! Gate::allows('filemanager.upload', $this->filemanagerContext())) {
            return $this->ok(trans('filemanager::filemanager.File_Open_Edit_Not_Allowed'));
        }

        $options = '';
        foreach (config('filemanager.editable_text_extensions', []) as $extension) {
            $options .= '<option value=".'.e($extension).'">.'.e($extension).'</option>';
        }

        return $this->ok(
            e(trans('filemanager::filemanager.Filename')).': '
            .'<input type="text" id="create_text_file_name" style="height:30px"> '
            .'<select id="create_text_file_extension" style="margin:0;width:auto;">'.$options.'</select>'
            .'<br><hr><textarea id="textfile_create_area" style="width:100%;height:150px;"></textarea>'
        );
    }

    /**
     * nosniff: the body is an error string (or the escaped text-editor
     * textarea) and must never be re-typed by the browser. no-store: these
     * responses reflect per-session state and file contents.
     */
    protected function ok(string $body = ''): Response
    {
        return response($body, 200)->withHeaders([
            'Content-Type' => 'text/html; charset=UTF-8',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, private',
        ]);
    }
}
