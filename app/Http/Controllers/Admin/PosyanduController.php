<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Posyandu;
use Illuminate\Http\Request;

class PosyanduController extends Controller
{
    public function index(Request $request)
    {
        $query = Posyandu::withCount('balita');

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('kode', 'like', '%' . $request->search . '%')
                  ->orWhere('kelurahan', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $posyandu = $query->orderBy('nama')->paginate(15)->withQueryString();

        return view('admin.posyandu.index', compact('posyandu'));
    }

    public function create()
    {
        return view('admin.posyandu.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode'             => 'required|string|max:20|unique:posyandu,kode',
            'nama'             => 'required|string|max:100',
            'alamat'           => 'required|string',
            'kelurahan'        => 'required|string|max:100',
            'kecamatan'        => 'required|string|max:100',
            'kota'             => 'required|string|max:100',
            'penanggung_jawab' => 'nullable|string|max:100',
            'telepon'          => 'nullable|string|max:20',
        ]);

        Posyandu::create($data);

        return redirect()->route('admin.posyandu.index')
                         ->with('success', 'Data posyandu berhasil ditambahkan.');
    }

    public function show(Posyandu $posyandu)
    {
        $posyandu->load(['balita' => fn($q) => $q->where('status', 'active')->with('pengukuranTerakhir')]);
        return view('admin.posyandu.show', compact('posyandu'));
    }

    public function edit(Posyandu $posyandu)
    {
        return view('admin.posyandu.edit', compact('posyandu'));
    }

    public function update(Request $request, Posyandu $posyandu)
    {
        $data = $request->validate([
            'kode'             => 'required|string|max:20|unique:posyandu,kode,' . $posyandu->id,
            'nama'             => 'required|string|max:100',
            'alamat'           => 'required|string',
            'kelurahan'        => 'required|string|max:100',
            'kecamatan'        => 'required|string|max:100',
            'kota'             => 'required|string|max:100',
            'penanggung_jawab' => 'nullable|string|max:100',
            'telepon'          => 'nullable|string|max:20',
            'status'           => 'required|in:active,inactive',
        ]);

        $posyandu->update($data);

        return redirect()->route('admin.posyandu.index')
                         ->with('success', 'Data posyandu berhasil diperbarui.');
    }

    public function destroy(Posyandu $posyandu)
    {
        if ($posyandu->balita()->count() > 0) {
            return redirect()->route('admin.posyandu.index')
                             ->with('error', 'Posyandu tidak dapat dihapus karena masih memiliki data balita.');
        }

        $posyandu->delete();
        return redirect()->route('admin.posyandu.index')
                         ->with('success', 'Data posyandu berhasil dihapus.');
    }
}