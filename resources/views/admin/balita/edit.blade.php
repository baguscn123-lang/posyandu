@extends('layouts.admin')

@section('title', 'Edit Balita')
@section('page-title', 'Edit Data Balita')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.balita.index') }}">Data Balita</a></li>
    <li class="breadcrumb-item active">Edit: {{ $balita->nama }}</li>
@endsection

@section('content')
<div class="row justify-content-center">
<div class="col-lg-8">
<div class="card">
    <div class="card-header">
        <i class="fas fa-edit me-2" style="color:var(--yellow)"></i>Edit Data Balita
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.balita.update', ['balita' => $balita->id]) }}">
            @csrf @method('PUT')

            <h6 class="mb-3" style="color:var(--brand2);font-size:.8rem;letter-spacing:1px;text-transform:uppercase;">Identitas Balita</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                           value="{{ old('nama', $balita->nama) }}" required>
                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">NIK</label>
                    <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror"
                           value="{{ old('nik', $balita->nik) }}" maxlength="20">
                    @error('nik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                    <select name="jenis_kelamin" class="form-control" required>
                        <option value="L" {{ old('jenis_kelamin', $balita->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin', $balita->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control"
                           value="{{ old('tempat_lahir', $balita->tempat_lahir) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror"
                           value="{{ old('tanggal_lahir', $balita->tanggal_lahir->format('Y-m-d')) }}"
                           max="{{ now()->subDay()->toDateString() }}" required>
                    @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Posyandu <span class="text-danger">*</span></label>
                    <select name="posyandu_id" class="form-control" required>
                        @foreach($posyandu as $p)
                            <option value="{{ $p->id }}" {{ old('posyandu_id', $balita->posyandu_id) == $p->id ? 'selected' : '' }}>
                                {{ $p->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="active"   {{ old('status', $balita->status) === 'active'   ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ old('status', $balita->status) === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>
            </div>

            <h6 class="mb-3" style="color:var(--brand2);font-size:.8rem;letter-spacing:1px;text-transform:uppercase;">Data Orang Tua</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Nama Ibu <span class="text-danger">*</span></label>
                    <input type="text" name="nama_ibu" class="form-control @error('nama_ibu') is-invalid @enderror"
                           value="{{ old('nama_ibu', $balita->nama_ibu) }}" required>
                    @error('nama_ibu')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Ayah</label>
                    <input type="text" name="nama_ayah" class="form-control" value="{{ old('nama_ayah', $balita->nama_ayah) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">No. Telepon Ortu</label>
                    <input type="text" name="telepon_ortu" class="form-control" value="{{ old('telepon_ortu', $balita->telepon_ortu) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Akun Orang Tua (opsional)</label>
                    <select name="ortu_user_id" class="form-control">
                        <option value="">-- Tidak dihubungkan --</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" {{ old('ortu_user_id', $balita->ortu_user_id) == $u->id ? 'selected' : '' }}>
                                {{ $u->name }} ({{ $u->email }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat <span class="text-danger">*</span></label>
                    <textarea name="alamat" class="form-control" rows="2" required>{{ old('alamat', $balita->alamat) }}</textarea>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <a href="{{ route('admin.balita.show', $balita) }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection