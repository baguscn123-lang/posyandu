<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Balita;
use App\Models\JadwalPosyandu;

class DashboardController extends Controller
{
    public function index()
    {
        // Balita milik orang tua yang login
        $balita = Balita::where('user_id', auth()->id())
            ->where('status', 'active')
            ->with('pengukuranTerakhir')
            ->get();

        // Jadwal posyandu mendatang
        $jadwal = JadwalPosyandu::with('posyandu')
            ->where('tanggal', '>=', now()->toDateString())
            ->where('status', 'scheduled')
            ->orderBy('tanggal')
            ->take(3)
            ->get();

        return view('user.dashboard', compact('balita', 'jadwal'));
    }

    public function showBalita(Balita $balita)
    {
        // Pastikan hanya orang tua dari balita ini yang bisa akses
        if ($balita->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke data ini.');
        }

        $balita->load(['posyandu', 'pengukuran']);

        // Data untuk grafik pertumbuhan
        $chartData = $balita->pengukuran()
            ->orderBy('tanggal_ukur')
            ->get()
            ->map(fn($p) => [
                'bulan'      => $p->tanggal_ukur->format('M Y'),
                'bb'         => (float) $p->berat_badan,
                'tb'         => (float) $p->tinggi_badan,
                'status_bbu' => $p->status_bbu,
                'status_tbu' => $p->status_tbu,
            ]);

        return view('user.balita-show', compact('balita', 'chartData'));
    }
}