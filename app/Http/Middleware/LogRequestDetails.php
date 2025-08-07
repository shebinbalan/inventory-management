<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LogRequestDetails
{
   
    public function handle(Request $request, Closure $next)
    {
        $start = microtime(true); 

        $response = $next($request);

        $duration = round((microtime(true) - $start) * 1000, 2); 
        $endpoint = $request->fullUrl();
        $method = $request->method();

        Log::info('Request Logged:', [
            'method' => $method,
            'url' => $endpoint,
            'duration_ms' => $duration,
        ]);

        return $response;
    }
}
