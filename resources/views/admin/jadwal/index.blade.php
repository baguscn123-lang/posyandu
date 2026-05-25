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
        <h6 class="mb-0"><i class="fas fa-calendar-alt mr-2"></i>Daftar Jadwal</h6>
        <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus mr-1"></i> Tambah Jadwal
        </a>
    </div>

    <div class="card-body border-bottom pb-3 pt-3">
        <form method="GET" class="row align-items-end">
            <div class="col-md-4">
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
                <select name="bulan" class="form-control form-control-sm">
                    <option value="">Bulan</option>
                    @for($m=1;$m<=12;$m++)
                        <option value="{{ $m }}" {{ request('bulan') == $m ? 'selected' : '' }}>{{ $m }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-control form-control-sm">
                    <option value="">-- Status --</option>
                    <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Terjadwal</option>
                    <option value="done"       {{ request('status') === 'done'      ? 'selected' : '' }}>Selesai</option>
                    <option value="cancelled"  {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-secondary btn-sm mr-1">
                    <i class="fas fa-search"></i>
                </button>
                @if(request()->hasAny(['posyandu_id','bulan','status']))
                    <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline-secondary btn-sm">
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
                        <th>No</th>
                        <th>Posyandu</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Tema</th>
                        <th>Status</th>
                        <th width="12%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwal as $i => $j)
                    <tr>
                        <td>{{ $jadwal->firstItem() + $i }}</td>
                        <td class="font-weight-bold">{{ $j->posyandu->nama ?? '-' }}</td>
                        <td>
                            <span class="font-weight-bold">{{ $j->tanggal->format('d M Y') }}</span>
                            <div class="text-muted" style="font-size:.72rem;">
                                {{ $j->tanggal->translatedFormat('l') }}
                            </div>
                        </td>
                        <td class="small">{{ substr($j->jam_mulai,0,5) }} – {{ substr($j->jam_selesai,0,5) }}</td>
                        <td class="small text-muted">{{ $j->tema ?? '-' }}</td>
                        <td>
                            @php
                                $badgeColor = match($j->status) {
                                    'scheduled' => 'info',
                                    'done'      => 'success',
                                    'cancelled' => 'danger',
                                    default     => 'secondary',
                                };
                                $badgeText = match($j->status) {
                                    'scheduled' => 'Terjadwal',
                                    'done'      => 'Selesai',
                                    'cancelled' => 'Dibatalkan',
                                    default     => $j->status,
                                };
                            @endphp
                            <span class="badge badge-{{ $badgeColor }}">{{ $badgeText }}</span>
                        </td>
                        <td>
                            <a href="{{ route('admin.jadwal.show', $j) }}"
                               class="btn btn-info btn-xs" title="Detail"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('admin.jadwal.edit', $j) }}"
                               class="btn btn-warning btn-xs" title="Edit"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route('admin.jadwal.destroy', $j) }}"
                                  class="d-inline"
                                  onsubmit="return confirm('Hapus jadwal ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-xs">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="fas fa-calendar-times fa-2x mb-2 d-block text-light"></i>
                            Tidak ada jadwal ditemukan.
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