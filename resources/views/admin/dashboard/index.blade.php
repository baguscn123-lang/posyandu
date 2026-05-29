{{--
    GANTI SELURUH ISI: resources/views/admin/dashboard/index.blade.php
    
    FIX:
    1. $distribusiGizi->toArray() → (array) $distribusiGizi   (baris 317)
    2. Tabel row background dihapus agar dark mode tidak rusak
--}}
@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('extra-css')
<style>
.bento-grid {
    display: grid;
    grid-template-columns: repeat(12, 1fr);
    gap: 16px;
}
.bento-1   { grid-column: span 3; }
.bento-3   { grid-column: span 8; }
.bento-4   { grid-column: span 4; }
.bento-full{ grid-column: span 12; }
@media(max-width:1200px){
    .bento-1 { grid-column: span 6; }
    .bento-3,.bento-4 { grid-column: span 12; }
}
@media(max-width:768px){
    .bento-1,.bento-3,.bento-4 { grid-column: span 12; }
}

.stat-v2 {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 18px;
    padding: 20px 20px 18px;
    position: relative; overflow: hidden;
    transition: transform .2s, box-shadow .2s;
    height: 100%;
}
.stat-v2:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }
.stat-v2 .sv-glow {
    position: absolute; right: -20px; top: -20px;
    width: 100px; height: 100px; border-radius: 50%;
    filter: blur(30px); opacity: .25; pointer-events: none;
}
.stat-v2 .sv-icon {
    width: 42px; height: 42px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 17px; margin-bottom: 16px;
}
.stat-v2 .sv-val {
    font-size: 30px; font-weight: 800; color: #f1f5f9;
    line-height: 1; letter-spacing: -1px;
}
.stat-v2 .sv-lbl {
    font-size: 11px; font-weight: 700; color: #94a3b8;
    text-transform: uppercase; letter-spacing: .7px; margin-top: 4px;
}
.stat-v2 .sv-trend {
    display: inline-flex; align-items: center; gap: 4px;
    font-size: 11.5px; font-weight: 700;
    padding: 3px 8px; border-radius: 20px;
    margin-top: 10px;
}

.chart-card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 18px;
    overflow: hidden; height: 100%;
}
.chart-card-head {
    padding: 16px 20px 12px;
    display: flex; align-items: center; justify-content: space-between;
    border-bottom: 1px solid var(--border);
}
.chart-card-title {
    font-size: 13px; font-weight: 800; color: #e2e8f0;
    display: flex; align-items: center; gap: 8px;
}
.chart-card-sub { font-size: 11px; color: #64748b; margin-top: 1px; }

.prog-bar { height: 6px; background: var(--bg-card2); border-radius: 6px; overflow: hidden; }
.prog-bar-fill { height: 100%; border-radius: 6px; transition: width .8s cubic-bezier(.4,0,.2,1); }

.greeting-banner {
    background: linear-gradient(135deg, rgba(99,102,241,.18), rgba(168,85,247,.10));
    border: 1px solid rgba(99,102,241,.22);
    border-radius: 18px; padding: 20px 24px;
    display: flex; align-items: center; gap: 16px;
    position: relative; overflow: hidden;
}
.greeting-banner::before {
    content: '';
    position: absolute; right: -30px; top: -30px;
    width: 180px; height: 180px; border-radius: 50%;
    background: radial-gradient(circle, rgba(99,102,241,.2), transparent 70%);
    pointer-events: none;
}
.greeting-time {
    font-size: 12px; font-weight: 700;
    background: rgba(99,102,241,.25); color: #a5b4fc;
    padding: 3px 10px; border-radius: 20px;
    border: 1px solid rgba(99,102,241,.3);
    display: inline-block; margin-bottom: 6px;
}

.quick-action {
    display: flex; align-items: center; gap: 10px;
    padding: 12px 16px;
    background: var(--bg-card2); border: 1px solid var(--border);
    border-radius: 12px; text-decoration: none;
    color: #94a3b8; font-size: 13px; font-weight: 600;
    transition: all .2s;
}
.quick-action:hover {
    background: var(--bg-hover); border-color: var(--brand);
    color: #f1f5f9; transform: translateX(3px);
}
.qa-icon {
    width: 34px; height: 34px; border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; flex-shrink: 0;
}
.jadwal-item {
    display: flex; align-items: center; gap: 14px;
    padding: 12px 18px;
    border-bottom: 1px solid rgba(255,255,255,.04);
    transition: background .15s;
}
.jadwal-item:hover { background: rgba(255,255,255,.02); }

/* ── Tabel dark — FIX teks putih ── */
.dash-table { width: 100%; border-collapse: collapse; }
.dash-table thead tr { background: var(--bg-card2); }
.dash-table thead th {
    padding: 10px 18px;
    font-size: 10.5px; font-weight: 700;
    color: #94a3b8;                     /* abu terang, bukan gelap */
    text-transform: uppercase; letter-spacing: .7px;
    text-align: left; white-space: nowrap;
    border-bottom: 1px solid var(--border);
}
.dash-table tbody tr {
    border-bottom: 1px solid rgba(255,255,255,.04);
    transition: background .15s;
    background: transparent;            /* TIDAK ada background putih */
}
.dash-table tbody tr:hover { background: rgba(255,255,255,.025); }
.dash-table tbody td {
    padding: 11px 18px;
    color: #cbd5e1;                     /* teks terang */
    background: transparent;            /* TIDAK ada background putih */
}
</style>
@endsection

@section('content')

{{-- ── Greeting ── --}}
<div class="greeting-banner mb-4">
    <div style="width:52px;height:52px;border-radius:15px;
                background:linear-gradient(135deg,var(--brand),#a855f7);
                display:flex;align-items:center;justify-content:center;
                font-size:22px;flex-shrink:0;box-shadow:var(--shadow-brand);">
        @php $jam = now()->hour;
        echo $jam < 12 ? '🌤️' : ($jam < 17 ? '☀️' : '🌙'); @endphp
    </div>
    <div style="flex:1;">
        <div class="greeting-time" id="clockBadge">--:--</div>
        <div style="font-size:17px;font-weight:800;color:#f1f5f9;letter-spacing:-.3px;">
            @php echo $jam < 12 ? 'Selamat Pagi' : ($jam < 17 ? 'Selamat Siang' : 'Selamat Malam'); @endphp,
            {{ explode(' ', auth()->user()->name)[0] }}!
        </div>
        <div style="font-size:12.5px;color:#94a3b8;margin-top:2px;">
            @role('admin') Pantau seluruh data posyandu & tumbuh kembang balita. @endrole
            @role('kader') Kelola data balita di posyandu Anda dengan mudah. @endrole
        </div>
    </div>
    <div class="d-none d-md-block text-end" style="flex-shrink:0;">
        <div style="font-size:11px;color:#64748b;">{{ now()->translatedFormat('l, d F Y') }}</div>
        @role('admin')
        <div style="font-size:12px;color:#a5b4fc;font-weight:700;margin-top:3px;">
            <i class="fas fa-circle" style="font-size:7px;margin-right:4px;"></i> Admin Mode
        </div>
        @endrole
        @role('kader')
        <div style="font-size:12px;color:#7dd3fc;font-weight:700;margin-top:3px;">
            <i class="fas fa-circle" style="font-size:7px;margin-right:4px;"></i> Kader Mode
        </div>
        @endrole
    </div>
</div>

{{-- ── Bento ── --}}
<div class="bento-grid">

    {{-- Stat: Balita --}}
    <div class="bento-1">
        <div class="stat-v2" style="border-top:2px solid var(--brand);">
            <div class="sv-glow" style="background:var(--brand);"></div>
            <div class="sv-icon" style="background:rgba(99,102,241,.15);color:#a5b4fc;">
                <i class="fas fa-baby"></i>
            </div>
            <div class="sv-val">{{ $totalBalita }}</div>
            <div class="sv-lbl">Total Balita</div>
            <div class="sv-trend" style="background:rgba(16,185,129,.12);color:#6ee7b7;">
                <i class="fas fa-arrow-up" style="font-size:9px;"></i> Aktif
            </div>
        </div>
    </div>

    {{-- Stat: Posyandu --}}
    <div class="bento-1">
        <div class="stat-v2" style="border-top:2px solid #10b981;">
            <div class="sv-glow" style="background:#10b981;"></div>
            <div class="sv-icon" style="background:rgba(16,185,129,.15);color:#6ee7b7;">
                <i class="fas fa-clinic-medical"></i>
            </div>
            <div class="sv-val">{{ $totalPosyandu }}</div>
            <div class="sv-lbl">Posyandu Aktif</div>
            <div class="sv-trend" style="background:rgba(16,185,129,.12);color:#6ee7b7;">
                <i class="fas fa-check-circle" style="font-size:9px;"></i> Beroperasi
            </div>
        </div>
    </div>

    {{-- Stat: Kader --}}
    <div class="bento-1">
        <div class="stat-v2" style="border-top:2px solid #38bdf8;">
            <div class="sv-glow" style="background:#38bdf8;"></div>
            <div class="sv-icon" style="background:rgba(56,189,248,.15);color:#7dd3fc;">
                <i class="fas fa-user-nurse"></i>
            </div>
            <div class="sv-val">{{ $totalKader }}</div>
            <div class="sv-lbl">Kader Aktif</div>
            <div class="sv-trend" style="background:rgba(56,189,248,.12);color:#7dd3fc;">
                <i class="fas fa-users" style="font-size:9px;"></i> Terdaftar
            </div>
        </div>
    </div>

    {{-- Stat: Berisiko --}}
    <div class="bento-1">
        @php $ada = $balitaBerisiko->count() > 0; @endphp
        <div class="stat-v2" style="border-top:2px solid {{ $ada ? '#f43f5e' : '#10b981' }};">
            <div class="sv-glow" style="background:{{ $ada ? '#f43f5e' : '#10b981' }};"></div>
            <div class="sv-icon"
                 style="background:{{ $ada ? 'rgba(244,63,94,.15)' : 'rgba(16,185,129,.15)' }};
                        color:{{ $ada ? '#fca5a5' : '#6ee7b7' }};">
                <i class="fas fa-{{ $ada ? 'exclamation-triangle' : 'shield-alt' }}"></i>
            </div>
            <div class="sv-val" style="color:{{ $ada ? '#fca5a5' : '#6ee7b7' }};">
                {{ $balitaBerisiko->count() }}
            </div>
            <div class="sv-lbl">Perlu Perhatian</div>
            @if($ada)
            <div class="sv-trend" style="background:rgba(244,63,94,.12);color:#fca5a5;">
                <i class="fas fa-exclamation" style="font-size:9px;"></i> Segera Ditangani
            </div>
            @else
            <div class="sv-trend" style="background:rgba(16,185,129,.12);color:#6ee7b7;">
                <i class="fas fa-check" style="font-size:9px;"></i> Semua Normal
            </div>
            @endif
        </div>
    </div>

    {{-- Chart: Tren --}}
    <div class="bento-3">
        <div class="chart-card">
            <div class="chart-card-head">
                <div>
                    <div class="chart-card-title">
                        <span style="width:8px;height:8px;border-radius:50%;background:#6366f1;display:inline-block;"></span>
                        Tren Pengukuran
                    </div>
                    <div class="chart-card-sub">6 bulan terakhir</div>
                </div>
                <a href="{{ route('admin.laporan.index') }}"
                   style="font-size:11.5px;color:#a5b4fc;text-decoration:none;font-weight:700;
                          padding:5px 12px;border:1px solid rgba(99,102,241,.25);border-radius:8px;transition:all .2s;"
                   onmouseover="this.style.background='rgba(99,102,241,.12)'"
                   onmouseout="this.style.background=''">
                    Lihat Laporan →
                </a>
            </div>
            <div style="padding:18px 20px;">
                <canvas id="trenChart" height="110"></canvas>
            </div>
        </div>
    </div>

    {{-- Chart: Distribusi Gizi --}}
    <div class="bento-4">
        <div class="chart-card">
            <div class="chart-card-head">
                <div>
                    <div class="chart-card-title">
                        <span style="width:8px;height:8px;border-radius:50%;background:#10b981;display:inline-block;"></span>
                        Status Gizi
                    </div>
                    <div class="chart-card-sub">Distribusi bulan ini</div>
                </div>
            </div>
            <div style="padding:16px 18px;display:flex;align-items:center;gap:16px;">
                <div style="width:130px;height:130px;flex-shrink:0;">
                    <canvas id="giziChart"></canvas>
                </div>
                <div style="flex:1;">
                    @php
                        $giziArr   = (array) $distribusiGizi;
                        $totalGizi = array_sum($giziArr);
                    @endphp
                    @forelse($distribusiGizi as $status => $total)
                    @php
                        $dot = match(true) {
                            str_contains(strtolower($status),'buruk')  => '#f43f5e',
                            str_contains(strtolower($status),'kurang') => '#f59e0b',
                            str_contains(strtolower($status),'lebih')  => '#38bdf8',
                            default => '#10b981',
                        };
                        $pct = $totalGizi > 0 ? round($total / $totalGizi * 100) : 0;
                    @endphp
                    <div style="margin-bottom:10px;">
                        <div style="display:flex;justify-content:space-between;
                                    font-size:12px;margin-bottom:4px;">
                            <span style="display:flex;align-items:center;gap:6px;color:#cbd5e1;">
                                <span style="width:7px;height:7px;border-radius:50%;
                                             background:{{ $dot }};display:inline-block;flex-shrink:0;"></span>
                                {{ $status }}
                            </span>
                            <strong style="color:#f1f5f9;">{{ $total }}</strong>
                        </div>
                        <div class="prog-bar">
                            <div class="prog-bar-fill" style="width:{{ $pct }}%;background:{{ $dot }};"></div>
                        </div>
                    </div>
                    @empty
                    <div style="font-size:12px;color:#64748b;text-align:center;padding:16px 0;">
                        <i class="fas fa-inbox fa-lg mb-2 d-block"></i>Belum ada data bulan ini
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel: Balita Berisiko --}}
    <div class="bento-3">
        <div class="chart-card">
            <div class="chart-card-head">
                <div>
                    <div class="chart-card-title">
                        <span style="width:8px;height:8px;border-radius:50%;background:#f43f5e;display:inline-block;"></span>
                        Balita Perlu Perhatian
                    </div>
                    <div class="chart-card-sub">Gizi buruk / sangat pendek / kurus</div>
                </div>
                <a href="{{ route('admin.pengukuran.index') }}"
                   style="font-size:11.5px;color:#fca5a5;text-decoration:none;font-weight:700;
                          padding:5px 12px;border:1px solid rgba(244,63,94,.25);border-radius:8px;transition:all .2s;"
                   onmouseover="this.style.background='rgba(244,63,94,.1)'"
                   onmouseout="this.style.background=''">
                    Lihat Semua →
                </a>
            </div>

            @if($balitaBerisiko->isEmpty())
            <div style="padding:36px 20px;text-align:center;">
                <div style="font-size:36px;margin-bottom:10px;">🎉</div>
                <div style="font-size:14px;font-weight:700;color:#6ee7b7;">Semua Balita Normal!</div>
                <div style="font-size:12px;color:#64748b;margin-top:4px;">Tidak ada balita berisiko bulan ini</div>
            </div>
            @else
            <div style="overflow-x:auto;">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>Nama Balita</th>
                            <th>Posyandu</th>
                            <th>BB/U</th>
                            <th>TB/U</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($balitaBerisiko->take(6) as $p)
                        <tr>
                            <td>
                                <div style="font-size:13px;font-weight:700;color:#e2e8f0;">
                                    {{ $p->balita->nama ?? '-' }}
                                </div>
                                <div style="font-size:11px;color:#64748b;">
                                    {{ $p->tanggal_ukur->format('d M Y') }}
                                </div>
                            </td>
                            <td style="font-size:12.5px;color:#94a3b8;">
                                {{ $p->balita->posyandu->nama ?? '-' }}
                            </td>
                            <td>
                                @php
                                    $bbu = strtolower($p->status_bbu ?? '');
                                    [$bg,$cl,$bd] = str_contains($bbu,'buruk')
                                        ? ['rgba(244,63,94,.12)',  '#fca5a5','rgba(244,63,94,.3)']
                                        : (str_contains($bbu,'kurang')
                                        ? ['rgba(245,158,11,.12)', '#fcd34d','rgba(245,158,11,.3)']
                                        : (!empty($bbu)
                                        ? ['rgba(16,185,129,.12)', '#6ee7b7','rgba(16,185,129,.3)']
                                        : ['transparent',          '#64748b','transparent']));
                                @endphp
                                <span style="font-size:11px;font-weight:700;border-radius:20px;
                                             padding:3px 9px;background:{{ $bg }};
                                             color:{{ $cl }};border:1px solid {{ $bd }};">
                                    {{ $p->status_bbu ?? '-' }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $tbu = strtolower($p->status_tbu ?? '');
                                    [$bg2,$cl2,$bd2] = str_contains($tbu,'sangat')
                                        ? ['rgba(244,63,94,.12)',  '#fca5a5','rgba(244,63,94,.3)']
                                        : (str_contains($tbu,'pendek')
                                        ? ['rgba(245,158,11,.12)', '#fcd34d','rgba(245,158,11,.3)']
                                        : (!empty($tbu)
                                        ? ['rgba(16,185,129,.12)', '#6ee7b7','rgba(16,185,129,.3)']
                                        : ['transparent',          '#64748b','transparent']));
                                @endphp
                                <span style="font-size:11px;font-weight:700;border-radius:20px;
                                             padding:3px 9px;background:{{ $bg2 }};
                                             color:{{ $cl2 }};border:1px solid {{ $bd2 }};">
                                    {{ $p->status_tbu ?? '-' }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

    {{-- Jadwal + Aksi Cepat --}}
    <div class="bento-4">
        <div style="display:flex;flex-direction:column;gap:16px;height:100%;">

            <div class="chart-card" style="flex:1;">
                <div class="chart-card-head">
                    <div class="chart-card-title">
                        <span style="width:8px;height:8px;border-radius:50%;background:#38bdf8;display:inline-block;"></span>
                        Jadwal Mendatang
                    </div>
                    <a href="{{ route('admin.jadwal.index') }}"
                       style="font-size:11px;color:#7dd3fc;text-decoration:none;font-weight:700;">
                        Kelola →
                    </a>
                </div>
                @forelse($jadwalBerikutnya as $j)
                <div class="jadwal-item">
                    <div style="min-width:44px;height:44px;border-radius:12px;
                                background:rgba(56,189,248,.12);border:1px solid rgba(56,189,248,.25);
                                display:flex;flex-direction:column;align-items:center;justify-content:center;flex-shrink:0;">
                        <div style="font-size:17px;font-weight:800;color:#7dd3fc;line-height:1;">
                            {{ $j->tanggal->format('d') }}
                        </div>
                        <div style="font-size:9px;color:#38bdf8;text-transform:uppercase;">
                            {{ $j->tanggal->format('M') }}
                        </div>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:13px;font-weight:700;color:#e2e8f0;
                                    white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                            {{ $j->posyandu->nama }}
                        </div>
                        <div style="font-size:11px;color:#64748b;">
                            {{ $j->jam_mulai }}{{ $j->tema ? ' · '.$j->tema : '' }}
                        </div>
                    </div>
                    @if($j->tanggal->isToday())
                    <span style="font-size:9.5px;font-weight:700;color:#6ee7b7;
                                 background:rgba(16,185,129,.12);border:1px solid rgba(16,185,129,.3);
                                 border-radius:20px;padding:2px 8px;flex-shrink:0;">
                        Hari ini
                    </span>
                    @endif
                </div>
                @empty
                <div style="padding:24px 18px;text-align:center;color:#64748b;font-size:13px;">
                    <i class="fas fa-calendar-times fa-lg mb-2 d-block"></i>Tidak ada jadwal mendatang
                </div>
                @endforelse
            </div>

            <div class="chart-card">
                <div class="chart-card-head" style="padding:13px 16px;">
                    <div class="chart-card-title" style="font-size:12px;">⚡ Aksi Cepat</div>
                </div>
                <div style="padding:10px 12px;display:flex;flex-direction:column;gap:6px;">
                    <a href="{{ route('admin.balita.create') }}" class="quick-action">
                        <div class="qa-icon" style="background:rgba(99,102,241,.15);color:#a5b4fc;">
                            <i class="fas fa-baby"></i>
                        </div>
                        Tambah Balita Baru
                        <i class="fas fa-arrow-right ms-auto" style="font-size:10px;color:#475569;"></i>
                    </a>
                    <a href="{{ route('admin.pengukuran.create') }}" class="quick-action">
                        <div class="qa-icon" style="background:rgba(16,185,129,.15);color:#6ee7b7;">
                            <i class="fas fa-weight"></i>
                        </div>
                        Input Pengukuran
                        <i class="fas fa-arrow-right ms-auto" style="font-size:10px;color:#475569;"></i>
                    </a>
                    <a href="{{ route('admin.jadwal.create') }}" class="quick-action">
                        <div class="qa-icon" style="background:rgba(56,189,248,.15);color:#7dd3fc;">
                            <i class="fas fa-calendar-plus"></i>
                        </div>
                        Buat Jadwal
                        <i class="fas fa-arrow-right ms-auto" style="font-size:10px;color:#475569;"></i>
                    </a>
                    <a href="{{ route('admin.laporan.index') }}" class="quick-action">
                        <div class="qa-icon" style="background:rgba(245,158,11,.15);color:#fcd34d;">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        Lihat Laporan
                        <i class="fas fa-arrow-right ms-auto" style="font-size:10px;color:#475569;"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection

@section('extra-js')
<script>
// Real-time clock
function updateClock() {
    const now = new Date();
    const el  = document.getElementById('clockBadge');
    if (el) el.textContent =
        String(now.getHours()).padStart(2,'0') + ':' +
        String(now.getMinutes()).padStart(2,'0') + ':' +
        String(now.getSeconds()).padStart(2,'0');
}
updateClock();
setInterval(updateClock, 1000);

// Tren Chart
const trenData = @json($trenPengukuran);
new Chart(document.getElementById('trenChart'), {
    type: 'bar',
    data: {
        labels: trenData.map(d => d.bulan),
        datasets: [
            {
                type: 'line', label: 'Tren',
                data: trenData.map(d => d.total),
                borderColor: '#6366f1', backgroundColor: 'transparent',
                borderWidth: 2.5, tension: 0.4,
                pointBackgroundColor: '#6366f1', pointRadius: 5,
            },
            {
                type: 'bar', label: 'Pengukuran',
                data: trenData.map(d => d.total),
                backgroundColor: 'rgba(99,102,241,.18)',
                borderColor: 'rgba(99,102,241,.4)',
                borderWidth: 1, borderRadius: 6,
            }
        ]
    },
    options: {
        responsive: true, maintainAspectRatio: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true,
                 ticks: { color:'#475569', font:{size:11}, stepSize:1 },
                 grid: { color:'rgba(255,255,255,.04)' } },
            x: { ticks: { color:'#475569', font:{size:11} },
                 grid: { color:'rgba(255,255,255,.03)' } }
        }
    }
});

// Gizi Donut
const giziData   = @json($distribusiGizi);
const giziLabels = Object.keys(giziData);
const giziVals   = Object.values(giziData);
if (giziLabels.length > 0) {
    new Chart(document.getElementById('giziChart'), {
        type: 'doughnut',
        data: {
            labels: giziLabels,
            datasets: [{
                data: giziVals,
                backgroundColor: ['#f43f5e','#f59e0b','#10b981','#38bdf8','#a855f7'],
                borderColor: '#181928', borderWidth: 3, hoverOffset: 6,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: true,
            cutout: '70%',
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: ctx => ` ${ctx.label}: ${ctx.raw}` } }
            }
        }
    });
}
</script>
@endsection