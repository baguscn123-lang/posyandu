@extends('layouts.ortu')

@section('title', 'Riwayat ' . $balita->nama)
@section('page-title', 'Riwayat Pengukuran')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('user.dashboard') }}" style="color:var(--brand2);text-decoration:none;">Dashboard</a>
    </li>
    <li class="breadcrumb-item active">{{ $balita->nama }}</li>
@endsection

@section('extra-css')
<style>
/* ── Tabel riwayat — dark mode fix ── */
.riwayat-table { width:100%; border-collapse:collapse; }
.riwayat-table thead tr {
    background: var(--bg-card2);
}
.riwayat-table thead th {
    padding: 11px 16px;
    font-size: 10.5px; font-weight: 700;
    color: #94a3b8;               /* abu terang, BUKAN gelap */
    text-transform: uppercase; letter-spacing: .7px;
    white-space: nowrap; text-align: left;
    border-bottom: 1px solid var(--border);
}
.riwayat-table tbody tr {
    background: transparent;      /* TIDAK ada background putih */
    border-bottom: 1px solid rgba(255,255,255,.04);
    transition: background .15s;
}
.riwayat-table tbody tr:hover {
    background: rgba(16,185,129,.04);
}
.riwayat-table tbody td {
    padding: 11px 16px;
    color: #cbd5e1;               /* teks terang */
    background: transparent;      /* TIDAK ada background putih */
    vertical-align: middle;
}
/* Sub-row z-score */
.riwayat-table tbody tr.zscore-row td {
    padding: 2px 16px 10px;
    border-bottom: 1px solid rgba(255,255,255,.04);
}
</style>
@endsection

@section('content')

{{-- ── Info Anak ── --}}
<div class="card mb-4"
     style="background:linear-gradient(135deg,rgba(16,185,129,.1),rgba(5,150,105,.05));
            border-color:rgba(16,185,129,.28);">
    <div class="card-body" style="padding:20px 24px;">
        <div class="row align-items-center g-3">
            <div class="col-auto">
                <div style="width:64px;height:64px;border-radius:16px;
                            background:{{ $balita->jenis_kelamin==='L' ? 'rgba(56,189,248,.12)' : 'rgba(232,121,249,.12)' }};
                            border:1px solid {{ $balita->jenis_kelamin==='L' ? 'rgba(56,189,248,.3)' : 'rgba(232,121,249,.3)' }};
                            display:flex;align-items:center;justify-content:center;font-size:28px;">
                    {{ $balita->jenis_kelamin === 'L' ? '👦' : '👧' }}
                </div>
            </div>
            <div class="col">
                <div style="font-size:20px;font-weight:800;color:#f1f5f9;">{{ $balita->nama }}</div>
                <div style="font-size:12.5px;color:#94a3b8;margin-top:3px;">
                    {{ $balita->jenis_kelamin_text }}
                    &bull; Lahir {{ $balita->tanggal_lahir->format('d M Y') }}
                    &bull; <strong style="color:#34d399;">{{ $balita->umur_text }}</strong>
                    &bull; {{ $balita->posyandu->nama ?? '-' }}
                </div>
                @if($balita->nama_ibu)
                <div style="font-size:11.5px;color:#64748b;margin-top:2px;">
                    <i class="fas fa-user me-1"></i>
                    Ibu: {{ $balita->nama_ibu }}
                    @if($balita->nama_ayah) &nbsp;| Ayah: {{ $balita->nama_ayah }} @endif
                </div>
                @endif
            </div>
            @if($pengukuranTerakhir)
            <div class="col-auto d-none d-md-block text-end">
                <div style="font-size:10px;color:#64748b;text-transform:uppercase;letter-spacing:.6px;">
                    Pengukuran Terakhir
                </div>
                <div style="font-size:22px;font-weight:800;color:#f1f5f9;">
                    {{ $pengukuranTerakhir->berat_badan }}
                    <span style="font-size:13px;font-weight:500;color:#94a3b8;">kg</span>
                </div>
                <div style="font-size:13px;color:#94a3b8;">{{ $pengukuranTerakhir->tinggi_badan }} cm</div>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- ── Charts ── --}}
@if($chartData['labels']->count() >= 2)
<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header" style="color:#6ee7b7;">
                <i class="fas fa-weight me-2"></i>Tren Berat Badan (kg)
            </div>
            <div class="card-body" style="padding:16px;">
                <canvas id="chartBB" height="160"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header" style="color:#7dd3fc;">
                <i class="fas fa-ruler-vertical me-2"></i>Tren Tinggi Badan (cm)
            </div>
            <div class="card-body" style="padding:16px;">
                <canvas id="chartTB" height="160"></canvas>
            </div>
        </div>
    </div>
</div>

@if($chartData['zscore_bbu']->filter()->count() >= 2)
<div class="card mb-4">
    <div class="card-header" style="color:#d8b4fe;">
        <i class="fas fa-chart-area me-2"></i>Tren Z-Score Status Gizi
    </div>
    <div class="card-body" style="padding:16px;">
        <canvas id="chartZscore" height="90"></canvas>
    </div>
</div>
@endif
@endif

{{-- ── Tabel Riwayat ── --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span style="color:#e2e8f0;">
            <i class="fas fa-history me-2" style="color:#34d399;"></i>Riwayat Lengkap Pengukuran
        </span>
        <span style="font-size:11px;color:#64748b;">{{ $riwayat->count() }} data</span>
    </div>

    @if($riwayat->isEmpty())
    <div class="card-body text-center" style="padding:48px 20px;">
        <div style="font-size:40px;margin-bottom:12px;">📏</div>
        <div style="font-size:14px;font-weight:700;color:#e2e8f0;">Belum Ada Data Pengukuran</div>
        <div style="font-size:12.5px;color:#64748b;margin-top:6px;">
            Data akan muncul setelah kader melakukan pengukuran.
        </div>
    </div>
    @else
    <div style="overflow-x:auto;">
        <table class="riwayat-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Umur Saat Ukur</th>
                    <th>BB (kg)</th>
                    <th>TB (cm)</th>
                    <th class="d-none d-md-table-cell">LK (cm)</th>
                    <th>Status BB/U</th>
                    <th class="d-none d-lg-table-cell">Status TB/U</th>
                    <th class="d-none d-lg-table-cell">Status BB/TB</th>
                    <th class="d-none d-xl-table-cell">Catatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($riwayat as $p)
                @php
                    /* ── FIX UTAMA: Umur dihitung dari tanggal_lahir ke tanggal_ukur ──
                       Jangan pakai $p->umur_bulan karena itu umur saat ini,
                       bukan umur saat diukur. Gunakan kolom umur_bulan yang disimpan
                       di tabel pengukuran (sudah diisi saat input). */
                    $umurSaatUkur = $p->umur_bulan;   // kolom di tabel pengukuran
                    // Fallback: hitung manual jika kolom 0 / null
                    if (!$umurSaatUkur && $balita->tanggal_lahir) {
                        $umurSaatUkur = \Carbon\Carbon::parse($balita->tanggal_lahir)
                                            ->diffInMonths(\Carbon\Carbon::parse($p->tanggal_ukur));
                    }

                    $badgeBbu = match(true) {
                        str_contains(strtolower($p->status_bbu ?? ''),'buruk')  => ['rgba(244,63,94,.12)', '#fca5a5','rgba(244,63,94,.3)'],
                        str_contains(strtolower($p->status_bbu ?? ''),'kurang') => ['rgba(245,158,11,.12)','#fcd34d','rgba(245,158,11,.3)'],
                        str_contains(strtolower($p->status_bbu ?? ''),'lebih')  => ['rgba(56,189,248,.12)', '#7dd3fc','rgba(56,189,248,.3)'],
                        !empty($p->status_bbu) => ['rgba(16,185,129,.12)','#6ee7b7','rgba(16,185,129,.3)'],
                        default => ['transparent','#64748b','transparent'],
                    };
                    $badgeTbu = match(true) {
                        str_contains(strtolower($p->status_tbu ?? ''),'sangat') => ['rgba(244,63,94,.12)', '#fca5a5','rgba(244,63,94,.3)'],
                        str_contains(strtolower($p->status_tbu ?? ''),'pendek') => ['rgba(245,158,11,.12)','#fcd34d','rgba(245,158,11,.3)'],
                        !empty($p->status_tbu) => ['rgba(16,185,129,.12)','#6ee7b7','rgba(16,185,129,.3)'],
                        default => ['transparent','#64748b','transparent'],
                    };
                    $badgeBbtb = match(true) {
                        str_contains(strtolower($p->status_bbtb ?? ''),'kurus') => ['rgba(244,63,94,.12)', '#fca5a5','rgba(244,63,94,.3)'],
                        str_contains(strtolower($p->status_bbtb ?? ''),'gemuk') => ['rgba(245,158,11,.12)','#fcd34d','rgba(245,158,11,.3)'],
                        !empty($p->status_bbtb) => ['rgba(16,185,129,.12)','#6ee7b7','rgba(16,185,129,.3)'],
                        default => ['transparent','#64748b','transparent'],
                    };
                @endphp
                <tr>
                    <td>
                        <div style="font-weight:700;color:#e2e8f0;font-size:12.5px;">
                            {{ $p->tanggal_ukur->format('d M Y') }}
                        </div>
                    </td>
                    <td>
                        {{-- FIX: tampilkan umur saat diukur, bukan umur sekarang --}}
                        <span style="font-weight:700;color:#e2e8f0;">{{ $umurSaatUkur }}</span>
                        <span style="color:#64748b;font-size:11px;"> bln</span>
                    </td>
                    <td>
                        <span style="font-weight:700;color:#f1f5f9;">{{ $p->berat_badan }}</span>
                    </td>
                    <td>
                        <span style="font-weight:700;color:#f1f5f9;">{{ $p->tinggi_badan }}</span>
                    </td>
                    <td class="d-none d-md-table-cell" style="color:#94a3b8;">
                        {{ $p->lingkar_kepala ?? '-' }}
                    </td>
                    <td>
                        @if($p->status_bbu)
                        <span style="font-size:11px;font-weight:700;border-radius:20px;padding:3px 9px;
                                     background:{{ $badgeBbu[0] }};color:{{ $badgeBbu[1] }};
                                     border:1px solid {{ $badgeBbu[2] }};">
                            {{ $p->status_bbu }}
                        </span>
                        @else <span style="color:#475569;">-</span> @endif
                    </td>
                    <td class="d-none d-lg-table-cell">
                        @if($p->status_tbu)
                        <span style="font-size:11px;font-weight:700;border-radius:20px;padding:3px 9px;
                                     background:{{ $badgeTbu[0] }};color:{{ $badgeTbu[1] }};
                                     border:1px solid {{ $badgeTbu[2] }};">
                            {{ $p->status_tbu }}
                        </span>
                        @else <span style="color:#475569;">-</span> @endif
                    </td>
                    <td class="d-none d-lg-table-cell">
                        @if($p->status_bbtb)
                        <span style="font-size:11px;font-weight:700;border-radius:20px;padding:3px 9px;
                                     background:{{ $badgeBbtb[0] }};color:{{ $badgeBbtb[1] }};
                                     border:1px solid {{ $badgeBbtb[2] }};">
                            {{ $p->status_bbtb }}
                        </span>
                        @else <span style="color:#475569;">-</span> @endif
                    </td>
                    <td class="d-none d-xl-table-cell" style="font-size:12px;max-width:200px;color:#94a3b8;">
                        {{ $p->catatan ?? '-' }}
                    </td>
                </tr>

                {{-- Z-Score row --}}
                @if($p->zscore_bbu !== null || $p->zscore_tbu !== null || $p->zscore_bbtb !== null)
                <tr class="zscore-row">
                    <td colspan="9">
                        <div style="display:flex;gap:16px;flex-wrap:wrap;font-size:11px;color:#64748b;">
                            @if($p->zscore_bbu !== null)
                            <span>Z BB/U:
                                <strong style="color:{{ $p->zscore_bbu < -2 ? '#fca5a5' : ($p->zscore_bbu > 2 ? '#fcd34d' : '#6ee7b7') }}">
                                    {{ number_format($p->zscore_bbu, 2) }}
                                </strong>
                            </span>
                            @endif
                            @if($p->zscore_tbu !== null)
                            <span>Z TB/U:
                                <strong style="color:{{ $p->zscore_tbu < -2 ? '#fca5a5' : ($p->zscore_tbu > 2 ? '#fcd34d' : '#6ee7b7') }}">
                                    {{ number_format($p->zscore_tbu, 2) }}
                                </strong>
                            </span>
                            @endif
                            @if($p->zscore_bbtb !== null)
                            <span>Z BB/TB:
                                <strong style="color:{{ $p->zscore_bbtb < -2 ? '#fca5a5' : ($p->zscore_bbtb > 2 ? '#fcd34d' : '#6ee7b7') }}">
                                    {{ number_format($p->zscore_bbtb, 2) }}
                                </strong>
                            </span>
                            @endif
                        </div>
                    </td>
                </tr>
                @endif
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

{{-- ── Navigasi anak lain ── --}}
@if($semuaBalita->count() > 1)
<div class="card mt-4">
    <div class="card-header" style="color:#e2e8f0;">
        <i class="fas fa-exchange-alt me-2" style="color:#94a3b8;"></i>Anak Lainnya
    </div>
    <div class="card-body d-flex flex-wrap gap-2">
        @foreach($semuaBalita as $b)
            @if($b->id !== $balita->id)
            <a href="{{ route('user.balita.show', $b) }}"
               style="display:inline-flex;align-items:center;gap:8px;
                      padding:8px 16px;
                      background:var(--bg-card2);border:1px solid var(--border);
                      border-radius:10px;text-decoration:none;
                      color:#94a3b8;font-size:13px;font-weight:600;
                      transition:all .2s;"
               onmouseover="this.style.borderColor='var(--brand)';this.style.color='#34d399'"
               onmouseout="this.style.borderColor='var(--border)';this.style.color='#94a3b8'">
                {{ $b->jenis_kelamin === 'L' ? '👦' : '👧' }} {{ $b->nama }}
            </a>
            @endif
        @endforeach
    </div>
</div>
@endif

@endsection

@section('extra-js')
@if($chartData['labels']->count() >= 2)
<script>
const chartLabels = @json($chartData['labels']);
const chartBBData = @json($chartData['berat_badan']);
const chartTBData = @json($chartData['tinggi_badan']);
const chartZBbu   = @json($chartData['zscore_bbu']);
const chartZTbu   = @json($chartData['zscore_tbu']);

const baseOpts = {
    responsive: true, maintainAspectRatio: true,
    plugins: { legend: { display: false }, tooltip: {
        backgroundColor: '#1e2035', titleColor: '#f1f5f9',
        bodyColor: '#94a3b8', borderColor: '#2d2f4a', borderWidth: 1,
    }},
    scales: {
        x: { ticks:{color:'#475569',font:{size:10}}, grid:{color:'rgba(255,255,255,.03)'} },
        y: { ticks:{color:'#475569',font:{size:10}}, grid:{color:'rgba(255,255,255,.03)'}, beginAtZero:false }
    }
};

new Chart(document.getElementById('chartBB'), {
    type: 'line',
    data: { labels: chartLabels, datasets: [{
        label:'BB (kg)', data: chartBBData,
        borderColor:'#10b981', backgroundColor:'rgba(16,185,129,.1)',
        borderWidth:2.5, fill:true, tension:0.4,
        pointBackgroundColor:'#10b981', pointRadius:5,
    }]},
    options: baseOpts
});

new Chart(document.getElementById('chartTB'), {
    type: 'line',
    data: { labels: chartLabels, datasets: [{
        label:'TB (cm)', data: chartTBData,
        borderColor:'#38bdf8', backgroundColor:'rgba(56,189,248,.1)',
        borderWidth:2.5, fill:true, tension:0.4,
        pointBackgroundColor:'#38bdf8', pointRadius:5,
    }]},
    options: baseOpts
});

@if($chartData['zscore_bbu']->filter()->count() >= 2)
new Chart(document.getElementById('chartZscore'), {
    type: 'line',
    data: { labels: chartLabels, datasets: [
        { label:'Z BB/U', data:chartZBbu, borderColor:'#f59e0b',
          backgroundColor:'transparent', borderWidth:2, tension:0.4,
          pointBackgroundColor:'#f59e0b', pointRadius:4 },
        { label:'Z TB/U', data:chartZTbu, borderColor:'#a855f7',
          backgroundColor:'transparent', borderWidth:2, tension:0.4,
          pointBackgroundColor:'#a855f7', pointRadius:4 },
        { label:'-2', data:Array(chartLabels.length).fill(-2),
          borderColor:'rgba(244,63,94,.4)', borderWidth:1,
          borderDash:[5,4], pointRadius:0, fill:false },
        { label:'+2', data:Array(chartLabels.length).fill(2),
          borderColor:'rgba(244,63,94,.4)', borderWidth:1,
          borderDash:[5,4], pointRadius:0, fill:false },
    ]},
    options: {
        ...baseOpts,
        plugins: { legend: {
            display: true,
            labels: { color:'#94a3b8', font:{size:11}, boxWidth:12 }
        }}
    }
});
@endif
</script>
@endif
@endsection