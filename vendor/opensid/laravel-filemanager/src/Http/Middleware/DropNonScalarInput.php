<?php

namespace OpenSID\LaravelFilemanager\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * The controllers read these keys as strings. A request such as
 * `?fldr[]=x` would otherwise reach a string cast on an array and end in an
 * HTTP 500; the key is treated as absent instead.
 */
class DropNonScalarInput
{
    /** @var list<string> */
    protected const SCALAR_KEYS = [
        'action', 'sub_action', 'path', 'fldr', 'name', 'file', 'name_new',
        'image_data', 'new_content',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        foreach ([$request->query, $request->request] as $bag) {
            foreach (self::SCALAR_KEYS as $key) {
                if ($bag->has($key) && ! is_scalar($bag->all()[$key] ?? null)) {
                    $bag->remove($key);
                }
            }
        }

        return $next($request);
    }
}
