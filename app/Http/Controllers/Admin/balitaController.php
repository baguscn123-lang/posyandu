<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Balita;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Http\Request;

class BalitaController extends Controller
{
    public function index(Request $request)
    {
        $query = Balita::with(['posyandu', 'pengukuranTerakhir']);

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('nik', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('posyandu_id')) {
            $query->where('posyandu_id', $request->posyandu_id);
        }

        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $balita    = $query->orderBy('nama')->paginate(15)->withQueryString();
        $posyandu  = Posyandu::where('status', 'active')->orderBy('nama')->get();

        return view('admin.balita.index', compact('balita', 'posyandu'));
    }

    public function create()
    {
        $posyandu = Posyandu::where('status', 'active')->orderBy('nama')->get();
        $users    = User::role('ortu')->orderBy('name')->get();
        return view('admin.balita.create', compact('posyandu', 'users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nik'            => 'nullable|string|max:20|unique:balita,nik',
            'nama'           => 'required|string|max:100',
            'jenis_kelamin'  => 'required|in:L,P',
            'tanggal_lahir'  => 'required|date|before:today',
            'tempat_lahir'   => 'nullable|string|max:100',
            'nama_ayah'      => 'nullable|string|max:100',
            'nama_ibu'       => 'required|string|max:100',
            'alamat'         => 'required|string',
            'telepon_ortu'   => 'nullable|string|max:20',
            'posyandu_id'    => 'required|exists:posyandu,id',
            'user_id'        => 'nullable|exists:users,id',
        ]);

        Balita::create($data);

        return redirect()->route('admin.balita.index')
                         ->with('success', 'Data balita berhasil ditambahkan.');
    }

    public function show(Balita $balita)
    {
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

        return view('admin.balita.show', compact('balita', 'chartData'));
    }

    public function edit(Balita $balita)
    {
        $posyandu = Posyandu::where('status', 'active')->orderBy('nama')->get();
        $users    = User::role('ortu')->orderBy('name')->get();
        return view('admin.balita.edit', compact('balita', 'posyandu', 'users'));
    }

    public function update(Request $request, Balita $balita)
    {
        $data = $request->validate([
            'nik'            => 'nullable|string|max:20|unique:balita,nik,' . $balita->id,
            'nama'           => 'required|string|max:100',
            'jenis_kelamin'  => 'required|in:L,P',
            'tanggal_lahir'  => 'required|date|before:today',
            'tempat_lahir'   => 'nullable|string|max:100',
            'nama_ayah'      => 'nullable|string|max:100',
            'nama_ibu'       => 'required|string|max:100',
            'alamat'         => 'required|string',
            'telepon_ortu'   => 'nullable|string|max:20',
            'posyandu_id'    => 'required|exists:posyandu,id',
            'user_id'        => 'nullable|exists:users,id',
            'status'         => 'required|in:active,inactive',
        ]);

        $balita->update($data);

        return redirect()->route('admin.balita.index')
                         ->with('success', 'Data balita berhasil diperbarui.');
    }

    public function destroy(Balita $balita)
    {
        $balita->delete();
        return redirect()->route('admin.balita.index')
                         ->with('success', 'Data balita berhasil dihapus.');
    }
}