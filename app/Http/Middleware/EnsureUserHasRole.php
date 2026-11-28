<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Only lets users with one of the given roles through, e.g. ->middleware('has.role:technician,admin'). */
class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        if (! $user || ! $user->hasAnyRole($roles)) {
            if ($request->expectsJson()) {
                abort(403);
            }

            return $user ? redirect('/')->with('error', __('frontend.auth.no_access')) : redirect()->route('login');
        }

        return $next($request);
    }
}
