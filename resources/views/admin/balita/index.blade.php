@extends('layouts.admin')

@section('title', 'Data Balita')
@section('page-title', 'Data Balita')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Data Balita</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="fas fa-baby me-2"></i>Daftar Balita</h6>
        <a href="{{ route('admin.balita.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah Balita
        </a>
    </div>

    {{-- Filter --}}
    <div class="card-body border-bottom pb-2 pt-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Cari nama / NIK..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="posyandu_id" class="form-control form-control-sm">
                    <option value="">-- Semua Posyandu --</option>
                    @foreach($posyandu as $p)
                        <option value="{{ $p->id }}" {{ request('posyandu_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="jenis_kelamin" class="form-control form-control-sm">
                    <option value="">-- Jenis Kelamin --</option>
                    <option value="L" {{ request('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ request('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-secondary btn-sm w-100">
                    <i class="fas fa-search"></i>
                </button>
            </div>
            @if(request()->hasAny(['search','posyandu_id','jenis_kelamin']))
                <div class="col-md-1">
                    <a href="{{ route('admin.balita.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            @endif
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-sm mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Balita</th>
                        <th>JK</th>
                        <th>Umur</th>
                        <th>Posyandu</th>
                        <th>Status Gizi</th>
                        <th>BB / TB</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($balita as $i => $b)
                        <tr>
                            <td>{{ $balita->firstItem() + $i }}</td>
                            <td>
                                <div class="fw-bold">{{ $b->nama }}</div>
                                @if($b->nik)
                                    <small class="text-muted">NIK: {{ $b->nik }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $b->jenis_kelamin === 'L' ? 'bg-info' : 'bg-pink' }}">
                                    {{ $b->jenis_kelamin_text }}
                                </span>
                            </td>
                            <td>{{ $b->umur_text }}</td>
                            <td>{{ $b->posyandu->nama ?? '-' }}</td>
                            <td>
                                @if($b->pengukuranTerakhir)
                                    <span class="badge bg-{{ $b->pengukuranTerakhir->status_gizi_color }}">
                                        {{ $b->pengukuranTerakhir->status_bbu }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary">Belum diukur</span>
                                @endif
                            </td>
                            <td>
                                @if($b->pengukuranTerakhir)
                                    {{ $b->pengukuranTerakhir->berat_badan }} kg /
                                    {{ $b->pengukuranTerakhir->tinggi_badan }} cm
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                {{-- Tombol aksi rata dalam satu baris --}}
                                <div class="d-flex gap-1 align-items-center flex-wrap">
                                    <a href="{{ route('admin.balita.show', $b->id) }}"
                                       class="btn btn-info btn-sm px-2 py-1" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.pengukuran.create') }}?balita_id={{ $b->id }}"
                                       class="btn btn-success btn-sm px-2 py-1" title="Ukur">
                                        <i class="fas fa-weight"></i>
                                    </a>
                                    <a href="{{ route('admin.balita.edit', $b->id) }}"
                                       class="btn btn-warning btn-sm px-2 py-1" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.balita.destroy', $b->id) }}"
                                          class="d-inline m-0"
                                          onsubmit="return confirm('Hapus data balita {{ $b->nama }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm px-2 py-1" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="fas fa-baby fa-2x mb-2 d-block"></i>
                                Tidak ada data balita ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-footer">
        {{ $balita->links() }}
    </div>
</div>
@endsection
