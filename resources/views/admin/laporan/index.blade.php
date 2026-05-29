@extends('layouts.admin')

@section('title', 'Laporan & Grafik')
@section('page-title', 'Laporan & Grafik Gizi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Laporan</li>
@endsection

@section('content')

{{-- ── Filter ── --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label mb-1" style="font-size:.75rem;color:var(--text-muted);">Bulan</label>
                <select name="bulan" class="form-control form-control-sm">
                    <option value="0" {{ $bulan == 0 ? 'selected' : '' }}>-- Semua Bulan --</option>
                    @for($m=1;$m<=12;$m++)
                        <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-1">
                <label class="form-label mb-1" style="font-size:.75rem;color:var(--text-muted);">Tahun</label>
                <input type="number" name="tahun" class="form-control form-control-sm"
                       value="{{ $tahun }}" min="2020" max="{{ date('Y') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1" style="font-size:.75rem;color:var(--text-muted);">Posyandu</label>
                <select name="posyandu_id" class="form-control form-control-sm">
                    <option value="">-- Semua --</option>
                    @foreach($posyandu as $p)
                        <option value="{{ $p->id }}" {{ $posyanduId == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1" style="font-size:.75rem;color:var(--text-muted);">Kecamatan</label>
                <select name="kecamatan" class="form-control form-control-sm">
                    <option value="">-- Semua Kecamatan --</option>
                    @foreach($daftarKecamatan as $kec)
                        <option value="{{ $kec }}" {{ $kecamatan === $kec ? 'selected' : '' }}>{{ $kec }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1" style="font-size:.75rem;color:var(--text-muted);">Kota</label>
                <select name="kota" class="form-control form-control-sm">
                    <option value="">-- Semua Kota --</option>
                    @foreach($daftarKota as $kt)
                        <option value="{{ $kt }}" {{ $kota === $kt ? 'selected' : '' }}>{{ $kt }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="fas fa-filter"></i>
                </button>
            </div>
            <div class="col-md-1">
                <a href="{{ route('admin.laporan.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </form>
    </div>
</div>

{{-- ── Stat Cards ── --}}
<div class="row g-3 mb-4">
    @php
        $cards = [
            ['Total Diukur',     $pengukuran->count(),  'fas fa-weight',             'brand'],
            ['Balita Berisiko',  $berisiko->count(),    'fas fa-exclamation-triangle','red'],
            ['Partisipasi',      $partisipasi.'%',      'fas fa-percentage',          'green'],
            ['Balita Aktif',     $totalBalita,          'fas fa-baby',                'blue'],
        ];
    @endphp
    @foreach($cards as [$label,$val,$icon,$color])
    <div class="col-md-3">
        <div class="card text-center py-3">
            <i class="{{ $icon }} mb-1" style="font-size:1.4rem;color:var(--{{ $color }})"></i>
            <div style="font-size:.72rem;color:var(--text-muted);text-transform:uppercase;">{{ $label }}</div>
            <div style="font-size:1.8rem;font-weight:900;color:var(--text-h);">{{ $val }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- ── Charts Row ── --}}
<div class="row g-4 mb-4">
    {{-- Distribusi Gizi --}}
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-chart-pie me-2" style="color:var(--brand2)"></i>Distribusi Gizi (BB/U)</div>
            <div class="card-body">
                <canvas id="giziChart" height="200"></canvas>
                <div class="mt-3">
                    @foreach($distribusiGizi as $status => $total)
                    <div class="d-flex justify-content-between" style="font-size:.8rem;padding:4px 0;border-bottom:1px solid var(--border)">
                        <span style="color:var(--text-muted)">{{ $status }}</span>
                        <strong style="color:var(--text-h)">{{ $total }}</strong>
                    </div>
                    @endforeach
                    @if($distribusiGizi->isEmpty())
                        <p class="text-center" style="color:var(--text-muted);font-size:.8rem;margin-top:12px;">Tidak ada data</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Distribusi Tinggi --}}
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-chart-bar me-2" style="color:var(--teal)"></i>Distribusi Tinggi (TB/U)</div>
            <div class="card-body">
                <canvas id="tbuChart" height="200"></canvas>
                <div class="mt-3">
                    @foreach($distribusiTbu as $status => $total)
                    <div class="d-flex justify-content-between" style="font-size:.8rem;padding:4px 0;border-bottom:1px solid var(--border)">
                        <span style="color:var(--text-muted)">{{ $status }}</span>
                        <strong style="color:var(--text-h)">{{ $total }}</strong>
                    </div>
                    @endforeach
                    @if($distribusiTbu->isEmpty())
                        <p class="text-center" style="color:var(--text-muted);font-size:.8rem;margin-top:12px;">Tidak ada data</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Z-Score per Posyandu --}}
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-chart-line me-2" style="color:var(--green)"></i>Rata-rata Z-Score per Posyandu</div>
            <div class="card-body">
                <canvas id="zscore_chart" height="200"></canvas>
                @if($chartZscore->isEmpty())
                    <p class="text-center mt-3" style="color:var(--text-muted);font-size:.8rem;">Tidak ada data</p>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- ── Tabel Balita Berisiko ── --}}
@if($berisiko->count() > 0)
<div class="card mb-4">
    <div class="card-header" style="background:var(--red-bg);border-color:var(--red-border);">
        <i class="fas fa-exclamation-triangle me-2" style="color:var(--red)"></i>
        <span style="color:var(--red)">Balita Memerlukan Perhatian ({{ $berisiko->count() }})</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nama Balita</th>
                        <th>Posyandu</th>
                        <th>Kecamatan</th>
                        <th>BB/U</th>
                        <th>TB/U</th>
                        <th>BB/TB</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($berisiko as $p)
                    <tr>
                        <td>
                            @if($p->balita)
                                <a href="{{ route('admin.balita.show', $p->balita->id) }}" style="color:var(--brand2)">
                                    {{ $p->balita->nama }}
                                </a>
                            @else
                                <span style="color:var(--text-muted)">-</span>
                            @endif
                        </td>
                        <td style="font-size:.82rem;">{{ optional($p->posyandu)->nama ?? '-' }}</td>
                        <td style="font-size:.82rem;color:var(--text-muted)">{{ optional($p->posyandu)->kecamatan ?? '-' }}</td>
                        <td><span class="badge bg-{{ $p->status_gizi_color }}">{{ $p->status_bbu ?? '-' }}</span></td>
                        <td><span class="badge bg-{{ $p->status_tbu_color }}">{{ $p->status_tbu ?? '-' }}</span></td>
                        <td><span class="badge bg-secondary">{{ $p->status_bbtb ?? '-' }}</span></td>
                        <td style="font-size:.8rem;color:var(--text-muted)">
                            {{ $p->tanggal_ukur ? $p->tanggal_ukur->format('d M Y') : '-' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

{{-- ── Tabel Balita Belum Diukur ── --}}
@if(isset($balitaBelumDiukur) && $balitaBelumDiukur->count() > 0)
<div class="card mb-4">
    <div class="card-header" style="background:var(--yellow-bg,rgba(245,158,11,.1));border-color:var(--yellow-border,rgba(245,158,11,.3));">
        <i class="fas fa-clock me-2" style="color:var(--yellow,#f59e0b)"></i>
        <span style="color:var(--yellow,#f59e0b)">Balita Belum Diukur Bulan Ini ({{ $balitaBelumDiukur->count() }})</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nama Balita</th>
                        <th>Umur</th>
                        <th>Posyandu</th>
                        <th>Pengukuran Terakhir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($balitaBelumDiukur as $b)
                    <tr>
                        <td>
                            <a href="{{ route('admin.balita.show', $b) }}" style="color:var(--brand2)">
                                {{ $b->nama }}
                            </a>
                        </td>
                        <td style="font-size:.82rem;">{{ $b->umur_text }}</td>
                        <td style="font-size:.82rem;">{{ optional($b->posyandu)->nama ?? '-' }}</td>
                        <td style="font-size:.82rem;color:var(--text-muted)">
                            @php $lastUkur = $b->pengukuranTerakhir; @endphp
                            @if($lastUkur)
                                {{ $lastUkur->tanggal_ukur->format('d M Y') }}
                                <span class="badge bg-{{ $lastUkur->status_gizi_color }} ms-1">{{ $lastUkur->status_bbu }}</span>
                            @else
                                <span style="color:var(--red,#f43f5e)">Belum pernah diukur</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.pengukuran.create') }}?balita_id={{ $b->id }}"
                               class="btn btn-sm" style="font-size:.75rem;background:var(--green-bg);color:var(--green);border:1px solid var(--green-border);">
                                <i class="fas fa-weight me-1"></i>Ukur Sekarang
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

{{-- ── Tabel Semua Pengukuran ── --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-table me-2" style="color:var(--brand2)"></i>Detail Pengukuran</span>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.laporan.export-pdf') }}?{{ request()->getQueryString() }}"
               class="btn btn-sm" style="background:var(--red-bg);color:var(--red);border:1px solid var(--red-border);">
                <i class="fas fa-file-pdf me-1"></i>PDF
            </a>
            <a href="{{ route('admin.laporan.export-excel') }}?{{ request()->getQueryString() }}"
               class="btn btn-sm" style="background:var(--green-bg);color:var(--green);border:1px solid var(--green-border);">
                <i class="fas fa-file-excel me-1"></i>Excel
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0" id="tabelPengukuran">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Balita</th>
                        <th>Posyandu</th>
                        <th>Kecamatan</th>
                        <th>Tanggal</th>
                        <th>BB</th>
                        <th>TB</th>
                        <th>Z BB/U</th>
                        <th>Status Gizi</th>
                        <th>Status Tinggi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengukuran as $i => $p)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>
                            @if($p->balita)
                                <a href="{{ route('admin.balita.show', $p->balita->id) }}" style="color:var(--brand2)">
                                    {{ $p->balita->nama }}
                                </a>
                            @else
                                <span style="color:var(--text-muted)">-</span>
                            @endif
                        </td>
                        <td style="font-size:.8rem;">{{ optional($p->posyandu)->nama ?? '-' }}</td>
                        <td style="font-size:.8rem;color:var(--text-muted)">{{ optional($p->posyandu)->kecamatan ?? '-' }}</td>
                        <td style="font-size:.8rem;">{{ $p->tanggal_ukur ? $p->tanggal_ukur->format('d M Y') : '-' }}</td>
                        <td>{{ $p->berat_badan }}</td>
                        <td>{{ $p->tinggi_badan }}</td>
                        <td style="font-weight:700;color:{{ $p->zscore_bbu < -2 ? 'var(--red)' : ($p->zscore_bbu > 2 ? 'var(--yellow)' : 'var(--green)') }}">
                            {{ $p->zscore_bbu !== null ? ($p->zscore_bbu > 0 ? '+' : '') . $p->zscore_bbu : '-' }}
                        </td>
                        <td><span class="badge bg-{{ $p->status_gizi_color }}">{{ $p->status_bbu ?? '-' }}</span></td>
                        <td><span class="badge bg-{{ $p->status_tbu_color }}">{{ $p->status_tbu ?? '-' }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-4" style="color:var(--text-muted)">
                            Tidak ada data pengukuran untuk filter ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@section('extra-js')
<script>
// ── Distribusi Gizi Chart ────────────────────────────────────
@if($distribusiGizi->isNotEmpty())
new Chart(document.getElementById('giziChart'), {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($distribusiGizi->keys()) !!},
        datasets: [{ data: {!! json_encode($distribusiGizi->values()) !!},
            backgroundColor: ['#f43f5e','#f59e0b','#10b981','#38bdf8'], borderWidth:2 }]
    },
    options: { responsive:true, plugins:{ legend:{ position:'bottom', labels:{ color:'#a09ec0', font:{size:11} } } } }
});
@endif

// ── TB/U Chart ───────────────────────────────────────────────
@if($distribusiTbu->isNotEmpty())
new Chart(document.getElementById('tbuChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($distribusiTbu->keys()) !!},
        datasets: [{ label:'Jumlah', data: {!! json_encode($distribusiTbu->values()) !!},
            backgroundColor: ['#f43f5e','#f59e0b','#10b981','#38bdf8'],
            borderRadius: 8, borderWidth: 0 }]
    },
    options: {
        responsive:true,
        plugins:{ legend:{ display:false } },
        scales:{ x:{ ticks:{color:'#5a5880'}, grid:{color:'rgba(99,102,241,.06)'} },
                 y:{ ticks:{color:'#5a5880'}, grid:{color:'rgba(99,102,241,.06)'}, beginAtZero:true } }
    }
});
@endif

// ── Z-Score per Posyandu Chart ───────────────────────────────
@if($chartZscore->isNotEmpty())
const zsData = @json($chartZscore);
new Chart(document.getElementById('zscore_chart'), {
    type: 'bar',
    data: {
        labels: zsData.map(d => d.nama),
        datasets: [
            { label:'BB/U', data: zsData.map(d => d.avg_bbu), backgroundColor:'rgba(99,102,241,.7)', borderRadius:6 },
            { label:'TB/U', data: zsData.map(d => d.avg_tbu), backgroundColor:'rgba(16,185,129,.7)', borderRadius:6 },
        ]
    },
    options: {
        responsive:true,
        plugins:{ legend:{ labels:{ color:'#a09ec0', font:{size:10} } } },
        scales:{
            x:{ ticks:{color:'#5a5880',font:{size:9}}, grid:{color:'rgba(99,102,241,.06)'} },
            y:{ ticks:{color:'#5a5880'}, grid:{color:'rgba(99,102,241,.06)'},
                title:{display:true,text:'Rata-rata Z-Score',color:'#a09ec0',font:{size:10}} }
        }
    }
});
@endif
</script>
@endsection