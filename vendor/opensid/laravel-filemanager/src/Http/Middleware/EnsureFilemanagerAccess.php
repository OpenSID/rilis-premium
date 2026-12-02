<?php

namespace OpenSID\LaravelFilemanager\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Session;
use OpenSID\LaravelFilemanager\Support\FilemanagerConfig;
use Symfony\Component\HttpFoundation\Response;

class EnsureFilemanagerAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        // Defence-in-depth: the default `filemanager.access` gate returns
        // true for everyone when `permissions.access` is null (its
        // documented "any authenticated admin" mode). If a host trims the
        // route's middleware and drops `auth`, that would otherwise expose
        // the whole disk to guests. The filemanager is never a public
        // surface — require a logged-in user regardless of middleware
        // config.
        $guard = Auth::guard(config('filemanager.guard'));
        abort_if($guard->guest(), 401);

        app(FilemanagerConfig::class)->warnIfExposesApplicationRoot();

        // The module slug stamped by filemanager_authorize() must reach the
        // gate, otherwise a configured permissions.access level is never
        // evaluated for the module that opened the dialog.
        abort_unless(Gate::forUser($guard->user())->allows('filemanager.access', Session::get('filemanager.context')), 403);

        return $next($request);
    }
}
