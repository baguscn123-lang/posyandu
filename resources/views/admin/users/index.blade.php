@extends('layouts.admin')

@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Manajemen User</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-users-cog me-2" style="color:var(--brand2)"></i>Daftar User</span>
        <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus me-1"></i>Tambah User
        </a>
    </div>

    {{-- Filter --}}
    <div class="card-body border-bottom py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Cari nama / email..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="role" class="form-control form-control-sm">
                    <option value="">-- Semua Role --</option>
                    @foreach(['admin','kader','ortu'] as $r)
                        <option value="{{ $r }}" {{ request('role') === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <button class="btn btn-secondary btn-sm w-100"><i class="fas fa-search"></i></button>
            </div>
            @if(request()->hasAny(['search','role']))
            <div class="col-md-1">
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm w-100"><i class="fas fa-times"></i></a>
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
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Posyandu (Kader)</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $i => $u)
                    <tr>
                        <td>{{ $users->firstItem() + $i }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:32px;height:32px;border-radius:9px;flex-shrink:0;
                                            background:linear-gradient(135deg,var(--brand),#a855f7);
                                            display:flex;align-items:center;justify-content:center;
                                            font-size:11px;font-weight:800;color:#fff;">
                                    {{ $u->initials }}
                                </div>
                                <div>
                                    <div style="color:var(--text-h);font-weight:600;">{{ $u->name }}</div>
                                    @if($u->phone)
                                        <div style="font-size:.72rem;color:var(--text-muted)">{{ $u->phone }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td style="font-size:.82rem;">{{ $u->email }}</td>
                        <td>
                            @foreach($u->roles as $role)
                                @php
                                    $rc = match($role->name) {
                                        'admin' => 'danger', 'kader' => 'warning', default => 'info'
                                    };
                                @endphp
                                <span class="badge bg-{{ $rc }}">{{ $role->name }}</span>
                            @endforeach
                        </td>
                        <td style="font-size:.8rem;">
                            @if($u->isKader() && $u->kaderPosyandus->isNotEmpty())
                                @foreach($u->kaderPosyandus as $pos)
                                    <span style="color:var(--teal)"><i class="fas fa-clinic-medical me-1" style="font-size:.7rem"></i>{{ $pos->nama }}</span><br>
                                @endforeach
                            @else
                                <span style="color:var(--text-muted)">—</span>
                            @endif
                        </td>
                        <td>
                            @if($u->status === 'active')
                                <span class="badge" style="background:var(--green-bg);color:var(--green);border:1px solid var(--green-border);">Aktif</span>
                            @else
                                <span class="badge" style="background:var(--red-bg);color:var(--red);border:1px solid var(--red-border);">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-warning btn-xs" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            @if($u->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="d-inline"
                                  onsubmit="return confirm('Hapus user {{ $u->name }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-xs"><i class="fas fa-trash"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4" style="color:var(--text-muted)">
                            <i class="fas fa-users fa-2x mb-2 d-block"></i>Tidak ada user ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">{{ $users->links() }}</div>
</div>
@endsection