<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Balita | Posyandu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Nunito', sans-serif; background: #f4f6fb; }
        .top-navbar { background: linear-gradient(135deg, #0d6efd, #0a58ca); padding: 12px 24px; }
        .hero-card {
            background: linear-gradient(135deg, #0d6efd 0%, #0a4ebf 100%);
            border-radius: 16px; color: #fff; padding: 24px 28px; margin-bottom: 24px;
        }
        .info-card { border-radius: 14px; border: none; box-shadow: 0 2px 12px rgba(0,0,0,.07); }
        .chart-card { border-radius: 14px; border: none; box-shadow: 0 2px 12px rgba(0,0,0,.07); }
        .section-title { font-weight: 800; font-size: 1rem; color: #1a1f2e; margin-bottom: 14px; }
        .status-pill { font-size: .75rem; padding: 4px 12px; border-radius: 20px; font-weight: 700; }
        .riwayat-row:hover { background: #f8f9ff; }
        .gender-badge { width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.2rem;font-weight:800; }
        .gender-L { background:#dbeafe;color:#1d4ed8; }
        .gender-P { background:#fce7f3;color:#be185d; }
    </style>
</head>
<body>

<nav class="top-navbar d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center">
        <a href="{{ route('user.dashboard') }}" class="text-white mr-3">
            <i class="fas fa-arrow-left"></i>
        </a>
        <i class="fas fa-heartbeat text-white mr-2"></i>
        <span class="text-white font-weight-bold">Detail Balita</span>
    </div>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-sm btn-outline-light">
            <i class="fas fa-sign-out-alt"></i>
        </button>
    </form>
</nav>

<div class="container py-4" style="max-width:800px;">

    {{-- Hero --}}
    @php
        $umur = \Carbon\Carbon::parse($balita->tanggal_lahir)->diff(now());
        $pengukuranTerakhir = $balita->pengukuran->last();
        $colorStatus = match($pengukuranTerakhir->status_bbu ?? '') {
            'Gizi Buruk'  => '#dc3545',
            'Gizi Kurang' => '#fd7e14',
            'Normal'      => '#198754',
            'Gizi Lebih'  => '#0dcaf0',
            default       => '#adb5bd',
        };
    @endphp
    <div class="hero-card">
        <div class="d-flex align-items-center">
            <div class="gender-badge gender-{{ $balita->jenis_kelamin }} mr-3">
                {{ $balita->jenis_kelamin === 'L' ? '♂' : '♀' }}
            </div>
            <div>
                <div style="font-size:1.25rem;font-weight:800;">{{ $balita->nama }}</div>
                <div style="font-size:.8rem;opacity:.8;">
                    {{ $umur->y > 0 ? $umur->y . ' tahun ' : '' }}{{ $umur->m }} bulan
                    &nbsp;·&nbsp; Lahir: {{ \Carbon\Carbon::parse($balita->tanggal_lahir)->format('d M Y') }}
                </div>
                <div style="font-size:.78rem;opacity:.75;">
                    <i class="fas fa-clinic-medical mr-1"></i>{{ $balita->posyandu->nama ?? '-' }}
                </div>
            </div>
        </div>

        @if($pengukuranTerakhir)
        <hr style="border-color:rgba(255,255,255,.2);" class="my-3">
        <div class="row text-center">
            <div class="col-3">
                <div style="font-size:1.3rem;font-weight:800;">{{ $pengukuranTerakhir->berat_badan }}</div>
                <div style="font-size:.72rem;opacity:.75;">BB (kg)</div>
            </div>
            <div class="col-3">
                <div style="font-size:1.3rem;font-weight:800;">{{ $pengukuranTerakhir->tinggi_badan }}</div>
                <div style="font-size:.72rem;opacity:.75;">TB (cm)</div>
            </div>
            <div class="col-3">
                <div style="font-size:1.3rem;font-weight:800;">{{ $pengukuranTerakhir->umur_bulan }}</div>
                <div style="font-size:.72rem;opacity:.75;">Usia (bln)</div>
            </div>
            <div class="col-3">
                <div style="background:{{ $colorStatus }}30;border:1.5px solid {{ $colorStatus }};border-radius:8px;padding:2px 6px;">
                    <div style="font-size:.75rem;font-weight:800;color:{{ $colorStatus }};">{{ $pengukuranTerakhir->status_bbu ?? '-' }}</div>
                    <div style="font-size:.65rem;opacity:.75;">Status Gizi</div>
                </div>
            </div>
        </div>
        @endif
    </div>

    {{-- Grafik Berat Badan --}}
    @if($chartData->count() > 0)
    <div class="section-title"><i class="fas fa-chart-line mr-2 text-primary"></i>Grafik Pertumbuhan</div>
    <div class="chart-card card mb-4">
        <div class="card-body">
            <canvas id="chartBB" height="80"></canvas>
        </div>
    </div>
    <div class="chart-card card mb-4">
        <div class="card-body">
            <canvas id="chartTB" height="80"></canvas>
        </div>
    </div>
    @endif

    {{-- Info Detail --}}
    <div class="section-title"><i class="fas fa-info-circle mr-2 text-primary"></i>Informasi Balita</div>
    <div class="info-card card mb-4">
        <div class="card-body">
            <table class="table table-borderless table-sm mb-0">
                <tr>
                    <th style="width:140px;" class="text-muted small">NIK</th>
                    <td class="small">{{ $balita->nik ?? '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted small">Tempat Lahir</th>
                    <td class="small">{{ $balita->tempat_lahir ?? '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted small">Nama Ayah</th>
                    <td class="small">{{ $balita->nama_ayah ?? '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted small">Nama Ibu</th>
                    <td class="small">{{ $balita->nama_ibu }}</td>
                </tr>
                <tr>
                    <th class="text-muted small">Alamat</th>
                    <td class="small">{{ $balita->alamat }}</td>
                </tr>
                <tr>
                    <th class="text-muted small">Posyandu</th>
                    <td class="small">{{ $balita->posyandu->nama ?? '-' }}</td>
                </tr>
            </table>
        </div>
    </div>

    {{-- Riwayat Pengukuran --}}
    <div class="section-title"><i class="fas fa-history mr-2 text-primary"></i>Riwayat Pengukuran</div>
    <div class="info-card card mb-4">
        @if($balita->pengukuran->count())
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>Tanggal</th>
                        <th class="text-center">BB (kg)</th>
                        <th class="text-center">TB (cm)</th>
                        <th class="text-center">Umur</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($balita->pengukuran->sortByDesc('tanggal_ukur') as $p)
                    @php
                        $c = match($p->status_bbu ?? '') {
                            'Gizi Buruk'  => '#dc3545',
                            'Gizi Kurang' => '#fd7e14',
                            'Normal'      => '#198754',
                            'Gizi Lebih'  => '#0dcaf0',
                            default       => '#6c757d',
                        };
                    @endphp
                    <tr class="riwayat-row">
                        <td class="small">{{ $p->tanggal_ukur->format('d/m/Y') }}</td>
                        <td class="text-center font-weight-bold">{{ $p->berat_badan }}</td>
                        <td class="text-center font-weight-bold">{{ $p->tinggi_badan }}</td>
                        <td class="text-center text-muted small">{{ $p->umur_bulan }} bln</td>
                        <td>
                            <span class="status-pill" style="background:{{ $c }}20;color:{{ $c }};">
                                {{ $p->status_bbu ?? '-' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="card-body text-center text-muted py-4">
            <i class="fas fa-clipboard fa-2x mb-2 opacity-25"></i><br>
            <small>Belum ada data pengukuran</small>
        </div>
        @endif
    </div>

    <div class="text-center text-muted small mb-4">
        Sistem Informasi Posyandu &copy; {{ date('Y') }}
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
@if($chartData->count() > 0)
const labels = @json($chartData->pluck('bulan'));
const dataBB = @json($chartData->pluck('bb'));
const dataTB = @json($chartData->pluck('tb'));

new Chart(document.getElementById('chartBB'), {
    type: 'line',
    data: {
        labels,
        datasets: [{
            label: 'Berat Badan (kg)',
            data: dataBB,
            borderColor: '#0d6efd',
            backgroundColor: 'rgba(13,110,253,.1)',
            tension: .4,
            fill: true,
            pointBackgroundColor: '#0d6efd',
            pointRadius: 5,
        }]
    },
    options: {
        plugins: { legend: { position: 'bottom' } },
        scales: { y: { beginAtZero: false } }
    }
});

new Chart(document.getElementById('chartTB'), {
    type: 'line',
    data: {
        labels,
        datasets: [{
            label: 'Tinggi Badan (cm)',
            data: dataTB,
            borderColor: '#198754',
            backgroundColor: 'rgba(25,135,84,.1)',
            tension: .4,
            fill: true,
            pointBackgroundColor: '#198754',
            pointRadius: 5,
        }]
    },
    options: {
        plugins: { legend: { position: 'bottom' } },
        scales: { y: { beginAtZero: false } }
    }
});
@endif
</script>
</body>
</html>