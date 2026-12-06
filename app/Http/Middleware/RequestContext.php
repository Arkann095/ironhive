<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Str;

class RequestContext
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        Context::add('trace_id', (string) Str::uuid());

        Context::add([
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        if ($user = $request->user()) {
            Context::add([
                'user_id' => $user->id,
                'user_email' => $user->email,
                'user_role' => $user->role ?? 'user',
            ]);
        }

        Context::add('app_env', app()->environment());

        return $next($request);
    }
}
