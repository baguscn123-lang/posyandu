<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Balita;
use App\Models\Pengukuran;
use App\Models\Posyandu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulan     = $request->get('bulan', now()->month);
        $tahun     = $request->get('tahun', now()->year);
        $posyanduId = $request->get('posyandu_id');

        $query = Pengukuran::with(['balita', 'posyandu'])
            ->whereMonth('tanggal_ukur', $bulan)
            ->whereYear('tanggal_ukur', $tahun);

        if ($posyanduId) {
            $query->where('posyandu_id', $posyanduId);
        }

        $pengukuran = $query->orderBy('tanggal_ukur', 'desc')->get();

        // Distribusi status gizi
        $distribusiGizi = $pengukuran->groupBy('status_bbu')
            ->map->count();

        $distribusiTbu = $pengukuran->groupBy('status_tbu')
            ->map->count();

        // Balita berisiko bulan ini
        $berisiko = $pengukuran->filter(fn($p) => $p->isBerisiko());

        // Total balita aktif
        $totalBalita = Balita::where('status', 'active')->count();

        // Partisipasi (jumlah diukur bulan ini vs total)
        $diukurBulanIni = $pengukuran->unique('balita_id')->count();
        $partisipasi    = $totalBalita > 0
            ? round(($diukurBulanIni / $totalBalita) * 100, 1)
            : 0;

        $posyandu = Posyandu::where('status', 'active')->orderBy('nama')->get();

        return view('admin.laporan.index', compact(
            'pengukuran', 'distribusiGizi', 'distribusiTbu', 'berisiko',
            'totalBalita', 'diukurBulanIni', 'partisipasi',
            'posyandu', 'bulan', 'tahun', 'posyanduId'
        ));
    }

    public function exportPdf(Request $request)
    {
        // Memerlukan: composer require barryvdh/laravel-dompdf
        // Uncomment setelah install package:
        /*
        $bulan  = $request->get('bulan', now()->month);
        $tahun  = $request->get('tahun', now()->year);
        $pengukuran = Pengukuran::with(['balita','posyandu'])
            ->whereMonth('tanggal_ukur', $bulan)
            ->whereYear('tanggal_ukur', $tahun)
            ->orderBy('tanggal_ukur')->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.laporan.pdf', compact('pengukuran','bulan','tahun'));
        return $pdf->download('laporan-gizi-' . $bulan . '-' . $tahun . '.pdf');
        */

        return redirect()->route('admin.laporan.index')
                         ->with('error', 'Install package barryvdh/laravel-dompdf terlebih dahulu: composer require barryvdh/laravel-dompdf');
    }

    public function exportExcel(Request $request)
    {
        // Memerlukan: composer require maatwebsite/excel
        // Uncomment setelah install package:
        /*
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\LaporanGiziExport($request->bulan, $request->tahun),
            'laporan-gizi.xlsx'
        );
        */

        return redirect()->route('admin.laporan.index')
                         ->with('error', 'Install package maatwebsite/excel terlebih dahulu: composer require maatwebsite/excel');
    }
}