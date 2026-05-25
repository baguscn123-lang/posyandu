<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminOrKaderMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!auth()->user()->hasRole(['admin', 'kader'])) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk Admin dan Kader.');
        }

        return $next($request);
    }
}