@extends('layouts.admin')

@section('title', 'Pencatatan Gizi')
@section('page-title', 'Pencatatan Gizi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Pencatatan Gizi</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="fas fa-weight mr-2"></i>Data Pengukuran</h6>
        <a href="{{ route('admin.pengukuran.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus mr-1"></i> Tambah Pengukuran
        </a>
    </div>

    {{-- Filter --}}
    <div class="card-body border-bottom pb-3 pt-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Cari nama balita..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="posyandu_id" class="form-control form-control-sm">
                    <option value="">-- Posyandu --</option>
                    @foreach($posyandu as $p)
                        <option value="{{ $p->id }}" {{ request('posyandu_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <select name="bulan" class="form-control form-control-sm">
                    <option value="">Bln</option>
                    @for($m=1; $m<=12; $m++)
                        <option value="{{ $m }}" {{ request('bulan') == $m ? 'selected' : '' }}>{{ $m }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2">
                <select name="tahun" class="form-control form-control-sm">
                    <option value="">-- Tahun --</option>
                    @for($y=now()->year; $y>=now()->year-3; $y--)
                        <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2">
                <select name="status_gizi" class="form-control form-control-sm">
                    <option value="">-- Status Gizi --</option>
                    @foreach(['Gizi Buruk','Gizi Kurang','Normal','Gizi Lebih'] as $s)
                        <option value="{{ $s }}" {{ request('status_gizi') == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-secondary btn-sm mr-1">
                    <i class="fas fa-search"></i>
                </button>
                @if(request()->hasAny(['search','posyandu_id','bulan','tahun','status_gizi']))
                    <a href="{{ route('admin.pengukuran.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-sm mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="4%">No</th>
                        <th>Nama Balita</th>
                        <th>Posyandu</th>
                        <th>Tgl Ukur</th>
                        <th class="text-center">Umur</th>
                        <th class="text-center">BB (kg)</th>
                        <th class="text-center">TB (cm)</th>
                        <th>Status BB/U</th>
                        <th>Status TB/U</th>
                        <th>Kader</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengukuran as $i => $p)
                    <tr {{ $p->isBerisiko() ? 'class=table-danger' : '' }}>
                        <td>{{ $pengukuran->firstItem() + $i }}</td>
                        <td>
                            <a href="{{ route('admin.balita.show', $p->balita) }}" class="font-weight-bold text-dark">
                                {{ $p->balita->nama ?? '-' }}
                            </a>
                            <div class="text-muted" style="font-size:.7rem;">
                                {{ $p->balita->jenis_kelamin === 'L' ? '♂' : '♀' }}
                                {{ $p->balita->jenis_kelamin_text ?? '' }}
                            </div>
                        </td>
                        <td class="small">{{ $p->posyandu->nama ?? '-' }}</td>
                        <td class="small">{{ $p->tanggal_ukur->format('d/m/Y') }}</td>
                        <td class="text-center small">{{ $p->umur_bulan }} bln</td>
                        <td class="text-center font-weight-bold">{{ $p->berat_badan }}</td>
                        <td class="text-center font-weight-bold">{{ $p->tinggi_badan }}</td>
                        <td>
                            <span class="badge badge-{{ $p->status_gizi_color }}">
                                {{ $p->status_bbu ?? '-' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-{{ $p->status_tbu_color }}">
                                {{ $p->status_tbu ?? '-' }}
                            </span>
                        </td>
                        <td class="small text-muted">{{ $p->kader->name ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.pengukuran.show', $p) }}"
                               class="btn btn-info btn-xs" title="Detail"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('admin.pengukuran.edit', $p) }}"
                               class="btn btn-warning btn-xs" title="Edit"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route('admin.pengukuran.destroy', $p) }}"
                                  class="d-inline"
                                  onsubmit="return confirm('Hapus data pengukuran ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-xs" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-2x mb-2 d-block text-light"></i>
                            Tidak ada data pengukuran ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-between align-items-center">
        <span class="text-muted small">Total: {{ $pengukuran->total() }} data</span>
        {{ $pengukuran->links() }}
    </div>
</div>
@endsection