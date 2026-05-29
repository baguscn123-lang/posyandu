@extends('layouts.ortu')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('extra-css')
<style>
/* ══════════════════════════════════════
   DARK MODE FONT FIX — semua teks jelas
   ══════════════════════════════════════ */
body, .card, .card-body, .card-header,
.table td, .table th, p, span, div, a, label {
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

/* Level teks yang terstandar */
.txt-h    { color: #f1f5f9 !important; }   /* heading — putih terang */
.txt-p    { color: #cbd5e1 !important; }   /* body — abu terang */
.txt-mute { color: #94a3b8 !important; }   /* muted — abu medium */
.txt-dim  { color: #64748b !important; }   /* dim — hanya label kecil */

/* ── Bento Grid ── */
.bento {
    display: grid;
    grid-template-columns: repeat(12, 1fr);
    gap: 16px;
}
@media(max-width:1200px) {
    .b-3  { grid-column: span 6 !important; }
    .b-4,.b-8,.b-5,.b-7 { grid-column: span 12 !important; }
}
@media(max-width:768px) {
    [class*="b-"] { grid-column: span 12 !important; }
}

/* ── Greeting Card ── */
.greet-card {
    grid-column: span 12;
    background: linear-gradient(120deg,
        rgba(16,185,129,.18) 0%,
        rgba(5,150,105,.12) 50%,
        rgba(16,185,129,.06) 100%);
    border: 1px solid rgba(16,185,129,.28);
    border-radius: 20px;
    padding: 22px 26px;
    display: flex; align-items: center; gap: 18px;
    position: relative; overflow: hidden;
}
.greet-card::before {
    content: '';
    position: absolute; right: -40px; top: -40px;
    width: 220px; height: 220px; border-radius: 50%;
    background: radial-gradient(circle, rgba(16,185,129,.2) 0%, transparent 70%);
    pointer-events: none;
}
.greet-card::after {
    content: '';
    position: absolute; right: 60px; bottom: -60px;
    width: 140px; height: 140px; border-radius: 50%;
    background: radial-gradient(circle, rgba(52,211,153,.1) 0%, transparent 70%);
    pointer-events: none;
}

/* ── Stat Cards ── */
.stat-card-v2 {
    grid-column: span 3;
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 18px;
    padding: 20px 20px 18px;
    position: relative; overflow: hidden;
    transition: transform .22s, box-shadow .22s;
}
.stat-card-v2:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(0,0,0,.5); }
.stat-card-v2 .glow-bg {
    position: absolute; top: -30px; right: -30px;
    width: 120px; height: 120px; border-radius: 50%;
    filter: blur(35px); opacity: .2; pointer-events: none;
}
.sc-icon {
    width: 44px; height: 44px; border-radius: 13px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; margin-bottom: 14px;
}
.sc-val  { font-size: 32px; font-weight: 800; color: #f1f5f9; line-height: 1; letter-spacing: -1.5px; }
.sc-lbl  { font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: .8px; margin-top: 5px; }
.sc-sub  { font-size: 12px; color: #cbd5e1; margin-top: 8px; }

/* ── Anak Cards ── */
.anak-card {
    grid-column: span 6;
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 18px;
    overflow: hidden;
    transition: border-color .2s, transform .2s;
}
.anak-card:hover { border-color: var(--brand); transform: translateY(-2px); }

.anak-card-head {
    padding: 16px 20px;
    background: var(--bg-card2);
    border-bottom: 1px solid var(--border);
    display: flex; align-items: center; gap: 14px;
}
.anak-avatar {
    width: 48px; height: 48px; border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; flex-shrink: 0;
}
.anak-name    { font-size: 16px; font-weight: 800; color: #f1f5f9; }
.anak-meta    { font-size: 12px; color: #94a3b8; margin-top: 2px; }

.anak-body { padding: 16px 20px; }

/* Metric row */
.metric-row {
    display: flex; gap: 10px; margin-bottom: 14px;
}
.metric-box {
    flex: 1;
    background: var(--bg-base);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 12px 10px;
    text-align: center;
    transition: border-color .18s;
}
.metric-box:hover { border-color: var(--brand); }
.metric-val  { font-size: 20px; font-weight: 800; color: #f1f5f9; line-height: 1; }
.metric-unit { font-size: 10px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-top: 3px; }

/* Status badges inline */
.status-pills { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 12px; }
.sp-item {
    font-size: 11px; font-weight: 700;
    padding: 4px 10px; border-radius: 20px;
    display: flex; align-items: center; gap: 5px;
}
.sp-item .sp-dot { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }

/* Mini chart container */
.mini-chart-wrap { height: 80px; position: relative; }

/* ── Jadwal Card ── */
.jadwal-card {
    grid-column: span 4;
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 18px;
    overflow: hidden;
}
.jadwal-item-row {
    display: flex; align-items: center; gap: 14px;
    padding: 13px 18px;
    border-bottom: 1px solid rgba(255,255,255,.04);
    transition: background .15s;
}
.jadwal-item-row:hover { background: rgba(255,255,255,.025); }
.j-date-box {
    min-width: 44px; height: 44px;
    border-radius: 12px;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    flex-shrink: 0;
}
.j-date-num  { font-size: 17px; font-weight: 800; line-height: 1; }
.j-date-mon  { font-size: 9px; font-weight: 700; text-transform: uppercase; margin-top: 1px; }
.j-name      { font-size: 13px; font-weight: 700; color: #e2e8f0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.j-time      { font-size: 11px; color: #94a3b8; margin-top: 2px; }

/* ── Section header ── */
.sec-head {
    padding: 14px 18px 12px;
    border-bottom: 1px solid var(--border);
    display: flex; align-items: center; justify-content: space-between;
}
.sec-title {
    font-size: 13px; font-weight: 800; color: #e2e8f0;
    display: flex; align-items: center; gap: 8px;
}
.sec-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }

/* ── Empty state ── */
.empty-state {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    padding: 52px 20px; gap: 10px;
}
.empty-emoji { font-size: 48px; line-height: 1; }
.empty-title { font-size: 16px; font-weight: 800; color: #e2e8f0; }
.empty-sub   { font-size: 13px; color: #94a3b8; text-align: center; max-width: 320px; line-height: 1.6; }
</style>
@endsection

@section('content')

{{-- ══════════ BENTO GRID ══════════ --}}
<div class="bento">

    {{-- ── Greeting ── --}}
    <div class="greet-card">
        <div style="width:56px;height:56px;border-radius:16px;
                    background:linear-gradient(135deg,#10b981,#059669);
                    display:flex;align-items:center;justify-content:center;
                    font-size:24px;flex-shrink:0;
                    box-shadow:0 8px 24px rgba(16,185,129,.4);">
            @php $h = now()->hour; echo $h < 12 ? '🌤️' : ($h < 17 ? '☀️' : '🌙'); @endphp
        </div>
        <div style="flex:1;">
            <div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.8px;
                        color:#34d399;margin-bottom:5px;">
                @php echo $h < 12 ? 'Selamat Pagi' : ($h < 17 ? 'Selamat Siang' : 'Selamat Malam'); @endphp
            </div>
            <div style="font-size:20px;font-weight:800;color:#f1f5f9;letter-spacing:-.4px;">
                Halo, {{ explode(' ', auth()->user()->name)[0] }}! 👋
            </div>
            <div style="font-size:13px;color:#94a3b8;margin-top:4px;">
                @if($balitaList->isEmpty())
                    Pantau tumbuh kembang anak Anda di sini.
                @else
                    Anda memiliki
                    <strong style="color:#34d399;">{{ $balitaList->count() }} anak</strong>
                    terdaftar ·
                    <strong style="color:#f1f5f9;">{{ $totalPengukuran }}</strong> total pengukuran
                @endif
            </div>
        </div>
        @if($adaPerhatian)
        <div style="flex-shrink:0;background:rgba(244,63,94,.15);border:1px solid rgba(244,63,94,.3);
                    border-radius:14px;padding:12px 16px;text-align:center;">
            <div style="font-size:20px;">⚠️</div>
            <div style="font-size:11px;font-weight:800;color:#f87171;margin-top:4px;white-space:nowrap;">
                Perlu Perhatian
            </div>
        </div>
        @else
        <div style="flex-shrink:0;background:rgba(16,185,129,.12);border:1px solid rgba(16,185,129,.25);
                    border-radius:14px;padding:12px 16px;text-align:center;">
            <div style="font-size:20px;">✅</div>
            <div style="font-size:11px;font-weight:800;color:#34d399;margin-top:4px;white-space:nowrap;">
                Semua Normal
            </div>
        </div>
        @endif
    </div>

    @if($balitaList->isEmpty())
    {{-- ── Empty State ── --}}
    <div style="grid-column:span 12;">
        <div style="background:var(--bg-card);border:1px dashed rgba(16,185,129,.25);border-radius:20px;">
            <div class="empty-state">
                <div class="empty-emoji">🍼</div>
                <div class="empty-title">Belum Ada Data Anak</div>
                <div class="empty-sub">
                    Data balita Anda belum terhubung ke akun ini.<br>
                    Silakan hubungi kader posyandu untuk menghubungkan data anak Anda.
                </div>
                <a href="{{ route('user.jadwal') }}"
                   style="margin-top:8px;display:inline-flex;align-items:center;gap:8px;
                          padding:10px 22px;background:linear-gradient(135deg,#10b981,#059669);
                          color:#fff;border-radius:12px;font-size:13px;font-weight:700;
                          text-decoration:none;transition:opacity .2s;"
                   onmouseover="this.style.opacity='.85'"
                   onmouseout="this.style.opacity='1'">
                    <i class="fas fa-calendar-alt"></i> Lihat Jadwal Posyandu
                </a>
            </div>
        </div>
    </div>

    @else

    {{-- ── Stat Cards ── --}}
    <div class="stat-card-v2 b-3" style="border-top:2px solid #10b981;">
        <div class="glow-bg" style="background:#10b981;"></div>
        <div class="sc-icon" style="background:rgba(16,185,129,.15);color:#34d399;">
            <i class="fas fa-baby"></i>
        </div>
        <div class="sc-val">{{ $balitaList->count() }}</div>
        <div class="sc-lbl">Anak Terdaftar</div>
        <div class="sc-sub">
            @foreach($balitaList->take(2) as $b)
                <span style="color:#cbd5e1;">{{ $b->nama }}{{ !$loop->last ? ', ' : '' }}</span>
            @endforeach
            @if($balitaList->count() > 2)
                <span style="color:#94a3b8;">+{{ $balitaList->count()-2 }} lainnya</span>
            @endif
        </div>
    </div>

    <div class="stat-card-v2 b-3" style="border-top:2px solid #38bdf8;">
        <div class="glow-bg" style="background:#38bdf8;"></div>
        <div class="sc-icon" style="background:rgba(56,189,248,.15);color:#7dd3fc;">
            <i class="fas fa-weight"></i>
        </div>
        <div class="sc-val">{{ $totalPengukuran }}</div>
        <div class="sc-lbl">Total Pengukuran</div>
        <div class="sc-sub" style="color:#94a3b8;">Semua anak, semua waktu</div>
    </div>

    <div class="stat-card-v2 b-3" style="border-top:2px solid #f59e0b;">
        <div class="glow-bg" style="background:#f59e0b;"></div>
        <div class="sc-icon" style="background:rgba(245,158,11,.15);color:#fcd34d;">
            <i class="fas fa-calendar-check"></i>
        </div>
        <div class="sc-val">{{ $jadwalBerikutnya->count() }}</div>
        <div class="sc-lbl">Jadwal Mendatang</div>
        <div class="sc-sub" style="color:#94a3b8;">
            @if($jadwalBerikutnya->count())
                Terdekat: {{ $jadwalBerikutnya->first()->tanggal->format('d M') }}
            @else
                Tidak ada jadwal
            @endif
        </div>
    </div>

    <div class="stat-card-v2 b-3"
         style="border-top:2px solid {{ $adaPerhatian ? '#f43f5e' : '#10b981' }};">
        <div class="glow-bg" style="background:{{ $adaPerhatian ? '#f43f5e' : '#10b981' }};"></div>
        <div class="sc-icon"
             style="background:{{ $adaPerhatian ? 'rgba(244,63,94,.15)' : 'rgba(16,185,129,.15)' }};
                    color:{{ $adaPerhatian ? '#fb7185' : '#34d399' }};">
            <i class="fas fa-{{ $adaPerhatian ? 'exclamation-triangle' : 'shield-alt' }}"></i>
        </div>
        <div class="sc-val" style="color:{{ $adaPerhatian ? '#fb7185' : '#34d399' }};">
            {{ $adaPerhatian ? '!' : '✓' }}
        </div>
        <div class="sc-lbl">Status Gizi</div>
        <div class="sc-sub" style="color:{{ $adaPerhatian ? '#fca5a5' : '#6ee7b7' }};">
            {{ $adaPerhatian ? 'Ada anak perlu perhatian' : 'Semua dalam kondisi baik' }}
        </div>
    </div>

    {{-- ══════════ KARTU PER ANAK ══════════ --}}
    @foreach($balitaList as $balita)
    @php
        $ukur    = $balita->pengukuranTerakhir;
        $history = $balita->pengukuran()->take(6)->get()->reverse()->values();
        $isBoy   = $balita->jenis_kelamin === 'L';
        $accentColor  = $isBoy ? '#38bdf8'  : '#e879f9';
        $accentBg     = $isBoy ? 'rgba(56,189,248,.12)' : 'rgba(232,121,249,.12)';
        $accentBorder = $isBoy ? 'rgba(56,189,248,.3)'  : 'rgba(232,121,249,.3)';

        $isAlert = false;
        if ($ukur) {
            foreach (['buruk','kurang','pendek','sangat pendek','kurus'] as $kata) {
                if (str_contains(strtolower($ukur->status_bbu ?? ''), $kata) ||
                    str_contains(strtolower($ukur->status_tbu ?? ''), $kata) ||
                    str_contains(strtolower($ukur->status_bbtb ?? ''), $kata)) {
                    $isAlert = true; break;
                }
            }
        }
    @endphp

    <div class="anak-card {{ $balitaList->count() === 1 ? 'b-8' : 'b-4' }}"
         style="border-top:2px solid {{ $isAlert ? '#f43f5e' : $accentColor }};">

        {{-- Head --}}
        <div class="anak-card-head">
            <div class="anak-avatar"
                 style="background:{{ $accentBg }};border:1px solid {{ $accentBorder }};">
                {{ $isBoy ? '👦' : '👧' }}
            </div>
            <div style="flex:1;min-width:0;">
                <div class="anak-name">{{ $balita->nama }}</div>
                <div class="anak-meta">
                    {{ $balita->jenis_kelamin_text }} ·
                    <span style="color:#cbd5e1;">{{ $balita->umur_text }}</span> ·
                    {{ $balita->posyandu->nama ?? '-' }}
                </div>
            </div>
            @if($isAlert)
            <span style="font-size:10px;font-weight:800;color:#f87171;
                         background:rgba(244,63,94,.15);border:1px solid rgba(244,63,94,.3);
                         border-radius:20px;padding:3px 10px;flex-shrink:0;white-space:nowrap;">
                ⚠ Perhatian
            </span>
            @endif
            <a href="{{ route('user.balita.show', $balita) }}"
               style="display:inline-flex;align-items:center;gap:6px;
                      padding:7px 14px;
                      background:linear-gradient(135deg,#10b981,#059669);
                      color:#fff;border-radius:10px;font-size:12px;font-weight:700;
                      text-decoration:none;white-space:nowrap;flex-shrink:0;
                      box-shadow:0 3px 12px rgba(16,185,129,.3);transition:opacity .18s;"
               onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                <i class="fas fa-chart-line" style="font-size:11px;"></i> Riwayat
            </a>
        </div>

        <div class="anak-body">
            @if($ukur)
            {{-- Metric boxes --}}
            <div class="metric-row">
                <div class="metric-box">
                    <div class="metric-val">{{ $ukur->berat_badan }}</div>
                    <div class="metric-unit">kg · Berat</div>
                </div>
                <div class="metric-box">
                    <div class="metric-val">{{ $ukur->tinggi_badan }}</div>
                    <div class="metric-unit">cm · Tinggi</div>
                </div>
                <div class="metric-box">
                    <div class="metric-val">{{ $ukur->umur_bulan }}</div>
                    <div class="metric-unit">bln · Umur</div>
                </div>
                @if($ukur->lingkar_kepala)
                <div class="metric-box">
                    <div class="metric-val">{{ $ukur->lingkar_kepala }}</div>
                    <div class="metric-unit">cm · LK</div>
                </div>
                @endif
            </div>

            {{-- Status badges --}}
            <div class="status-pills">
                @if($ukur->status_bbu)
                @php
                    [$sc, $bc, $tc] = match(true) {
                        str_contains(strtolower($ukur->status_bbu),'buruk')  => ['rgba(244,63,94,.15)', 'rgba(244,63,94,.3)',  '#fca5a5'],
                        str_contains(strtolower($ukur->status_bbu),'kurang') => ['rgba(245,158,11,.15)','rgba(245,158,11,.3)', '#fcd34d'],
                        str_contains(strtolower($ukur->status_bbu),'lebih')  => ['rgba(56,189,248,.15)', 'rgba(56,189,248,.3)', '#7dd3fc'],
                        default => ['rgba(16,185,129,.15)','rgba(16,185,129,.3)','#6ee7b7'],
                    };
                @endphp
                <span class="sp-item" style="background:{{ $sc }};border:1px solid {{ $bc }};color:{{ $tc }};">
                    <span class="sp-dot" style="background:{{ $tc }};"></span>
                    BB/U: {{ $ukur->status_bbu }}
                </span>
                @endif

                @if($ukur->status_tbu)
                @php
                    [$sc2, $bc2, $tc2] = match(true) {
                        str_contains(strtolower($ukur->status_tbu),'sangat') => ['rgba(244,63,94,.15)', 'rgba(244,63,94,.3)',  '#fca5a5'],
                        str_contains(strtolower($ukur->status_tbu),'pendek') => ['rgba(245,158,11,.15)','rgba(245,158,11,.3)', '#fcd34d'],
                        default => ['rgba(16,185,129,.15)','rgba(16,185,129,.3)','#6ee7b7'],
                    };
                @endphp
                <span class="sp-item" style="background:{{ $sc2 }};border:1px solid {{ $bc2 }};color:{{ $tc2 }};">
                    <span class="sp-dot" style="background:{{ $tc2 }};"></span>
                    TB/U: {{ $ukur->status_tbu }}
                </span>
                @endif

                @if($ukur->status_bbtb)
                @php
                    [$sc3, $bc3, $tc3] = match(true) {
                        str_contains(strtolower($ukur->status_bbtb),'kurus') => ['rgba(244,63,94,.15)', 'rgba(244,63,94,.3)',  '#fca5a5'],
                        str_contains(strtolower($ukur->status_bbtb),'gemuk') => ['rgba(245,158,11,.15)','rgba(245,158,11,.3)', '#fcd34d'],
                        default => ['rgba(16,185,129,.15)','rgba(16,185,129,.3)','#6ee7b7'],
                    };
                @endphp
                <span class="sp-item" style="background:{{ $sc3 }};border:1px solid {{ $bc3 }};color:{{ $tc3 }};">
                    <span class="sp-dot" style="background:{{ $tc3 }};"></span>
                    BB/TB: {{ $ukur->status_bbtb }}
                </span>
                @endif

                <span style="font-size:11px;color:#94a3b8;margin-left:auto;align-self:center;">
                    Diukur {{ $ukur->tanggal_ukur->diffForHumans() }}
                </span>
            </div>

            {{-- Catatan kader --}}
            @if($ukur->catatan)
            <div style="background:rgba(56,189,248,.08);border:1px solid rgba(56,189,248,.2);
                        border-left:3px solid #38bdf8;border-radius:0 10px 10px 0;
                        padding:9px 12px;font-size:12px;color:#bae6fd;margin-bottom:12px;">
                <i class="fas fa-comment-medical me-1" style="color:#38bdf8;"></i>
                <strong style="color:#7dd3fc;">Catatan kader:</strong> {{ $ukur->catatan }}
            </div>
            @endif

            {{-- Mini chart BB --}}
            @if($history->count() >= 2)
            <div style="border-top:1px solid var(--border);padding-top:12px;">
                <div style="font-size:10.5px;font-weight:700;color:#64748b;
                            text-transform:uppercase;letter-spacing:.7px;margin-bottom:8px;">
                    Tren Berat Badan
                </div>
                <div class="mini-chart-wrap">
                    <canvas id="miniChart{{ $balita->id }}"></canvas>
                </div>
            </div>
            @endif

            @else
            {{-- No data --}}
            <div style="text-align:center;padding:28px 16px;
                        background:var(--bg-base);border:1px dashed var(--border);
                        border-radius:14px;">
                <div style="font-size:30px;margin-bottom:8px;">📏</div>
                <div style="font-size:13px;font-weight:700;color:#e2e8f0;">Belum Ada Pengukuran</div>
                <div style="font-size:12px;color:#94a3b8;margin-top:4px;">
                    Data akan muncul setelah kader melakukan pengukuran
                </div>
            </div>
            @endif
        </div>
    </div>

    @if($history->count() >= 2)
    @push('chart-scripts')
    <script>
    (function(){
        const labels = @json($history->map(fn($p) => \Carbon\Carbon::parse($p->tanggal_ukur)->format('M Y')));
        const data   = @json($history->pluck('berat_badan'));
        new Chart(document.getElementById('miniChart{{ $balita->id }}'), {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    data,
                    borderColor: '{{ $accentColor }}',
                    backgroundColor: ctx => {
                        const g = ctx.chart.ctx.createLinearGradient(0,0,0,80);
                        g.addColorStop(0,'{{ $accentBg }}');
                        g.addColorStop(1,'transparent');
                        return g;
                    },
                    borderWidth: 2, fill: true, tension: 0.4,
                    pointBackgroundColor: '{{ $accentColor }}',
                    pointRadius: 3, pointHoverRadius: 5,
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend:{display:false}, tooltip:{
                    backgroundColor: '#1e2035',
                    titleColor: '#f1f5f9',
                    bodyColor: '#94a3b8',
                    borderColor: '#2d2f4a',
                    borderWidth: 1,
                    callbacks: { label: ctx => ` ${ctx.raw} kg` }
                }},
                scales: {
                    x: { ticks:{color:'#475569',font:{size:9}}, grid:{color:'rgba(255,255,255,0.03)'} },
                    y: { ticks:{color:'#475569',font:{size:9}}, grid:{color:'rgba(255,255,255,0.03)'}, beginAtZero:false }
                }
            }
        });
    })();
    </script>
    @endpush
    @endif

    @endforeach

    {{-- ══════════ JADWAL MENDATANG ══════════ --}}
    @if($jadwalBerikutnya->isNotEmpty())
    <div class="jadwal-card b-4">
        <div class="sec-head">
            <div class="sec-title">
                <span class="sec-dot" style="background:#38bdf8;"></span>
                Jadwal Posyandu Terdekat
            </div>
            <a href="{{ route('user.jadwal') }}"
               style="font-size:11.5px;color:#38bdf8;text-decoration:none;font-weight:700;
                      padding:4px 10px;border:1px solid rgba(56,189,248,.25);border-radius:8px;
                      transition:all .18s;"
               onmouseover="this.style.background='rgba(56,189,248,.1)'"
               onmouseout="this.style.background=''">
                Semua →
            </a>
        </div>
        @foreach($jadwalBerikutnya as $j)
        <div class="jadwal-item-row">
            <div class="j-date-box" style="background:rgba(56,189,248,.1);border:1px solid rgba(56,189,248,.25);">
                <div class="j-date-num" style="color:#7dd3fc;">{{ $j->tanggal->format('d') }}</div>
                <div class="j-date-mon" style="color:#38bdf8;">{{ $j->tanggal->format('M') }}</div>
            </div>
            <div style="flex:1;min-width:0;">
                <div class="j-name">{{ $j->posyandu->nama }}</div>
                <div class="j-time">
                    <i class="fas fa-clock me-1" style="font-size:10px;"></i>
                    {{ $j->jam_mulai }} – {{ $j->jam_selesai }}
                    @if($j->tema) · {{ $j->tema }} @endif
                </div>
            </div>
            @if($j->tanggal->isToday())
            <span style="font-size:9.5px;font-weight:800;color:#34d399;
                         background:rgba(16,185,129,.15);border:1px solid rgba(16,185,129,.3);
                         border-radius:20px;padding:3px 9px;flex-shrink:0;
                         animation:pulse 2s infinite;">
                Hari Ini
            </span>
            @elseif($j->tanggal->isTomorrow())
            <span style="font-size:9.5px;font-weight:800;color:#fcd34d;
                         background:rgba(245,158,11,.12);border:1px solid rgba(245,158,11,.25);
                         border-radius:20px;padding:3px 9px;flex-shrink:0;">
                Besok
            </span>
            @endif
        </div>
        @endforeach
    </div>
    @endif

    @endif {{-- end !isEmpty --}}

</div>{{-- end bento --}}

<style>
@keyframes pulse {
    0%,100% { box-shadow:0 0 0 0 rgba(16,185,129,.4); }
    50%      { box-shadow:0 0 0 6px rgba(16,185,129,0); }
}
</style>

@endsection

@section('extra-js')
@stack('chart-scripts')
@endsection