<?php
namespace App\Http\Middleware;

use App\Models\Visit;
use Closure;
use Illuminate\Http\Request;

class TrackVisitor
{
    public function handle(Request $request, Closure $next)
    {
        $ip = $request->ip();

        if (!Visit::where('ip_address', $ip)->whereDate('created_at', now()->toDateString())->exists()) {
            Visit::create([
                'ip_address' => $ip,
                'user_agent' => $request->userAgent(),
                'url'        => $request->path(),
            ]);
        }
        
        return $next($request);
    }
}
