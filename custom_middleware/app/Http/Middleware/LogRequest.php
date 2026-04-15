<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class LogRequest
{
    public function handle(Request $request, Closure $next)
    {
        \Log::info('API Hit: '.$request->path());

        return $next($request);
    }
}
