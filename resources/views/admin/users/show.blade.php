@extends('layouts.admin')

@section('title', 'Detail User')
@section('page-title', 'Detail User')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Manajemen User</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body pt-4 pb-3">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=0d6efd&color=fff&size=100"
                     class="img-circle elevation-2 mb-3" style="width:80px;height:80px;" alt="{{ $user->name }}">
                <h5 class="mb-1 font-weight-bold">{{ $user->name }}</h5>
                <p class="text-muted small mb-2">{{ $user->email }}</p>
                @foreach($user->roles as $role)
                    <span class="badge badge-primary px-3 py-1" style="font-size:.8rem;">
                        {{ ucfirst($role->name) }}
                    </span>
                @endforeach
                <br><br>
                @if($user->status === 'active')
                    <span class="badge badge-success px-3 py-1">Aktif</span>
                @else
                    <span class="badge badge-danger px-3 py-1">Tidak Aktif</span>
                @endif
            </div>
            <div class="card-footer bg-white">
                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning btn-sm btn-block">
                    <i class="fas fa-edit mr-1"></i> Edit User
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-info-circle mr-2 text-primary"></i>Informasi Lengkap</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm">
                    <tr>
                        <th style="width:160px;" class="text-muted">Nama Lengkap</th>
                        <td>{{ $user->name }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Email</th>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">No. Telepon</th>
                        <td>{{ $user->phone ?? '<span class="text-muted">-</span>' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Alamat</th>
                        <td>{{ $user->address ?? '<span class="text-muted">-</span>' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Role</th>
                        <td>
                            @foreach($user->roles as $role)
                                <span class="badge badge-primary">{{ ucfirst($role->name) }}</span>
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted">Status</th>
                        <td>
                            @if($user->status === 'active')
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-danger">Tidak Aktif</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted">Terdaftar</th>
                        <td class="text-muted small">{{ $user->created_at->format('d M Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Diperbarui</th>
                        <td class="text-muted small">{{ $user->updated_at->format('d M Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Jika role ortu, tampilkan data balita --}}
        @if($user->hasRole('ortu'))
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-baby mr-2 text-info"></i>Data Balita Terdaftar</h6>
            </div>
            <div class="card-body p-0">
                @php $balitaList = $user->balita ?? collect(); @endphp
                @if($balitaList->count())
                <table class="table table-sm mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Nama</th>
                            <th>JK</th>
                            <th>Tgl Lahir</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($balitaList as $b)
                        <tr>
                            <td>{{ $b->nama }}</td>
                            <td>{{ $b->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td>{{ \Carbon\Carbon::parse($b->tanggal_lahir)->format('d M Y') }}</td>
                            <td>
                                <span class="badge badge-{{ $b->status === 'active' ? 'success' : 'secondary' }}">
                                    {{ $b->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.balita.show', $b) }}" class="btn btn-xs btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                    <div class="text-center py-3 text-muted small">Belum ada data balita terdaftar.</div>
                @endif
            </div>
        </div>
        @endif

        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
            @if($user->id !== auth()->id())
            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="ml-2"
                  onsubmit="return confirm('Hapus user ini? Tindakan tidak dapat dibatalkan.')">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">
                    <i class="fas fa-trash mr-1"></i> Hapus User
                </button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection