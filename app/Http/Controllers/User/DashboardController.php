<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Balita;
use App\Models\JadwalPosyandu;
use App\Models\Pengukuran;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Balita milik ortu ini
        $balita = $user->balitaOrtu()
            ->with(['posyandu', 'pengukuranTerakhir'])
            ->where('status', 'active')
            ->get();

        // Jadwal posyandu dari posyandu yang diikuti balita
        $posyanduIds = $balita->pluck('posyandu_id')->filter()->unique();

        $jadwalBerikutnya = JadwalPosyandu::with('posyandu')
            ->whereIn('posyandu_id', $posyanduIds)
            ->where('tanggal', '>=', now()->toDateString())
            ->where('status', 'scheduled')
            ->orderBy('tanggal')
            ->take(5)
            ->get();

        // Pengukuran terbaru semua balita milik ortu ini
        $pengukuranTerbaru = Pengukuran::with(['balita', 'posyandu'])
            ->whereIn('balita_id', $balita->pluck('id'))
            ->latest('tanggal_ukur')
            ->take(10)
            ->get();

        // Hitung balita berisiko
        $balitaBerisiko = $pengukuranTerbaru
            ->unique('balita_id')
            ->filter(fn($p) => $p->isBerisiko());

        return view('user.dashboard', compact(
            'balita', 'jadwalBerikutnya',
            'pengukuranTerbaru', 'balitaBerisiko'
        ));
    }

    public function showBalita(Balita $balita)
    {
        // Pastikan balita ini milik ortu yang login
        if ($balita->ortu_user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke data ini.');
        }

        $balita->load(['posyandu', 'pengukuran.kader']);

        $chartData = $balita->pengukuran()
            ->orderBy('tanggal_ukur')
            ->get()
            ->map(fn($p) => [
                'bulan'  => $p->tanggal_ukur->format('M Y'),
                'bb'     => $p->berat_badan,
                'tb'     => $p->tinggi_badan,
                'status' => $p->status_bbu,
            ]);

        return view('user.balita-show', compact('balita', 'chartData'));
    }
}