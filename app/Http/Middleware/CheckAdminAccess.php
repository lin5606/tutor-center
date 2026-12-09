<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user || ! method_exists($user, 'canAccessAdminPanel') || ! $user->canAccessAdminPanel()) {
            abort(403);
        }

        return $next($request);
    }
}
