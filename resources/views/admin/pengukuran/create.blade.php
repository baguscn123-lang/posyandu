@extends('layouts.admin')

@section('title', 'Tambah Pengukuran')
@section('page-title', 'Tambah Pengukuran Baru')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.pengukuran.index') }}">Pencatatan Gizi</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title"><i class="fas fa-ruler-combined mr-2"></i>Form Pengukuran Balita</h3>
            </div>
            <form action="{{ route('admin.pengukuran.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Balita <span class="text-danger">*</span></label>
                                <select name="balita_id" id="balita_id" class="form-control @error('balita_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Balita --</option>
                                    @foreach($balita as $b)
                                        <option value="{{ $b->id }}"
                                            data-umur="{{ $b->umur_bulan }}"
                                            data-jk="{{ $b->jenis_kelamin }}"
                                            {{ old('balita_id', $selected?->id) == $b->id ? 'selected' : '' }}>
                                            {{ $b->nama }} ({{ $b->umur_text }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('balita_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Posyandu <span class="text-danger">*</span></label>
                                <select name="posyandu_id" class="form-control @error('posyandu_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Posyandu --</option>
                                    @foreach($posyandu as $p)
                                        <option value="{{ $p->id }}" {{ old('posyandu_id') == $p->id ? 'selected' : '' }}>
                                            {{ $p->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('posyandu_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Tanggal Ukur <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_ukur" class="form-control @error('tanggal_ukur') is-invalid @enderror"
                                    value="{{ old('tanggal_ukur', date('Y-m-d')) }}" required>
                                @error('tanggal_ukur')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Berat Badan (kg) <span class="text-danger">*</span></label>
                                <input type="number" name="berat_badan" step="0.01" min="0.5" max="30"
                                    class="form-control @error('berat_badan') is-invalid @enderror"
                                    value="{{ old('berat_badan') }}" placeholder="cth: 8.5" required>
                                @error('berat_badan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Tinggi Badan (cm) <span class="text-danger">*</span></label>
                                <input type="number" name="tinggi_badan" step="0.01" min="30" max="130"
                                    class="form-control @error('tinggi_badan') is-invalid @enderror"
                                    value="{{ old('tinggi_badan') }}" placeholder="cth: 70.5" required>
                                @error('tinggi_badan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Lingkar Kepala (cm) <small class="text-muted">opsional</small></label>
                                <input type="number" name="lingkar_kepala" step="0.01" min="20" max="60"
                                    class="form-control" value="{{ old('lingkar_kepala') }}" placeholder="cth: 44.0">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Catatan</label>
                                <textarea name="catatan" class="form-control" rows="3"
                                    placeholder="Catatan tambahan (opsional)">{{ old('catatan') }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Info Z-Score otomatis --}}
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-2"></i>
                        <strong>Z-Score</strong> akan dihitung secara otomatis berdasarkan standar WHO 2006 setelah data disimpan.
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('admin.pengukuran.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Simpan & Hitung Z-Score
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection