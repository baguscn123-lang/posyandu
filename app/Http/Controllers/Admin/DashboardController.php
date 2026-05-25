<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Balita;
use App\Models\Pengukuran;
use App\Models\Posyandu;
use App\Models\JadwalPosyandu;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ── Statistik Utama ────────────────────────────────────
        $totalBalita   = Balita::where('status', 'active')->count();
        $totalPosyandu = Posyandu::where('status', 'active')->count();
        $totalKader    = User::role('kader')->count();
        $totalOrtu     = User::role('ortu')->count();

        // ── Distribusi Status Gizi (Bulan Ini) ─────────────────
        $distribusiGizi = Pengukuran::select('status_bbu', DB::raw('count(*) as total'))
            ->whereMonth('tanggal_ukur', now()->month)
            ->whereYear('tanggal_ukur', now()->year)
            ->whereNotNull('status_bbu')
            ->groupBy('status_bbu')
            ->pluck('total', 'status_bbu')
            ->toArray();

        // ── Balita Berisiko ────────────────────────────────────
        $balitaBerisiko = Pengukuran::with(['balita.posyandu'])
            ->whereIn('status_bbu', ['Gizi Buruk', 'Gizi Kurang'])
            ->orWhereIn('status_tbu', ['Sangat Pendek', 'Pendek'])
            ->orWhereIn('status_bbtb', ['Sangat Kurus', 'Kurus'])
            ->latest('tanggal_ukur')
            ->take(10)
            ->get()
            ->unique('balita_id');

        // ── Tren Pengukuran 6 Bulan Terakhir ───────────────────
        $trenPengukuran = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $trenPengukuran[] = [
                'bulan'  => $date->format('M Y'),
                'total'  => Pengukuran::whereMonth('tanggal_ukur', $date->month)
                                       ->whereYear('tanggal_ukur', $date->year)
                                       ->count(),
            ];
        }

        // ── Jadwal Posyandu Berikutnya ─────────────────────────
        $jadwalBerikutnya = JadwalPosyandu::with('posyandu')
            ->where('tanggal', '>=', now()->toDateString())
            ->where('status', 'scheduled')
            ->orderBy('tanggal')
            ->take(5)
            ->get();

        // ── Pengukuran Terbaru ─────────────────────────────────
        $pengukuranTerbaru = Pengukuran::with(['balita', 'kader'])
            ->latest('tanggal_ukur')
            ->take(8)
            ->get();

        return view('admin.dashboard.index', compact(
            'totalBalita', 'totalPosyandu', 'totalKader', 'totalOrtu',
            'distribusiGizi', 'balitaBerisiko', 'trenPengukuran',
            'jadwalBerikutnya', 'pengukuranTerbaru'
        ));
    }
}