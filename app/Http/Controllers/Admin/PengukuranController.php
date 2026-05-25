<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Balita;
use App\Models\Pengukuran;
use App\Models\Posyandu;
use App\Services\ZScoreService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PengukuranController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengukuran::with(['balita', 'posyandu', 'kader']);

        if ($request->filled('search')) {
            $query->whereHas('balita', fn($q) =>
                $q->where('nama', 'like', '%' . $request->search . '%')
            );
        }

        if ($request->filled('posyandu_id')) {
            $query->where('posyandu_id', $request->posyandu_id);
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_ukur', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_ukur', $request->tahun);
        }

        if ($request->filled('status_gizi')) {
            $query->where('status_bbu', $request->status_gizi);
        }

        $pengukuran = $query->orderBy('tanggal_ukur', 'desc')->paginate(15)->withQueryString();
        $posyandu   = Posyandu::where('status', 'active')->orderBy('nama')->get();

        return view('admin.pengukuran.index', compact('pengukuran', 'posyandu'));
    }

    public function create(Request $request)
    {
        $balita   = Balita::where('status', 'active')->orderBy('nama')->get();
        $posyandu = Posyandu::where('status', 'active')->orderBy('nama')->get();
        $selected = $request->balita_id ? Balita::find($request->balita_id) : null;

        return view('admin.pengukuran.create', compact('balita', 'posyandu', 'selected'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'balita_id'      => 'required|exists:balita,id',
            'posyandu_id'    => 'required|exists:posyandu,id',
            'tanggal_ukur'   => 'required|date|before_or_equal:today',
            'berat_badan'    => 'required|numeric|min:0.5|max:30',
            'tinggi_badan'   => 'required|numeric|min:30|max:130',
            'lingkar_kepala' => 'nullable|numeric|min:20|max:60',
            'catatan'        => 'nullable|string',
        ]);

        // Ambil data balita untuk hitung Z-Score
        $balita     = Balita::findOrFail($data['balita_id']);
        $umurBulan  = Carbon::parse($balita->tanggal_lahir)
                             ->diffInMonths(Carbon::parse($data['tanggal_ukur']));

        // Hitung Z-Score otomatis
        $zscore = ZScoreService::calculate(
            $data['berat_badan'],
            $data['tinggi_badan'],
            $umurBulan,
            $balita->jenis_kelamin
        );

        $pengukuran = Pengukuran::create(array_merge($data, $zscore, [
            'kader_id'   => auth()->id(),
            'umur_bulan' => $umurBulan,
        ]));

        return redirect()->route('admin.pengukuran.show', $pengukuran)
                         ->with('success', 'Data pengukuran berhasil disimpan. Z-Score dihitung otomatis.');
    }

    public function show(Pengukuran $pengukuran)
    {
        $pengukuran->load(['balita.posyandu', 'kader']);
        return view('admin.pengukuran.show', compact('pengukuran'));
    }

    public function edit(Pengukuran $pengukuran)
    {
        $balita   = Balita::where('status', 'active')->orderBy('nama')->get();
        $posyandu = Posyandu::where('status', 'active')->orderBy('nama')->get();
        return view('admin.pengukuran.edit', compact('pengukuran', 'balita', 'posyandu'));
    }

    public function update(Request $request, Pengukuran $pengukuran)
    {
        $data = $request->validate([
            'balita_id'      => 'required|exists:balita,id',
            'posyandu_id'    => 'required|exists:posyandu,id',
            'tanggal_ukur'   => 'required|date|before_or_equal:today',
            'berat_badan'    => 'required|numeric|min:0.5|max:30',
            'tinggi_badan'   => 'required|numeric|min:30|max:130',
            'lingkar_kepala' => 'nullable|numeric|min:20|max:60',
            'catatan'        => 'nullable|string',
        ]);

        $balita    = Balita::findOrFail($data['balita_id']);
        $umurBulan = Carbon::parse($balita->tanggal_lahir)
                           ->diffInMonths(Carbon::parse($data['tanggal_ukur']));

        $zscore = ZScoreService::calculate(
            $data['berat_badan'],
            $data['tinggi_badan'],
            $umurBulan,
            $balita->jenis_kelamin
        );

        $pengukuran->update(array_merge($data, $zscore, ['umur_bulan' => $umurBulan]));

        return redirect()->route('admin.pengukuran.index')
                         ->with('success', 'Data pengukuran berhasil diperbarui.');
    }

    public function destroy(Pengukuran $pengukuran)
    {
        $pengukuran->delete();
        return redirect()->route('admin.pengukuran.index')
                         ->with('success', 'Data pengukuran berhasil dihapus.');
    }
}