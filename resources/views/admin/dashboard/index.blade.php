@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')

{{-- Stat Cards --}}
<div class="row">
    <div class="col-lg-3 col-md-6">
        <div class="info-box">
            <span class="info-box-icon bg-info"><i class="fas fa-baby"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Balita</span>
                <span class="info-box-number">{{ $totalBalita }}</span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="info-box">
            <span class="info-box-icon bg-success"><i class="fas fa-clinic-medical"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Posyandu</span>
                <span class="info-box-number">{{ $totalPosyandu }}</span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="info-box">
            <span class="info-box-icon bg-warning"><i class="fas fa-user-nurse"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Kader</span>
                <span class="info-box-number">{{ $totalKader }}</span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="info-box">
            <span class="info-box-icon bg-danger"><i class="fas fa-exclamation-triangle"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Balita Berisiko</span>
                <span class="info-box-number">{{ $balitaBerisiko->count() }}</span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- Tren Pengukuran --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="fas fa-chart-line mr-2"></i>Tren Pengukuran 6 Bulan Terakhir</h6>
            </div>
            <div class="card-body">
                <canvas id="trenChart" height="100"></canvas>
            </div>
        </div>
    </div>

    {{-- Distribusi Status Gizi --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0"><i class="fas fa-chart-pie mr-2"></i>Status Gizi Bulan Ini</h6>
            </div>
            <div class="card-body">
                <canvas id="giziChart"></canvas>
                <div class="mt-3">
                    @foreach($distribusiGizi as $status => $total)
                        <div class="d-flex justify-content-between small mb-1">
                            <span>{{ $status }}</span>
                            <strong>{{ $total }}</strong>
                        </div>
                    @endforeach
                    @if(empty($distribusiGizi))
                        <p class="text-muted text-center small mt-3">Belum ada data bulan ini</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- Balita Berisiko --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="fas fa-exclamation-triangle mr-2"></i>Balita Memerlukan Perhatian</h6>
                <a href="{{ route('admin.pengukuran.index') }}?status_gizi=Gizi+Buruk" class="btn btn-sm btn-outline-light">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Balita</th>
                                <th>Posyandu</th>
                                <th>Status Gizi</th>
                                <th>Status Tinggi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($balitaBerisiko as $p)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.balita.show', $p->balita) }}">
                                            {{ $p->balita->nama ?? '-' }}
                                        </a>
                                    </td>
                                    <td>{{ $p->balita->posyandu->nama ?? '-' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $p->status_gizi_color }}">
                                            {{ $p->status_bbu ?? '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $p->status_tbu_color }}">
                                            {{ $p->status_tbu ?? '-' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">
                                        <i class="fas fa-check-circle text-success"></i> Tidak ada balita berisiko
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Jadwal Berikutnya --}}
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0"><i class="fas fa-calendar-alt mr-2"></i>Jadwal Posyandu Berikutnya</h6>
            </div>
            <div class="card-body p-0">
                @forelse($jadwalBerikutnya as $j)
                    <div class="d-flex align-items-center p-3 border-bottom">
                        <div class="bg-primary text-white rounded text-center mr-3" style="min-width:48px;padding:6px 0;">
                            <div style="font-size:1.2rem;font-weight:700;">{{ $j->tanggal->format('d') }}</div>
                            <div style="font-size:10px;">{{ $j->tanggal->format('M') }}</div>
                        </div>
                        <div>
                            <div class="font-weight-bold" style="font-size:.9rem;">{{ $j->posyandu->nama }}</div>
                            <div class="text-muted small">
                                {{ $j->jam_mulai }} – {{ $j->jam_selesai }}
                                @if($j->tema) | {{ $j->tema }} @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted p-4">
                        <i class="fas fa-calendar-times fa-2x mb-2 d-block"></i>
                        Tidak ada jadwal mendatang
                    </div>
                @endforelse
            </div>
            <div class="card-footer text-right">
                <a href="{{ route('admin.jadwal.index') }}" class="btn btn-sm btn-outline-info">
                    Kelola Jadwal
                </a>
            </div>
        </div>
    </div>
</div>

@endsection

@section('extra-js')
<script>
// ── Tren Chart ───────────────────────────────────────────────
const trenData = @json($trenPengukuran);
new Chart(document.getElementById('trenChart'), {
    type: 'line',
    data: {
        labels: trenData.map(d => d.bulan),
        datasets: [{
            label: 'Jumlah Pengukuran',
            data: trenData.map(d => d.total),
            borderColor: '#0d6efd',
            backgroundColor: 'rgba(13,110,253,.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#0d6efd',
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 } }
        }
    }
});

// ── Gizi Chart ───────────────────────────────────────────────
const giziData = @json($distribusiGizi);
const giziLabels = Object.keys(giziData);
const giziValues = Object.values(giziData);

if (giziLabels.length > 0) {
    new Chart(document.getElementById('giziChart'), {
        type: 'doughnut',
        data: {
            labels: giziLabels,
            datasets: [{
                data: giziValues,
                backgroundColor: ['#dc3545','#ffc107','#198754','#0dcaf0'],
                borderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom', labels: { font: { size: 11 } } }
            }
        }
    });
}
</script>
@endsection