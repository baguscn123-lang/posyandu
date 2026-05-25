@extends('layouts.admin')

@section('title', 'Laporan & Grafik')
@section('page-title', 'Laporan & Grafik Gizi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Laporan & Grafik</li>
@endsection

@section('extra-css')
<style>
    .status-badge { font-size: .75rem; padding: 4px 10px; border-radius: 20px; }
    .stat-card { border-radius: 12px; }
</style>
@endsection

@section('content')

{{-- Filter Form --}}
<div class="card mb-4">
    <div class="card-header bg-light">
        <h6 class="mb-0"><i class="fas fa-filter mr-2 text-primary"></i>Filter Laporan</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.laporan.index') }}" class="row align-items-end">
            <div class="col-md-3 mb-2 mb-md-0">
                <label class="small font-weight-bold">Bulan</label>
                <select name="bulan" class="form-control form-control-sm">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2 mb-2 mb-md-0">
                <label class="small font-weight-bold">Tahun</label>
                <select name="tahun" class="form-control form-control-sm">
                    @for($y = now()->year; $y >= now()->year - 3; $y--)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-4 mb-2 mb-md-0">
                <label class="small font-weight-bold">Posyandu</label>
                <select name="posyandu_id" class="form-control form-control-sm">
                    <option value="">-- Semua Posyandu --</option>
                    @foreach($posyandu as $p)
                        <option value="{{ $p->id }}" {{ $posyanduId == $p->id ? 'selected' : '' }}>
                            {{ $p->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary btn-sm mr-1">
                    <i class="fas fa-search mr-1"></i> Tampilkan
                </button>
                <a href="{{ route('admin.laporan.export-pdf', request()->query()) }}"
                   class="btn btn-danger btn-sm mr-1">
                    <i class="fas fa-file-pdf mr-1"></i> PDF
                </a>
                <a href="{{ route('admin.laporan.export-excel', request()->query()) }}"
                   class="btn btn-success btn-sm">
                    <i class="fas fa-file-excel mr-1"></i> Excel
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Stat Cards --}}
<div class="row mb-4">
    <div class="col-md-3 col-6">
        <div class="info-box stat-card">
            <span class="info-box-icon bg-primary"><i class="fas fa-baby"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Balita</span>
                <span class="info-box-number">{{ $totalBalita }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="info-box stat-card">
            <span class="info-box-icon bg-success"><i class="fas fa-clipboard-check"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Diukur Bulan Ini</span>
                <span class="info-box-number">{{ $diukurBulanIni }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="info-box stat-card">
            <span class="info-box-icon bg-warning"><i class="fas fa-percentage"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Partisipasi</span>
                <span class="info-box-number">{{ $partisipasi }}%</span>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="info-box stat-card">
            <span class="info-box-icon bg-danger"><i class="fas fa-exclamation-triangle"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Balita Berisiko</span>
                <span class="info-box-number">{{ $berisiko->count() }}</span>
            </div>
        </div>
    </div>
</div>

{{-- Grafik Distribusi --}}
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-chart-pie mr-2 text-primary"></i>Distribusi Status BB/U</h6>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                @if($distribusiGizi->count())
                    <canvas id="chartBBU" style="max-height:260px;"></canvas>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-chart-pie fa-3x mb-2 opacity-25"></i><br>
                        <small>Tidak ada data untuk periode ini</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-chart-bar mr-2 text-info"></i>Distribusi Status TB/U</h6>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                @if($distribusiTbu->count())
                    <canvas id="chartTBU" style="max-height:260px;"></canvas>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-chart-bar fa-3x mb-2 opacity-25"></i><br>
                        <small>Tidak ada data untuk periode ini</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Tabel Detail --}}
<div class="card">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h6 class="mb-0">
            <i class="fas fa-table mr-2 text-primary"></i>
            Detail Pengukuran —
            <span class="text-primary">
                {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}
            </span>
        </h6>
        <span class="badge badge-secondary">{{ $pengukuran->count() }} data</span>
    </div>
    <div class="card-body p-0">
        @if($pengukuran->count())
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Balita</th>
                        <th>Posyandu</th>
                        <th>Tgl Ukur</th>
                        <th>BB (kg)</th>
                        <th>TB (cm)</th>
                        <th>Umur (bln)</th>
                        <th>Status BB/U</th>
                        <th>Status TB/U</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengukuran as $i => $p)
                    <tr>
                        <td class="text-muted small">{{ $i + 1 }}</td>
                        <td>
                            <a href="{{ route('admin.balita.show', $p->balita) }}" class="font-weight-bold text-dark">
                                {{ $p->balita->nama }}
                            </a>
                            <div class="text-muted" style="font-size:.72rem;">
                                {{ $p->balita->jenis_kelamin === 'L' ? '♂' : '♀' }}
                            </div>
                        </td>
                        <td class="small">{{ $p->posyandu->nama ?? '-' }}</td>
                        <td class="small">{{ $p->tanggal_ukur->format('d/m/Y') }}</td>
                        <td class="font-weight-bold">{{ $p->berat_badan }}</td>
                        <td class="font-weight-bold">{{ $p->tinggi_badan }}</td>
                        <td class="text-center">{{ $p->umur_bulan }}</td>
                        <td>
                            @php
                                $colorBBU = match($p->status_bbu ?? '') {
                                    'Gizi Buruk'  => 'danger',
                                    'Gizi Kurang' => 'warning',
                                    'Normal'      => 'success',
                                    'Gizi Lebih'  => 'info',
                                    default       => 'secondary',
                                };
                            @endphp
                            <span class="badge badge-{{ $colorBBU }} status-badge">
                                {{ $p->status_bbu ?? '-' }}
                            </span>
                        </td>
                        <td>
                            @php
                                $colorTBU = match($p->status_tbu ?? '') {
                                    'Sangat Pendek' => 'danger',
                                    'Pendek'        => 'warning',
                                    'Normal'        => 'success',
                                    'Tinggi'        => 'info',
                                    default         => 'secondary',
                                };
                            @endphp
                            <span class="badge badge-{{ $colorTBU }} status-badge">
                                {{ $p->status_tbu ?? '-' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
            <div class="text-center py-5 text-muted">
                <i class="fas fa-inbox fa-3x mb-2 opacity-25"></i><br>
                Tidak ada data pengukuran untuk periode yang dipilih.
            </div>
        @endif
    </div>
</div>

@endsection

@section('extra-js')
<script>
@if($distribusiGizi->count())
const labelsBBU = @json($distribusiGizi->keys());
const dataBBU   = @json($distribusiGizi->values());
const colorMap  = {
    'Gizi Buruk':  '#dc3545',
    'Gizi Kurang': '#ffc107',
    'Normal':      '#198754',
    'Gizi Lebih':  '#0dcaf0',
};
new Chart(document.getElementById('chartBBU'), {
    type: 'doughnut',
    data: {
        labels: labelsBBU,
        datasets: [{
            data: dataBBU,
            backgroundColor: labelsBBU.map(l => colorMap[l] ?? '#6c757d'),
            borderWidth: 2,
        }]
    },
    options: {
        plugins: { legend: { position: 'bottom' } },
        cutout: '60%',
    }
});
@endif

@if($distribusiTbu->count())
const labelsTBU = @json($distribusiTbu->keys());
const dataTBU   = @json($distribusiTbu->values());
const colorTBU  = {
    'Sangat Pendek': '#dc3545',
    'Pendek':        '#ffc107',
    'Normal':        '#198754',
    'Tinggi':        '#0dcaf0',
};
new Chart(document.getElementById('chartTBU'), {
    type: 'bar',
    data: {
        labels: labelsTBU,
        datasets: [{
            label: 'Jumlah Balita',
            data: dataTBU,
            backgroundColor: labelsTBU.map(l => colorTBU[l] ?? '#6c757d'),
            borderRadius: 6,
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    }
});
@endif
</script>
@endsection