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
        <span><i class="fas fa-weight me-2" style="color:var(--brand2)"></i>Data Pengukuran</span>
        <a href="{{ route('admin.pengukuran.create') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus me-1"></i>Tambah Pengukuran
        </a>
    </div>

    {{-- Filter --}}
    <div class="card-body border-bottom py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Cari nama balita..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="posyandu_id" class="form-control form-control-sm">
                    <option value="">-- Posyandu --</option>
                    @foreach($posyandu as $p)
                        <option value="{{ $p->id }}" {{ request('posyandu_id') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="bulan" class="form-control form-control-sm">
                    <option value="">-- Bulan --</option>
                    @for($m=1; $m<=12; $m++)
                        <option value="{{ $m }}" {{ request('bulan') == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-1">
                <input type="number" name="tahun" class="form-control form-control-sm"
                       placeholder="Tahun" value="{{ request('tahun', date('Y')) }}" min="2020" max="{{ date('Y') }}">
            </div>
            <div class="col-md-2">
                <select name="status_gizi" class="form-control form-control-sm">
                    <option value="">-- Status Gizi --</option>
                    @foreach(['Gizi Buruk','Gizi Kurang','Normal','Gizi Lebih'] as $s)
                        <option value="{{ $s }}" {{ request('status_gizi') === $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-secondary btn-sm w-100"><i class="fas fa-search"></i></button>
            </div>
            @if(request()->hasAny(['search','posyandu_id','bulan','tahun','status_gizi']))
            <div class="col-md-1">
                <a href="{{ route('admin.pengukuran.index') }}" class="btn btn-outline-secondary btn-sm w-100"><i class="fas fa-times"></i></a>
            </div>
            @endif
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-sm mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Balita</th>
                        <th>Tanggal</th>
                        <th>Umur</th>
                        <th>BB (kg)</th>
                        <th>TB (cm)</th>
                        <th>Z BB/U</th>
                        <th>Status Gizi</th>
                        <th>Status Tinggi</th>
                        <th>Kader</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengukuran as $i => $p)
                    <tr>
                        <td>{{ $pengukuran->firstItem() + $i }}</td>
                        <td>
                            <a href="{{ route('admin.balita.show', $p->balita) }}" style="color:var(--brand2)">
                                {{ $p->balita->nama ?? '-' }}
                            </a>
                            <div style="font-size:.73rem;color:var(--text-muted)">{{ $p->posyandu->nama ?? '-' }}</div>
                        </td>
                        <td>{{ $p->tanggal_ukur->format('d M Y') }}</td>
                        <td>{{ $p->umur_bulan }} bln</td>
                        <td>{{ $p->berat_badan }}</td>
                        <td>{{ $p->tinggi_badan }}</td>
                        <td>
                            <span style="font-weight:700;color:{{ $p->zscore_bbu < -2 ? 'var(--red)' : ($p->zscore_bbu > 2 ? 'var(--yellow)' : 'var(--green)') }}">
                                {{ $p->zscore_bbu !== null ? ($p->zscore_bbu > 0 ? '+' : '') . $p->zscore_bbu : '-' }}
                            </span>
                        </td>
                        <td><span class="badge bg-{{ $p->status_gizi_color }}">{{ $p->status_bbu ?? '-' }}</span></td>
                        <td><span class="badge bg-{{ $p->status_tbu_color }}">{{ $p->status_tbu ?? '-' }}</span></td>
                        <td style="font-size:.8rem;color:var(--text-muted)">{{ $p->kader->name ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.pengukuran.show', $p) }}" class="btn btn-info btn-xs" title="Detail"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('admin.pengukuran.edit', $p) }}" class="btn btn-warning btn-xs" title="Edit"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route('admin.pengukuran.destroy', $p) }}" class="d-inline"
                                  onsubmit="return confirm('Hapus data pengukuran ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-xs"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center py-4" style="color:var(--text-muted)">
                            <i class="fas fa-weight fa-2x mb-2 d-block"></i>Tidak ada data pengukuran.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">{{ $pengukuran->links() }}</div>
</div>
@endsection