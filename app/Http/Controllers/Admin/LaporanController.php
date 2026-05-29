<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Balita;
use App\Models\Pengukuran;
use App\Models\Posyandu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Jika tidak ada filter bulan, default ke bulan sekarang
        // Tapi user bisa pilih '0' untuk lihat semua bulan
        $bulan      = $request->get('bulan', now()->month);
        $tahun      = $request->get('tahun', now()->year);
        $posyanduId = $request->get('posyandu_id');
        $kecamatan  = $request->get('kecamatan');
        $kota       = $request->get('kota');

        // ── Hak akses: kader hanya lihat posyandu yang ditugaskan ──
        $user = Auth::user();
        $kaderPosyanduIds = null;

        if ($user->isKader()) {
            $kaderPosyanduIds = $user->posyanduAktif()->pluck('posyandu.id')->toArray();
            if (empty($kaderPosyanduIds)) {
                return view('admin.laporan.index', $this->emptyData(
                    $bulan, $tahun, $posyanduId, $kecamatan, $kota
                ));
            }
        }

        // ── Query Pengukuran ───────────────────────────────────
        $query = Pengukuran::with(['balita', 'posyandu']);

        // Filter bulan & tahun — jika bulan = 0 berarti tampilkan semua bulan di tahun ini
        if ($bulan != 0) {
            $query->whereMonth('tanggal_ukur', $bulan);
        }
        $query->whereYear('tanggal_ukur', $tahun);

        if ($kaderPosyanduIds) {
            $query->whereIn('posyandu_id', $kaderPosyanduIds);
        }
        if ($posyanduId) {
            $query->where('posyandu_id', $posyanduId);
        }
        if ($kecamatan) {
            $query->whereHas('posyandu', fn($q) => $q->where('kecamatan', $kecamatan));
        }
        if ($kota) {
            $query->whereHas('posyandu', fn($q) => $q->where('kota', $kota));
        }

        $pengukuran = $query->orderBy('tanggal_ukur', 'desc')->get();

        // ── Statistik ──────────────────────────────────────────
        $distribusiGizi = $pengukuran->whereNotNull('status_bbu')
            ->groupBy('status_bbu')->map->count();

        $distribusiTbu  = $pengukuran->whereNotNull('status_tbu')
            ->groupBy('status_tbu')->map->count();

        $distribusiBbtb = $pengukuran->whereNotNull('status_bbtb')
            ->groupBy('status_bbtb')->map->count();

        $berisiko = $pengukuran->filter(
            fn($p) => $p->balita !== null && $p->isBerisiko()
        );

        // Total balita aktif sesuai scope
        $totalBalitaQuery = Balita::where('status', 'active');
        if ($kaderPosyanduIds) {
            $totalBalitaQuery->whereIn('posyandu_id', $kaderPosyanduIds);
        }
        if ($posyanduId) {
            $totalBalitaQuery->where('posyandu_id', $posyanduId);
        }
        $totalBalita = $totalBalitaQuery->count();

        $diukurBulanIni = $pengukuran->unique('balita_id')->count();
        $partisipasi    = $totalBalita > 0
            ? round(($diukurBulanIni / $totalBalita) * 100, 1) : 0;

        // ── Balita belum diukur bulan ini ──────────────────────
        // Hanya tampilkan jika filter bulan spesifik (bukan "semua bulan")
        $balitaBelumDiukur = collect();
        if ($bulan != 0) {
            $sudahDiukurIds = $pengukuran->pluck('balita_id')->unique()->toArray();

            $belumQuery = Balita::with('posyandu')
                ->where('status', 'active')
                ->whereNotIn('id', $sudahDiukurIds);

            if ($kaderPosyanduIds) {
                $belumQuery->whereIn('posyandu_id', $kaderPosyanduIds);
            }
            if ($posyanduId) {
                $belumQuery->where('posyandu_id', $posyanduId);
            }

            $balitaBelumDiukur = $belumQuery->orderBy('nama')->get();
        }

        // ── Data Filter Dropdowns ──────────────────────────────
        $posyanduQuery = Posyandu::where('status', 'active')->orderBy('nama');
        if ($kaderPosyanduIds) {
            $posyanduQuery->whereIn('id', $kaderPosyanduIds);
        }
        $posyandu        = $posyanduQuery->get();
        $daftarKecamatan = Posyandu::whereNotNull('kecamatan')->distinct()->orderBy('kecamatan')->pluck('kecamatan');
        $daftarKota      = Posyandu::whereNotNull('kota')->distinct()->orderBy('kota')->pluck('kota');

        // ── Chart: Z-Score rata-rata per posyandu ──────────────
        $chartZscoreQuery = Pengukuran::select(
                'posyandu_id',
                DB::raw('AVG(zscore_bbu) as avg_bbu'),
                DB::raw('AVG(zscore_tbu) as avg_tbu'),
                DB::raw('COUNT(*) as total')
            )
            ->with('posyandu:id,nama')
            ->whereYear('tanggal_ukur', $tahun)
            ->when($bulan != 0, fn($q) => $q->whereMonth('tanggal_ukur', $bulan))
            ->when($kaderPosyanduIds, fn($q) => $q->whereIn('posyandu_id', $kaderPosyanduIds))
            ->when($kecamatan, fn($q) => $q->whereHas('posyandu', fn($p) => $p->where('kecamatan', $kecamatan)))
            ->when($kota,      fn($q) => $q->whereHas('posyandu', fn($p) => $p->where('kota', $kota)))
            ->groupBy('posyandu_id')
            ->get();

        $chartZscore = $chartZscoreQuery->map(fn($r) => [
            'nama'    => optional($r->posyandu)->nama ?? '-',
            'avg_bbu' => round((float) $r->avg_bbu, 2),
            'avg_tbu' => round((float) $r->avg_tbu, 2),
            'total'   => $r->total,
        ]);

        return view('admin.laporan.index', compact(
            'pengukuran', 'distribusiGizi', 'distribusiTbu', 'distribusiBbtb',
            'berisiko', 'totalBalita', 'diukurBulanIni', 'partisipasi',
            'posyandu', 'bulan', 'tahun', 'posyanduId',
            'kecamatan', 'kota', 'daftarKecamatan', 'daftarKota',
            'chartZscore', 'balitaBelumDiukur'
        ));
    }

    private function emptyData($bulan, $tahun, $posyanduId, $kecamatan, $kota): array
    {
        $empty = collect();
        return [
            'pengukuran'       => $empty,
            'distribusiGizi'   => $empty,
            'distribusiTbu'    => $empty,
            'distribusiBbtb'   => $empty,
            'berisiko'         => $empty,
            'totalBalita'      => 0,
            'diukurBulanIni'   => 0,
            'partisipasi'      => 0,
            'posyandu'         => $empty,
            'bulan'            => $bulan,
            'tahun'            => $tahun,
            'posyanduId'       => $posyanduId,
            'kecamatan'        => $kecamatan,
            'kota'             => $kota,
            'daftarKecamatan'  => $empty,
            'daftarKota'       => $empty,
            'chartZscore'      => $empty,
            'balitaBelumDiukur'=> $empty,
        ];
    }

    /**
     * Ambil data pengukuran berdasarkan filter request (reusable)
     */
    private function getFilteredPengukuran(Request $request): Collection
    {
        $bulan      = $request->get('bulan', now()->month);
        $tahun      = $request->get('tahun', now()->year);
        $posyanduId = $request->get('posyandu_id');
        $kecamatan  = $request->get('kecamatan');
        $kota       = $request->get('kota');

        $user             = Auth::user();
        $kaderPosyanduIds = null;
        if ($user->isKader()) {
            $kaderPosyanduIds = $user->posyanduAktif()->pluck('posyandu.id')->toArray();
        }

        $query = Pengukuran::with(['balita', 'posyandu']);

        if ($bulan != 0) {
            $query->whereMonth('tanggal_ukur', $bulan);
        }
        $query->whereYear('tanggal_ukur', $tahun);

        if ($kaderPosyanduIds) $query->whereIn('posyandu_id', $kaderPosyanduIds);
        if ($posyanduId)       $query->where('posyandu_id', $posyanduId);
        if ($kecamatan)        $query->whereHas('posyandu', fn($q) => $q->where('kecamatan', $kecamatan));
        if ($kota)             $query->whereHas('posyandu', fn($q) => $q->where('kota', $kota));

        return $query->orderBy('tanggal_ukur', 'desc')->get();
    }

    public function exportPdf(Request $request)
    {
        $pengukuran = $this->getFilteredPengukuran($request);

        $bulan  = $request->get('bulan', now()->month);
        $tahun  = $request->get('tahun', now()->year);
        $label  = $bulan != 0
            ? \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') . ' ' . $tahun
            : 'Semua Bulan ' . $tahun;

        $html = view('admin.laporan.pdf', compact('pengukuran', 'label'))->render();

        $pdf = Pdf::loadHTML($html)
            ->setPaper('a4', 'landscape')
            ->setOptions(['defaultFont' => 'sans-serif', 'isRemoteEnabled' => true]);

        return $pdf->download('laporan-gizi-' . $tahun . ($bulan != 0 ? '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT) : '') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $pengukuran = $this->getFilteredPengukuran($request);

        $bulan  = $request->get('bulan', now()->month);
        $tahun  = $request->get('tahun', now()->year);
        $label  = $bulan != 0
            ? \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') . ' ' . $tahun
            : 'Semua Bulan ' . $tahun;

        $filename = 'laporan-gizi-' . $tahun . ($bulan != 0 ? '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT) : '') . '.xlsx';

        // Buat file Excel manual dengan PhpSpreadsheet (sudah include di Laravel)
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Gizi');

        // Header judul
        $sheet->mergeCells('A1:J1');
        $sheet->setCellValue('A1', 'Laporan Data Gizi Balita — ' . $label);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Header kolom
        $headers = ['No', 'Nama Balita', 'Posyandu', 'Kecamatan', 'Tanggal', 'BB (kg)', 'TB (cm)', 'Z BB/U', 'Status Gizi', 'Status Tinggi'];
        foreach ($headers as $col => $header) {
            $cell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1) . '3';
            $sheet->setCellValue($cell, $header);
            $sheet->getStyle($cell)->getFont()->setBold(true);
            $sheet->getStyle($cell)->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB('6366f1');
            $sheet->getStyle($cell)->getFont()->getColor()->setRGB('FFFFFF');
            $sheet->getStyle($cell)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        }

        // Data rows
        $row = 4;
        foreach ($pengukuran as $i => $p) {
            $sheet->setCellValue('A' . $row, $i + 1);
            $sheet->setCellValue('B' . $row, optional($p->balita)->nama ?? '-');
            $sheet->setCellValue('C' . $row, optional($p->posyandu)->nama ?? '-');
            $sheet->setCellValue('D' . $row, optional($p->posyandu)->kecamatan ?? '-');
            $sheet->setCellValue('E' . $row, $p->tanggal_ukur ? $p->tanggal_ukur->format('d M Y') : '-');
            $sheet->setCellValue('F' . $row, $p->berat_badan);
            $sheet->setCellValue('G' . $row, $p->tinggi_badan);
            $sheet->setCellValue('H' . $row, $p->zscore_bbu !== null ? ($p->zscore_bbu > 0 ? '+' : '') . $p->zscore_bbu : '-');
            $sheet->setCellValue('I' . $row, $p->status_bbu ?? '-');
            $sheet->setCellValue('J' . $row, $p->status_tbu ?? '-');

            // Zebra stripe
            if ($row % 2 === 0) {
                $sheet->getStyle('A' . $row . ':J' . $row)->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('F3F4F6');
            }
            $row++;
        }

        // Auto width kolom
        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Border seluruh tabel
        $sheet->getStyle('A3:J' . ($row - 1))->getBorders()->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}