<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Helpers\ResponseHelper;

class CheckRoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return ResponseHelper::error(null, 'unauthorized', 401);
        }

        if (!$user->hasAnyRole($roles)) {
            return ResponseHelper::error(null, 'forbidden', 403);
        }

        return $next($request);
    }
}
