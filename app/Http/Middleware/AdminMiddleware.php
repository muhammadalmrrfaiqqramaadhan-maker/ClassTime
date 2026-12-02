<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (! $user) {
            return response('Anda tidak punya akses.', 403);
        }

        if ($user->role !== 'admin') {
            return response('Anda tidak punya akses.', 403);
        }

        return $next($request);
    }
}
