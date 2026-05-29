@extends('layouts.admin')

@section('title', 'Edit Pengukuran')
@section('page-title', 'Edit Pengukuran')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.pengukuran.index') }}">Pencatatan Gizi</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card">
    <div class="card-header"><i class="fas fa-edit me-2" style="color:var(--yellow)"></i>Edit Pengukuran</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.pengukuran.update', $pengukuran) }}">
            @csrf @method('PUT')

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Balita <span class="text-danger">*</span></label>
                    <select name="balita_id" class="form-control @error('balita_id') is-invalid @enderror" required>
                        @foreach($balita as $b)
                            <option value="{{ $b->id }}" {{ old('balita_id', $pengukuran->balita_id) == $b->id ? 'selected' : '' }}>
                                {{ $b->nama }} — {{ $b->umur_text }} ({{ $b->jenis_kelamin_text }})
                            </option>
                        @endforeach
                    </select>
                    @error('balita_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Posyandu <span class="text-danger">*</span></label>
                    <select name="posyandu_id" class="form-control" required>
                        @foreach($posyandu as $p)
                            <option value="{{ $p->id }}" {{ old('posyandu_id', $pengukuran->posyandu_id) == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Ukur <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_ukur" class="form-control"
                           value="{{ old('tanggal_ukur', $pengukuran->tanggal_ukur->format('Y-m-d')) }}"
                           max="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Berat Badan (kg) <span class="text-danger">*</span></label>
                    <input type="number" name="berat_badan" class="form-control"
                           value="{{ old('berat_badan', $pengukuran->berat_badan) }}"
                           step="0.01" min="0.5" max="30" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tinggi Badan (cm) <span class="text-danger">*</span></label>
                    <input type="number" name="tinggi_badan" class="form-control"
                           value="{{ old('tinggi_badan', $pengukuran->tinggi_badan) }}"
                           step="0.1" min="30" max="130" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Lingkar Kepala (cm)</label>
                    <input type="number" name="lingkar_kepala" class="form-control"
                           value="{{ old('lingkar_kepala', $pengukuran->lingkar_kepala) }}"
                           step="0.1" min="20" max="60">
                </div>
                <div class="col-12">
                    <label class="form-label">Catatan</label>
                    <textarea name="catatan" class="form-control" rows="2">{{ old('catatan', $pengukuran->catatan) }}</textarea>
                </div>
            </div>

            <div class="mt-3 p-3 rounded" style="background:var(--yellow-bg);border:1px solid var(--yellow-border);">
                <i class="fas fa-info-circle me-1" style="color:var(--yellow)"></i>
                <span style="color:var(--yellow);font-size:.82rem;">Z-Score akan dihitung ulang otomatis saat disimpan.</span>
            </div>

            <div class="d-flex gap-2 justify-content-end mt-4">
                <a href="{{ route('admin.pengukuran.show', $pengukuran) }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan & Hitung Ulang</button>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection