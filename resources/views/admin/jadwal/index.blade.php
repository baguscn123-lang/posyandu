@extends('layouts.admin')

@section('title', 'Jadwal Posyandu')
@section('page-title', 'Jadwal Posyandu')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Jadwal Posyandu</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-calendar-alt me-2" style="color:var(--brand2)"></i>Daftar Jadwal</span>
        <a href="{{ route('admin.jadwal.create') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus me-1"></i>Tambah Jadwal
        </a>
    </div>

    {{-- Filter --}}
    <div class="card-body border-bottom py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <select name="posyandu_id" class="form-control form-control-sm">
                    <option value="">-- Semua Posyandu --</option>
                    @foreach($posyandu as $p)
                        <option value="{{ $p->id }}" {{ request('posyandu_id') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="bulan" class="form-control form-control-sm">
                    <option value="">-- Bulan --</option>
                    @for($m=1;$m<=12;$m++)
                        <option value="{{ $m }}" {{ request('bulan') == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-1">
                <input type="number" name="tahun" class="form-control form-control-sm"
                       value="{{ request('tahun', date('Y')) }}" placeholder="Tahun">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-control form-control-sm">
                    <option value="">-- Status --</option>
                    @foreach(['scheduled'=>'Terjadwal','ongoing'=>'Berlangsung','done'=>'Selesai','cancelled'=>'Dibatalkan'] as $val=>$label)
                        <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <button class="btn btn-secondary btn-sm w-100"><i class="fas fa-search"></i></button>
            </div>
            @if(request()->hasAny(['posyandu_id','bulan','tahun','status']))
            <div class="col-md-1">
                <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline-secondary btn-sm w-100"><i class="fas fa-times"></i></a>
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
                        <th>Posyandu</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Tema</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwal as $i => $j)
                    <tr>
                        <td>{{ $jadwal->firstItem() + $i }}</td>
                        <td style="color:var(--text-h);font-weight:600;">{{ $j->posyandu->nama ?? '-' }}</td>
                        <td>{{ $j->tanggal->format('d M Y') }}</td>
                        <td style="font-size:.82rem;color:var(--text-muted)">{{ $j->jam_mulai }} – {{ $j->jam_selesai }}</td>
                        <td style="font-size:.82rem;">{{ $j->tema ?? '—' }}</td>
                        <td>{!! $j->status_badge !!}</td>
                        <td>
                            <a href="{{ route('admin.jadwal.edit', $j) }}" class="btn btn-warning btn-xs"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route('admin.jadwal.destroy', $j) }}" class="d-inline"
                                  onsubmit="return confirm('Hapus jadwal ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-xs"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4" style="color:var(--text-muted)">
                            <i class="fas fa-calendar-times fa-2x mb-2 d-block"></i>Tidak ada jadwal ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">{{ $jadwal->links() }}</div>
</div>
@endsection