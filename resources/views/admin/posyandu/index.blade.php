@extends('layouts.admin')

@section('title', 'Data Posyandu')
@section('page-title', 'Data Posyandu')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Data Posyandu</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="fas fa-clinic-medical mr-2"></i>Daftar Posyandu</h6>
        <a href="{{ route('admin.posyandu.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus mr-1"></i> Tambah Posyandu
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-sm mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Posyandu</th>
                        <th>Kelurahan</th>
                        <th>Kecamatan</th>
                        <th>Penanggung Jawab</th>
                        <th class="text-center">Jml Balita</th>
                        <th>Status</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posyandu as $i => $p)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><span class="badge badge-secondary">{{ $p->kode }}</span></td>
                        <td class="font-weight-bold">{{ $p->nama }}</td>
                        <td class="small">{{ $p->kelurahan ?? '-' }}</td>
                        <td class="small">{{ $p->kecamatan ?? '-' }}</td>
                        <td class="small">{{ $p->penanggung_jawab ?? '-' }}</td>
                        <td class="text-center">
                            <span class="badge badge-info">{{ $p->balita->count() }}</span>
                        </td>
                        <td>
                            <span class="badge {{ $p->status === 'active' ? 'badge-success' : 'badge-secondary' }}">
                                {{ $p->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.posyandu.show', $p) }}"
                               class="btn btn-info btn-xs"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('admin.posyandu.edit', $p) }}"
                               class="btn btn-warning btn-xs"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route('admin.posyandu.destroy', $p) }}"
                                  class="d-inline" onsubmit="return confirm('Hapus posyandu {{ $p->nama }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-xs">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            Belum ada data posyandu.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection