@extends('layouts.admin')

@section('title', 'Detail Pengukuran')
@section('page-title', 'Detail Pengukuran')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.pengukuran.index') }}">Pencatatan Gizi</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row">
    {{-- Info Balita --}}
    <div class="col-md-4">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-baby mr-2"></i>Info Balita</h3>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-5">Nama</dt>
                    <dd class="col-7">{{ $pengukuran->balita->nama ?? '-' }}</dd>
                    <dt class="col-5">Jenis Kelamin</dt>
                    <dd class="col-7">{{ $pengukuran->balita->jenis_kelamin_text ?? '-' }}</dd>
                    <dt class="col-5">Umur</dt>
                    <dd class="col-7">{{ $pengukuran->umur_bulan }} bulan</dd>
                    <dt class="col-5">Tgl Ukur</dt>
                    <dd class="col-7">{{ $pengukuran->tanggal_ukur->format('d M Y') }}</dd>
                    <dt class="col-5">Kader</dt>
                    <dd class="col-7">{{ $pengukuran->kader->name ?? '-' }}</dd>
                    <dt class="col-5">Posyandu</dt>
                    <dd class="col-7">{{ $pengukuran->posyandu->nama ?? '-' }}</dd>
                </dl>
            </div>
        </div>

        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-ruler mr-2"></i>Hasil Ukur</h3>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4">
                        <div class="h4 text-primary font-weight-bold">{{ $pengukuran->berat_badan }}</div>
                        <small class="text-muted">BB (kg)</small>
                    </div>
                    <div class="col-4">
                        <div class="h4 text-success font-weight-bold">{{ $pengukuran->tinggi_badan }}</div>
                        <small class="text-muted">TB (cm)</small>
                    </div>
                    <div class="col-4">
                        <div class="h4 text-info font-weight-bold">{{ $pengukuran->lingkar_kepala ?? '-' }}</div>
                        <small class="text-muted">LK (cm)</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Hasil Z-Score --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-chart-line mr-2"></i>Hasil Z-Score WHO 2006</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    {{-- BB/U --}}
                    <div class="col-md-4">
                        <div class="card border-{{ $pengukuran->status_gizi_color }} mb-0">
                            <div class="card-body text-center">
                                <div class="h2 font-weight-bold text-{{ $pengukuran->status_gizi_color }}">
                                    {{ $pengukuran->zscore_bbu ?? '-' }}
                                </div>
                                <p class="mb-1 font-weight-bold">Z-Score BB/U</p>
                                <span class="badge badge-{{ $pengukuran->status_gizi_color }} px-3 py-2">
                                    {{ $pengukuran->status_bbu ?? '-' }}
                                </span>
                                <p class="text-muted mt-2 mb-0"><small>Berat Badan per Umur</small></p>
                            </div>
                        </div>
                    </div>

                    {{-- TB/U --}}
                    <div class="col-md-4">
                        <div class="card border-{{ $pengukuran->status_tbu_color }} mb-0">
                            <div class="card-body text-center">
                                <div class="h2 font-weight-bold text-{{ $pengukuran->status_tbu_color }}">
                                    {{ $pengukuran->zscore_tbu ?? '-' }}
                                </div>
                                <p class="mb-1 font-weight-bold">Z-Score TB/U</p>
                                <span class="badge badge-{{ $pengukuran->status_tbu_color }} px-3 py-2">
                                    {{ $pengukuran->status_tbu ?? '-' }}
                                </span>
                                <p class="text-muted mt-2 mb-0"><small>Tinggi Badan per Umur</small></p>
                            </div>
                        </div>
                    </div>

                    {{-- BB/TB --}}
                    <div class="col-md-4">
                        @php
                            $colorBbtb = match($pengukuran->status_bbtb) {
                                'Sangat Kurus' => 'danger', 'Kurus' => 'warning',
                                'Normal' => 'success', default => 'info'
                            };
                        @endphp
                        <div class="card border-{{ $colorBbtb }} mb-0">
                            <div class="card-body text-center">
                                <div class="h2 font-weight-bold text-{{ $colorBbtb }}">
                                    {{ $pengukuran->zscore_bbtb ?? '-' }}
                                </div>
                                <p class="mb-1 font-weight-bold">Z-Score BB/TB</p>
                                <span class="badge badge-{{ $colorBbtb }} px-3 py-2">
                                    {{ $pengukuran->status_bbtb ?? '-' }}
                                </span>
                                <p class="text-muted mt-2 mb-0"><small>Berat Badan per Tinggi</small></p>
                            </div>
                        </div>
                    </div>
                </div>

                @if($pengukuran->isBerisiko())
                <div class="alert alert-danger mt-3 mb-0">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <strong>Perhatian!</strong> Balita ini terindikasi berisiko. Segera lakukan penanganan dan konsultasi dengan tenaga kesehatan.
                </div>
                @else
                <div class="alert alert-success mt-3 mb-0">
                    <i class="fas fa-check-circle mr-2"></i>
                    <strong>Status Gizi Normal.</strong> Pertumbuhan balita dalam rentang normal.
                </div>
                @endif

                @if($pengukuran->catatan)
                <div class="mt-3">
                    <label class="font-weight-bold"><i class="fas fa-sticky-note mr-1"></i> Catatan:</label>
                    <p class="text-muted mb-0">{{ $pengukuran->catatan }}</p>
                </div>
                @endif
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('admin.pengukuran.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>
                <div>
                    <a href="{{ route('admin.pengukuran.edit', $pengukuran) }}" class="btn btn-warning mr-1">
                        <i class="fas fa-edit mr-1"></i> Edit
                    </a>
                    <a href="{{ route('admin.balita.show', $pengukuran->balita) }}" class="btn btn-info">
                        <i class="fas fa-baby mr-1"></i> Lihat Profil Balita
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection