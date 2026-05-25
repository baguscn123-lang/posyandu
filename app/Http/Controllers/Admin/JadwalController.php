<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalPosyandu;
use App\Models\Posyandu;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $query = JadwalPosyandu::with('posyandu');

        if ($request->filled('posyandu_id')) {
            $query->where('posyandu_id', $request->posyandu_id);
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('tanggal', $request->tahun);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $jadwal   = $query->orderBy('tanggal', 'desc')->paginate(15)->withQueryString();
        $posyandu = Posyandu::where('status', 'active')->orderBy('nama')->get();

        return view('admin.jadwal.index', compact('jadwal', 'posyandu'));
    }

    public function create()
    {
        $posyandu = Posyandu::where('status', 'active')->orderBy('nama')->get();
        return view('admin.jadwal.create', compact('posyandu'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'posyandu_id' => 'required|exists:posyandu,id',
            'tanggal'     => 'required|date',
            'jam_mulai'   => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'tema'        => 'nullable|string|max:200',
            'keterangan'  => 'nullable|string',
        ]);

        $data['status'] = 'scheduled';
        JadwalPosyandu::create($data);

        return redirect()->route('admin.jadwal.index')
                         ->with('success', 'Jadwal posyandu berhasil ditambahkan.');
    }

    public function show(JadwalPosyandu $jadwal)
    {
        $jadwal->load('posyandu');
        return view('admin.jadwal.show', compact('jadwal'));
    }

    public function edit(JadwalPosyandu $jadwal)
    {
        $posyandu = Posyandu::where('status', 'active')->orderBy('nama')->get();
        return view('admin.jadwal.edit', compact('jadwal', 'posyandu'));
    }

    public function update(Request $request, JadwalPosyandu $jadwal)
    {
        $data = $request->validate([
            'posyandu_id' => 'required|exists:posyandu,id',
            'tanggal'     => 'required|date',
            'jam_mulai'   => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'tema'        => 'nullable|string|max:200',
            'keterangan'  => 'nullable|string',
            'status'      => 'required|in:scheduled,done,cancelled',
        ]);

        $jadwal->update($data);

        return redirect()->route('admin.jadwal.index')
                         ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(JadwalPosyandu $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('admin.jadwal.index')
                         ->with('success', 'Jadwal berhasil dihapus.');
    }
}