@extends('layouts.admin')

@section('title', 'Detail Balita')
@section('page-title', 'Detail Balita')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.balita.index') }}">Data Balita</a></li>
    <li class="breadcrumb-item active">{{ $balita->nama }}</li>
@endsection

@section('content')
<div class="row">
    {{-- Profil Balita --}}
    <div class="col-md-4">
        <div class="card card-primary card-outline">
            <div class="card-body text-center py-4">
                <div class="mb-3">
                    <span style="width:72px;height:72px;border-radius:50%;background:{{ $balita->jenis_kelamin === 'L' ? '#dbeafe' : '#fce7f3' }};
                          display:inline-flex;align-items:center;justify-content:center;font-size:2rem;">
                        {{ $balita->jenis_kelamin === 'L' ? '♂' : '♀' }}
                    </span>
                </div>
                <h5 class="font-weight-bold mb-1">{{ $balita->nama }}</h5>
                <p class="text-muted mb-1 small">{{ $balita->umur_text }}</p>
                <span class="badge {{ $balita->jenis_kelamin === 'L' ? 'badge-info' : 'badge-pink' }} px-3">
                    {{ $balita->jenis_kelamin_text }}
                </span>
                @if($balita->pengukuranTerakhir)
                <div class="mt-3">
                    <span class="badge badge-{{ $balita->pengukuranTerakhir->status_gizi_color }} px-3 py-2" style="font-size:.85rem;">
                        {{ $balita->pengukuranTerakhir->status_bbu }}
                    </span>
                </div>
                @endif
            </div>
            <div class="card-footer p-0">
                <table class="table table-sm table-borderless mb-0 small">
                    <tr><th class="pl-3 text-muted" style="width:45%">Tgl Lahir</th><td>{{ $balita->tanggal_lahir->format('d M Y') }}</td></tr>
                    <tr><th class="pl-3 text-muted">Tempat Lahir</th><td>{{ $balita->tempat_lahir ?? '-' }}</td></tr>
                    <tr><th class="pl-3 text-muted">NIK</th><td>{{ $balita->nik ?? '-' }}</td></tr>
                    <tr><th class="pl-3 text-muted">Nama Ibu</th><td>{{ $balita->nama_ibu }}</td></tr>
                    <tr><th class="pl-3 text-muted">Nama Ayah</th><td>{{ $balita->nama_ayah ?? '-' }}</td></tr>
                    <tr><th class="pl-3 text-muted">Telepon</th><td>{{ $balita->telepon_ortu ?? '-' }}</td></tr>
                    <tr><th class="pl-3 text-muted">Alamat</th><td>{{ $balita->alamat }}</td></tr>
                    <tr><th class="pl-3 text-muted">Posyandu</th><td>{{ $balita->posyandu->nama ?? '-' }}</td></tr>
                    <tr>
                        <th class="pl-3 text-muted">Status</th>
                        <td>
                            <span class="badge {{ $balita->status === 'active' ? 'badge-success' : 'badge-secondary' }}">
                                {{ $balita->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.balita.edit', $balita) }}" class="btn btn-warning btn-sm btn-block mr-1">
                <i class="fas fa-edit mr-1"></i> Edit Data
            </a>
            <a href="{{ route('admin.pengukuran.create') }}?balita_id={{ $balita->id }}" class="btn btn-success btn-sm btn-block">
                <i class="fas fa-weight mr-1"></i> Ukur Sekarang
            </a>
        </div>
    </div>

    {{-- Grafik & Riwayat --}}
    <div class="col-md-8">
        {{-- Grafik Pertumbuhan --}}
        @if($chartData->count() > 1)
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="fas fa-chart-line mr-2"></i>Grafik Pertumbuhan</h6>
            </div>
            <div class="card-body">
                <canvas id="chartBB" height="80"></canvas>
                <hr>
                <canvas id="chartTB" height="80"></canvas>
            </div>
        </div>
        @endif

        {{-- Riwayat Pengukuran --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="fas fa-history mr-2"></i>Riwayat Pengukuran</h6>
                <a href="{{ route('admin.pengukuran.create') }}?balita_id={{ $balita->id }}"
                   class="btn btn-success btn-sm">
                    <i class="fas fa-plus mr-1"></i> Tambah
                </a>
            </div>
            <div class="card-body p-0">
                @if($balita->pengukuran->count())
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tgl Ukur</th>
                                <th class="text-center">Umur</th>
                                <th class="text-center">BB (kg)</th>
                                <th class="text-center">TB (cm)</th>
                                <th>BB/U</th>
                                <th>TB/U</th>
                                <th>Z-Score</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($balita->pengukuran as $p)
                            <tr>
                                <td class="small">{{ $p->tanggal_ukur->format('d/m/Y') }}</td>
                                <td class="text-center small">{{ $p->umur_bulan }} bln</td>
                                <td class="text-center font-weight-bold">{{ $p->berat_badan }}</td>
                                <td class="text-center font-weight-bold">{{ $p->tinggi_badan }}</td>
                                <td>
                                    <span class="badge badge-{{ $p->status_gizi_color }} badge-sm">
                                        {{ $p->status_bbu ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $p->status_tbu_color }} badge-sm">
                                        {{ $p->status_tbu ?? '-' }}
                                    </span>
                                </td>
                                <td class="small text-muted">{{ $p->zscore_bbu }}</td>
                                <td>
                                    <a href="{{ route('admin.pengukuran.show', $p) }}"
                                       class="btn btn-info btn-xs">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-clipboard fa-3x mb-3 opacity-25 d-block"></i>
                    Belum ada data pengukuran.<br>
                    <a href="{{ route('admin.pengukuran.create') }}?balita_id={{ $balita->id }}"
                       class="btn btn-success btn-sm mt-2">
                        <i class="fas fa-plus mr-1"></i> Tambah Pengukuran Pertama
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('extra-js')
@if($chartData->count() > 1)
<script>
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
            tension: .4, fill: true,
            pointBackgroundColor: '#0d6efd', pointRadius: 5,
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
            tension: .4, fill: true,
            pointBackgroundColor: '#198754', pointRadius: 5,
        }]
    },
    options: {
        plugins: { legend: { position: 'bottom' } },
        scales: { y: { beginAtZero: false } }
    }
});
</script>
@endif
@endsection