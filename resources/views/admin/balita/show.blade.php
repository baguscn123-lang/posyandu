@extends('layouts.admin')

@section('title', 'Detail Balita — ' . $balita->nama)
@section('page-title', 'Detail Balita')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.balita.index') }}">Data Balita</a></li>
    <li class="breadcrumb-item active">{{ $balita->nama }}</li>
@endsection

@section('content')
<div class="row g-4">

    {{-- ── Profil Balita ── --}}
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-body text-center pt-4">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center"
                     style="width:80px;height:80px;border-radius:24px;
                            background:linear-gradient(135deg,var(--brand),#a855f7);
                            font-size:2rem;color:#fff;font-weight:800;">
                    {{ $balita->jenis_kelamin === 'L' ? '👦' : '👧' }}
                </div>
                <h5 style="color:var(--text-h);font-weight:800;">{{ $balita->nama }}</h5>
                <span class="badge mb-3" style="background:{{ $balita->jenis_kelamin==='L'?'var(--blue-bg)':'var(--pink-bg)' }};
                      color:{{ $balita->jenis_kelamin==='L'?'var(--blue)':'var(--pink)' }};border:1px solid {{ $balita->jenis_kelamin==='L'?'var(--blue-border)':'var(--pink-border)' }}">
                    {{ $balita->jenis_kelamin_text }}
                </span>

                <div class="text-start mt-2" style="font-size:.85rem;">
                    @php
                        $rows = [
                            ['NIK',       $balita->nik ?? '-',                       'fas fa-id-card'],
                            ['TTL',       ($balita->tempat_lahir ?? '-').', '.(\Carbon\Carbon::parse($balita->tanggal_lahir)->format('d M Y')), 'fas fa-birthday-cake'],
                            ['Umur',      $balita->umur_text,                         'fas fa-clock'],
                            ['Nama Ibu',  $balita->nama_ibu,                          'fas fa-female'],
                            ['Nama Ayah', $balita->nama_ayah ?? '-',                  'fas fa-male'],
                            ['Telepon',   $balita->telepon_ortu ?? '-',               'fas fa-phone'],
                            ['Alamat',    $balita->alamat,                            'fas fa-map-marker-alt'],
                            ['Posyandu',  $balita->posyandu->nama ?? '-',             'fas fa-clinic-medical'],
                        ];
                    @endphp
                    @foreach($rows as [$label,$val,$icon])
                    <div class="d-flex gap-2 py-2" style="border-bottom:1px solid var(--border);">
                        <i class="{{ $icon }} mt-1" style="color:var(--brand2);width:16px;font-size:.8rem;"></i>
                        <div>
                            <div style="color:var(--text-muted);font-size:.73rem;">{{ $label }}</div>
                            <div style="color:var(--text-p);">{{ $val }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="card-footer d-flex gap-2">
                <a href="{{ route('admin.balita.edit', $balita->id) }}" class="btn btn-sm w-50"
                   style="background:var(--yellow-bg);color:var(--yellow);border:1px solid var(--yellow-border);">
                    <i class="fas fa-edit me-1"></i>Edit
                </a>
                <a href="{{ route('admin.pengukuran.create') }}?balita_id={{ $balita->id }}" class="btn btn-sm w-50"
                   style="background:var(--green-bg);color:var(--green);border:1px solid var(--green-border);">
                    <i class="fas fa-weight me-1"></i>Ukur
                </a>
            </div>
        </div>
    </div>

    {{-- ── Status Gizi Terakhir ── --}}
    <div class="col-lg-8">
        @php $last = $balita->pengukuranTerakhir; @endphp
        @if($last)
        <div class="row g-3 mb-4">
            @php
                $stats = [
                    ['BB/U',  $last->zscore_bbu,  $last->status_bbu,  $last->status_gizi_color, 'fas fa-weight-hanging'],
                    ['TB/U',  $last->zscore_tbu,  $last->status_tbu,  $last->status_tbu_color,  'fas fa-ruler-vertical'],
                    ['BB/TB', $last->zscore_bbtb, $last->status_bbtb, 'secondary',               'fas fa-balance-scale'],
                ];
            @endphp
            @foreach($stats as [$label,$z,$status,$color,$icon])
            <div class="col-md-4">
                <div class="card text-center h-100 py-3">
                    <i class="{{ $icon }} mb-2" style="font-size:1.5rem;color:var(--brand2)"></i>
                    <div style="font-size:.75rem;color:var(--text-muted);">{{ $label }}</div>
                    <div style="font-size:1.6rem;font-weight:800;color:var(--text-h);">
                        {{ $z !== null ? ($z > 0 ? '+' : '') . $z : '-' }}
                    </div>
                    <span class="badge bg-{{ $color }} mt-1">{{ $status ?? '-' }}</span>
                </div>
            </div>
            @endforeach
        </div>

        <div class="row g-3 mb-4">
            <div class="col-4 text-center">
                <div style="color:var(--text-muted);font-size:.75rem;">Berat Badan</div>
                <div style="color:var(--text-h);font-weight:800;font-size:1.3rem;">{{ $last->berat_badan }} <small style="font-size:.7rem;font-weight:400">kg</small></div>
            </div>
            <div class="col-4 text-center">
                <div style="color:var(--text-muted);font-size:.75rem;">Tinggi Badan</div>
                <div style="color:var(--text-h);font-weight:800;font-size:1.3rem;">{{ $last->tinggi_badan }} <small style="font-size:.7rem;font-weight:400">cm</small></div>
            </div>
            <div class="col-4 text-center">
                <div style="color:var(--text-muted);font-size:.75rem;">Lingkar Kepala</div>
                <div style="color:var(--text-h);font-weight:800;font-size:1.3rem;">{{ $last->lingkar_kepala ?? '-' }} <small style="font-size:.7rem;font-weight:400">{{ $last->lingkar_kepala ? 'cm' : '' }}</small></div>
            </div>
        </div>
        @else
        <div class="card p-4 text-center mb-4">
            <i class="fas fa-weight fa-2x mb-2" style="color:var(--text-muted)"></i>
            <p style="color:var(--text-muted)">Belum ada data pengukuran.</p>
            <a href="{{ route('admin.pengukuran.create') }}?balita_id={{ $balita->id }}" class="btn btn-sm btn-primary">Tambah Pengukuran</a>
        </div>
        @endif

        @if($chartData->count() > 1)
        <div class="card">
            <div class="card-header"><i class="fas fa-chart-line me-2" style="color:var(--brand2)"></i>Grafik Tumbuh Kembang</div>
            <div class="card-body">
                <canvas id="tumbuhChart" height="120"></canvas>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- ── Riwayat Pengukuran ── --}}
<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-history me-2" style="color:var(--brand2)"></i>Riwayat Pengukuran</span>
        <a href="{{ route('admin.pengukuran.create') }}?balita_id={{ $balita->id }}"
           class="btn btn-sm" style="background:var(--green-bg);color:var(--green);border:1px solid var(--green-border);">
            <i class="fas fa-plus me-1"></i>Ukur Sekarang
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-sm mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Umur</th>
                        <th>BB (kg)</th>
                        <th>TB (cm)</th>
                        <th>Z-Score BB/U</th>
                        <th>Status Gizi</th>
                        <th>Status Tinggi</th>
                        <th>Dicatat oleh</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($balita->pengukuran as $p)
                    <tr>
                        <td>{{ $p->tanggal_ukur->format('d M Y') }}</td>
                        <td>{{ $p->umur_bulan }} bln</td>
                        <td>{{ $p->berat_badan }}</td>
                        <td>{{ $p->tinggi_badan }}</td>
                        <td>
                            <span style="color:{{ $p->zscore_bbu < -2 ? 'var(--red)' : ($p->zscore_bbu > 2 ? 'var(--yellow)' : 'var(--green)') }};font-weight:700;">
                                {{ $p->zscore_bbu !== null ? ($p->zscore_bbu > 0 ? '+' : '') . $p->zscore_bbu : '-' }}
                            </span>
                        </td>
                        <td><span class="badge bg-{{ $p->status_gizi_color }}">{{ $p->status_bbu ?? '-' }}</span></td>
                        <td><span class="badge bg-{{ $p->status_tbu_color }}">{{ $p->status_tbu ?? '-' }}</span></td>
                        <td style="font-size:.8rem;color:var(--text-muted)">{{ $p->kader->name ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4" style="color:var(--text-muted)">Belum ada riwayat pengukuran.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('extra-js')
@if($chartData->count() > 1)
<script>
const cd = @json($chartData);
new Chart(document.getElementById('tumbuhChart'), {
    type: 'line',
    data: {
        labels: cd.map(d => d.bulan),
        datasets: [
            {
                label: 'Berat Badan (kg)',
                data: cd.map(d => d.bb),
                borderColor: '#6366f1', backgroundColor: 'rgba(99,102,241,.1)',
                yAxisID: 'y', tension: .4, fill: true, pointRadius: 4,
            },
            {
                label: 'Tinggi Badan (cm)',
                data: cd.map(d => d.tb),
                borderColor: '#10b981', backgroundColor: 'rgba(16,185,129,.1)',
                yAxisID: 'y1', tension: .4, fill: true, pointRadius: 4,
            }
        ]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: { legend: { labels: { color: '#a09ec0' } } },
        scales: {
            x:  { ticks: { color: '#5a5880' }, grid: { color: 'rgba(99,102,241,.08)' } },
            y:  { type:'linear', position:'left',  ticks: { color:'#6366f1' }, grid: { color:'rgba(99,102,241,.08)' }, title:{ display:true, text:'BB (kg)', color:'#6366f1' } },
            y1: { type:'linear', position:'right', ticks: { color:'#10b981' }, grid: { drawOnChartArea:false }, title:{ display:true, text:'TB (cm)', color:'#10b981' } },
        }
    }
});
</script>
@endif
@endsection