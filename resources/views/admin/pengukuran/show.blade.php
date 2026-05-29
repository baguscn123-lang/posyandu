@extends('layouts.admin')

@section('title', 'Detail Pengukuran')
@section('page-title', 'Detail Pengukuran')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.pengukuran.index') }}">Pencatatan Gizi</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row g-4 justify-content-center">
<div class="col-lg-8">

    {{-- Header --}}
    <div class="card mb-4">
        <div class="card-body d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <h5 style="color:var(--text-h);font-weight:800;margin-bottom:4px;">
                    {{ $pengukuran->balita->nama ?? 'Balita' }}
                </h5>
                <div style="font-size:.85rem;color:var(--text-muted)">
                    <i class="fas fa-clinic-medical me-1"></i>{{ $pengukuran->posyandu->nama ?? '-' }}
                    &nbsp;|&nbsp;
                    <i class="fas fa-calendar me-1"></i>{{ $pengukuran->tanggal_ukur->format('d F Y') }}
                    &nbsp;|&nbsp;
                    <i class="fas fa-clock me-1"></i>{{ $pengukuran->umur_bulan }} bulan
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.pengukuran.edit', $pengukuran) }}" class="btn btn-sm"
                   style="background:var(--yellow-bg);color:var(--yellow);border:1px solid var(--yellow-border);">
                    <i class="fas fa-edit me-1"></i>Edit
                </a>
                <a href="{{ route('admin.balita.show', $pengukuran->balita) }}" class="btn btn-sm"
                   style="background:var(--blue-bg);color:var(--blue);border:1px solid var(--blue-border);">
                    <i class="fas fa-baby me-1"></i>Profil Balita
                </a>
            </div>
        </div>
    </div>

    {{-- Antropometri --}}
    <div class="row g-3 mb-4">
        @php
            $antro = [
                ['Berat Badan', $pengukuran->berat_badan.' kg', 'fas fa-weight-hanging', 'brand'],
                ['Tinggi Badan', $pengukuran->tinggi_badan.' cm', 'fas fa-ruler-vertical', 'teal'],
                ['Lingkar Kepala', ($pengukuran->lingkar_kepala ?? '-').($pengukuran->lingkar_kepala ? ' cm' : ''), 'fas fa-circle', 'pink'],
            ];
        @endphp
        @foreach($antro as [$label,$val,$icon,$color])
        <div class="col-md-4">
            <div class="card text-center py-3">
                <i class="{{ $icon }} mb-2" style="font-size:1.5rem;color:var(--{{ $color }})"></i>
                <div style="font-size:.75rem;color:var(--text-muted);">{{ $label }}</div>
                <div style="font-size:1.5rem;font-weight:800;color:var(--text-h);">{{ $val }}</div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Z-Score --}}
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-calculator me-2" style="color:var(--brand2)"></i>Hasil Z-Score WHO 2006</div>
        <div class="card-body">
            <div class="row g-3 text-center">
                @php
                    $scores = [
                        ['BB/U', 'Berat Badan per Umur', $pengukuran->zscore_bbu, $pengukuran->status_bbu, $pengukuran->status_gizi_color],
                        ['TB/U', 'Tinggi Badan per Umur', $pengukuran->zscore_tbu, $pengukuran->status_tbu, $pengukuran->status_tbu_color],
                        ['BB/TB', 'Berat per Tinggi Badan', $pengukuran->zscore_bbtb, $pengukuran->status_bbtb, 'secondary'],
                    ];
                @endphp
                @foreach($scores as [$short,$long,$z,$status,$color])
                <div class="col-md-4">
                    <div style="background:var(--bg-card2);border-radius:var(--radius);padding:20px;border:1px solid var(--border);">
                        <div style="font-size:.72rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">{{ $long }}</div>
                        <div style="font-size:2rem;font-weight:900;color:{{ $z !== null && $z < -2 ? 'var(--red)' : ($z > 2 ? 'var(--yellow)' : 'var(--green)') }};margin:8px 0;">
                            {{ $z !== null ? ($z > 0 ? '+' : '') . $z : '—' }}
                        </div>
                        <span class="badge bg-{{ $color }}">{{ $status ?? '—' }}</span>
                    </div>
                </div>
                @endforeach
            </div>

            @if($pengukuran->catatan)
            <div class="mt-3 p-3 rounded" style="background:var(--bg-card2);border:1px solid var(--border);">
                <div style="font-size:.75rem;color:var(--text-muted);margin-bottom:4px;">Catatan</div>
                <div style="color:var(--text-p);">{{ $pengukuran->catatan }}</div>
            </div>
            @endif
        </div>
    </div>

    {{-- Dicatat oleh --}}
    <div class="card">
        <div class="card-body d-flex align-items-center gap-3" style="font-size:.85rem;">
            <i class="fas fa-user-nurse fa-2x" style="color:var(--brand2)"></i>
            <div>
                <div style="color:var(--text-muted);">Dicatat oleh</div>
                <div style="color:var(--text-h);font-weight:700;">{{ $pengukuran->kader->name ?? 'Sistem' }}</div>
                <div style="color:var(--text-muted);font-size:.75rem;">{{ $pengukuran->created_at->format('d M Y, H:i') }}</div>
            </div>
        </div>
    </div>

</div>
</div>
@endsection