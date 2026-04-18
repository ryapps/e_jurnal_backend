<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Helpers\ResponseHelper;
use Symfony\Component\HttpFoundation\Response;

class PremiumOnly
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        $profile = $user?->profile;

        if (!$profile || !$profile->is_premium) {
            ResponseHelper::error(
                null,
                'Premium access required',
                Response::HTTP_FORBIDDEN
            );
        }

        return $next($request);
    }
}
