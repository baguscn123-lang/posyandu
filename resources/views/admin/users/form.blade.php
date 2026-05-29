@extends('layouts.admin')

@section('title', isset($user) ? 'Edit User' : 'Tambah User')
@section('page-title', isset($user) ? 'Edit User' : 'Tambah User')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Manajemen User</a></li>
    <li class="breadcrumb-item active">{{ isset($user) ? 'Edit' : 'Tambah' }}</li>
@endsection

@section('content')
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card">
    <div class="card-header">
        <i class="fas fa-{{ isset($user) ? 'user-edit' : 'user-plus' }} me-2" style="color:var(--brand2)"></i>
        {{ isset($user) ? 'Edit User: '.$user->name : 'Tambah User Baru' }}
    </div>
    <div class="card-body">
        <form method="POST"
              action="{{ isset($user) ? route('admin.users.update', $user) : route('admin.users.store') }}">
            @csrf
            @if(isset($user)) @method('PUT') @endif

            <div class="row g-3">
                {{-- Nama --}}
                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name ?? '') }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Email --}}
                <div class="col-md-6">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email ?? '') }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Role --}}
                <div class="col-md-6">
                    <label class="form-label">Role <span class="text-danger">*</span></label>
                    <select name="role" id="roleSelect"
                            class="form-control @error('role') is-invalid @enderror" required>
                        <option value="">-- Pilih Role --</option>
                        @foreach(['admin','kader','ortu'] as $r)
                            <option value="{{ $r }}"
                                {{ old('role', $user->roles->first()?->name ?? '') === $r ? 'selected' : '' }}>
                                {{ ucfirst($r) }}
                            </option>
                        @endforeach
                    </select>
                    @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Status --}}
                <div class="col-md-6">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-control" required>
                        <option value="active"   {{ old('status', $user->status ?? 'active')   === 'active'   ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ old('status', $user->status ?? '') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                {{-- Posyandu (Kader only) --}}
                <div class="col-12" id="posyanduWrap" style="display:none;">
                    <label class="form-label">Posyandu yang Ditugaskan <span class="text-danger" id="posyanduRequired">*</span></label>
                    <select name="posyandu_id" id="posyanduSelect" class="form-control @error('posyandu_id') is-invalid @enderror">
                        <option value="">-- Pilih Posyandu --</option>
                        @foreach($posyandus as $p)
                            <option value="{{ $p->id }}"
                                {{ old('posyandu_id', $user->kaderPosyandus->first()?->id ?? '') == $p->id ? 'selected' : '' }}>
                                {{ $p->nama }} — {{ $p->kecamatan }}, {{ $p->kota }}
                            </option>
                        @endforeach
                    </select>
                    @error('posyandu_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Telepon --}}
                <div class="col-md-6">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="phone" class="form-control"
                           value="{{ old('phone', $user->phone ?? '') }}" placeholder="08xxxxxxxxxx">
                </div>

                {{-- Alamat --}}
                <div class="col-md-6">
                    <label class="form-label">Alamat</label>
                    <input type="text" name="address" class="form-control"
                           value="{{ old('address', $user->address ?? '') }}">
                </div>

                {{-- Password --}}
                <div class="col-md-6">
                    <label class="form-label">
                        Password {{ isset($user) ? '(kosongkan jika tidak diubah)' : '' }}
                        @if(!isset($user)) <span class="text-danger">*</span> @endif
                    </label>
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           {{ !isset($user) ? 'required' : '' }}
                           placeholder="{{ isset($user) ? 'Isi untuk mengubah password' : 'Min. 8 karakter' }}">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div class="col-md-6">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control"
                           placeholder="Ulangi password">
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end mt-4">
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i>{{ isset($user) ? 'Simpan Perubahan' : 'Buat User' }}
                </button>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection

@section('extra-js')
<script>
const roleSelect    = document.getElementById('roleSelect');
const posyanduWrap  = document.getElementById('posyanduWrap');
const posyanduSel   = document.getElementById('posyanduSelect');

function togglePosyandu() {
    const isKader = roleSelect.value === 'kader';
    posyanduWrap.style.display = isKader ? 'block' : 'none';
    posyanduSel.required = isKader;
}

roleSelect.addEventListener('change', togglePosyandu);
// Jalankan saat load (edit mode)
togglePosyandu();
</script>
@endsection