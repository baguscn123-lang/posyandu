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
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-warning">
                <h3 class="card-title">
                    <i class="fas fa-edit mr-2"></i>Edit Pengukuran —
                    {{ $pengukuran->balita->nama ?? '' }}
                </h3>
            </div>
            <form action="{{ route('admin.pengukuran.update', $pengukuran) }}" method="POST">
                @csrf @method('PUT')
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
                                <select name="balita_id" class="form-control @error('balita_id') is-invalid @enderror" required>
                                    @foreach($balita as $b)
                                        <option value="{{ $b->id }}"
                                            {{ old('balita_id', $pengukuran->balita_id) == $b->id ? 'selected' : '' }}>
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
                                    @foreach($posyandu as $p)
                                        <option value="{{ $p->id }}"
                                            {{ old('posyandu_id', $pengukuran->posyandu_id) == $p->id ? 'selected' : '' }}>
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
                                <input type="date" name="tanggal_ukur"
                                    class="form-control @error('tanggal_ukur') is-invalid @enderror"
                                    value="{{ old('tanggal_ukur', $pengukuran->tanggal_ukur->format('Y-m-d')) }}" required>
                                @error('tanggal_ukur')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Berat Badan (kg) <span class="text-danger">*</span></label>
                                <input type="number" name="berat_badan" step="0.01" min="0.5" max="30"
                                    class="form-control @error('berat_badan') is-invalid @enderror"
                                    value="{{ old('berat_badan', $pengukuran->berat_badan) }}" required>
                                @error('berat_badan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Tinggi Badan (cm) <span class="text-danger">*</span></label>
                                <input type="number" name="tinggi_badan" step="0.01" min="30" max="130"
                                    class="form-control @error('tinggi_badan') is-invalid @enderror"
                                    value="{{ old('tinggi_badan', $pengukuran->tinggi_badan) }}" required>
                                @error('tinggi_badan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Lingkar Kepala (cm)</label>
                                <input type="number" name="lingkar_kepala" step="0.01" min="20" max="60"
                                    class="form-control"
                                    value="{{ old('lingkar_kepala', $pengukuran->lingkar_kepala) }}">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Catatan</label>
                                <textarea name="catatan" class="form-control" rows="3">{{ old('catatan', $pengukuran->catatan) }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Z-Score saat ini --}}
                    <div class="alert alert-secondary">
                        <small><i class="fas fa-info-circle mr-1"></i>
                        Z-Score sebelumnya: BB/U <strong>{{ $pengukuran->zscore_bbu }}</strong> ({{ $pengukuran->status_bbu }}),
                        TB/U <strong>{{ $pengukuran->zscore_tbu }}</strong> ({{ $pengukuran->status_tbu }}).
                        Akan dihitung ulang otomatis setelah disimpan.</small>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('admin.pengukuran.show', $pengukuran) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save mr-1"></i> Simpan & Hitung Ulang Z-Score
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection