<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Middleware: Kader hanya bisa akses data posyandu yang ditugaskan.
 * Admin bisa akses semua.
 *
 * Daftarkan di app/Http/Kernel.php:
 *   'kader.posyandu' => \App\Http\Middleware\KaderPosyanduMiddleware::class,
 *
 * Pakai di route:
 *   ->middleware('kader.posyandu')
 */
class KaderPosyanduMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Admin boleh akses semua — lewatkan
        if ($user->hasRole('admin')) {
            return $next($request);
        }

        // Kader: inject posyandu_id ke request jika belum diisi
        if ($user->hasRole('kader')) {
            $posyanduIds = $user->posyanduAktif()->pluck('posyandu.id');

            if ($posyanduIds->isEmpty()) {
                abort(403, 'Anda belum ditugaskan ke posyandu manapun. Hubungi admin.');
            }

            // Simpan di request agar controller bisa pakai
            $request->merge(['_kader_posyandu_ids' => $posyanduIds->toArray()]);

            return $next($request);
        }

        abort(403, 'Akses ditolak.');
    }
}