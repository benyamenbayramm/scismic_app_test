<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Log;

class LogApiRequest
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);
        Log::info('API Request', [
            'user_id' => optional($request->user())->id,
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'status' => $response->status(),
            'ip' => $request->ip(),
        ]);

        return $response;
    }
}
