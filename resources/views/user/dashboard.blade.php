@extends('layouts.admin')

@section('title', 'Dashboard Orang Tua')
@section('page-title', 'Dashboard Orang Tua')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')

{{-- ── Sapaan ── --}}
<div class="mb-4 p-4 rounded-3" style="background:linear-gradient(135deg,rgba(99,102,241,.2),rgba(168,85,247,.15));border:1px solid rgba(99,102,241,.25);">
    <div class="d-flex align-items-center gap-3">
        <div style="width:52px;height:52px;border-radius:16px;background:linear-gradient(135deg,var(--brand),#a855f7);
                    display:flex;align-items:center;justify-content:center;font-size:1.4rem;color:#fff;font-weight:800;">
            {{ auth()->user()->initials }}
        </div>
        <div>
            <div style="color:var(--text-h);font-weight:800;font-size:1.1rem;">Halo, {{ auth()->user()->name }}! 👋</div>
            <div style="color:var(--text-muted);font-size:.85rem;">
                Pantau tumbuh kembang si kecil dari sini.
            </div>
        </div>
    </div>
</div>

{{-- ── Stat Cards ── --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card text-center py-3">
            <i class="fas fa-baby mb-1" style="font-size:1.4rem;color:var(--brand2)"></i>
            <div style="font-size:.72rem;color:var(--text-muted);text-transform:uppercase;">Total Balita</div>
            <div style="font-size:2rem;font-weight:900;color:var(--text-h);">{{ $balita->count() }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center py-3">
            <i class="fas fa-exclamation-triangle mb-1" style="font-size:1.4rem;color:var(--red)"></i>
            <div style="font-size:.72rem;color:var(--text-muted);text-transform:uppercase;">Perlu Perhatian</div>
            <div style="font-size:2rem;font-weight:900;color:var(--text-h);">{{ $balitaBerisiko->count() }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center py-3">
            <i class="fas fa-calendar-alt mb-1" style="font-size:1.4rem;color:var(--green)"></i>
            <div style="font-size:.72rem;color:var(--text-muted);text-transform:uppercase;">Jadwal Mendatang</div>
            <div style="font-size:2rem;font-weight:900;color:var(--text-h);">{{ $jadwalBerikutnya->count() }}</div>
        </div>
    </div>
</div>

{{-- ── Kartu Balita ── --}}
@if($balita->isNotEmpty())
<h6 class="mb-3" style="color:var(--text-muted);font-size:.78rem;letter-spacing:1px;text-transform:uppercase;">
    <i class="fas fa-baby me-2"></i>Data Balita Saya
</h6>
<div class="row g-3 mb-4">
    @foreach($balita as $b)
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div style="width:48px;height:48px;border-radius:14px;flex-shrink:0;
                                background:linear-gradient(135deg,{{ $b->jenis_kelamin==='L' ? '#38bdf8,#6366f1' : '#e879f9,#a855f7' }});
                                display:flex;align-items:center;justify-content:center;font-size:1.4rem;">
                        {{ $b->jenis_kelamin === 'L' ? '👦' : '👧' }}
                    </div>
                    <div>
                        <div style="color:var(--text-h);font-weight:800;">{{ $b->nama }}</div>
                        <div style="font-size:.78rem;color:var(--text-muted);">
                            {{ $b->umur_text }} · {{ $b->jenis_kelamin_text }}
                        </div>
                        <div style="font-size:.75rem;color:var(--text-muted);">
                            <i class="fas fa-clinic-medical me-1"></i>{{ $b->posyandu->nama ?? '-' }}
                        </div>
                    </div>
                </div>

                @if($b->pengukuranTerakhir)
                @php $last = $b->pengukuranTerakhir; @endphp
                <div class="row g-2 text-center mb-3">
                    <div class="col-4">
                        <div style="background:var(--bg-card2);border-radius:10px;padding:8px;border:1px solid var(--border);">
                            <div style="font-size:.65rem;color:var(--text-muted);">BB</div>
                            <div style="font-weight:800;color:var(--text-h);font-size:.95rem;">{{ $last->berat_badan }}<small style="font-weight:400;font-size:.65rem"> kg</small></div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div style="background:var(--bg-card2);border-radius:10px;padding:8px;border:1px solid var(--border);">
                            <div style="font-size:.65rem;color:var(--text-muted);">TB</div>
                            <div style="font-weight:800;color:var(--text-h);font-size:.95rem;">{{ $last->tinggi_badan }}<small style="font-weight:400;font-size:.65rem"> cm</small></div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div style="background:var(--bg-card2);border-radius:10px;padding:8px;border:1px solid var(--border);">
                            <div style="font-size:.65rem;color:var(--text-muted);">Status</div>
                            <span class="badge bg-{{ $last->status_gizi_color }}" style="font-size:.62rem;">
                                {{ $last->status_bbu ?? '-' }}
                            </span>
                        </div>
                    </div>
                </div>
                <div style="font-size:.72rem;color:var(--text-muted);text-align:right;">
                    Diukur: {{ $last->tanggal_ukur->format('d M Y') }}
                </div>
                @else
                <div class="text-center py-2" style="font-size:.82rem;color:var(--text-muted);">
                    <i class="fas fa-weight mb-1 d-block"></i>Belum ada data pengukuran
                </div>
                @endif
            </div>
            <div class="card-footer">
                <a href="{{ route('user.balita.show', $b) }}" class="btn btn-sm w-100"
                   style="background:var(--brand-glow);color:var(--brand2);border:1px solid rgba(99,102,241,.3);">
                    <i class="fas fa-chart-line me-1"></i>Lihat Riwayat Lengkap
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="card text-center p-5 mb-4">
    <i class="fas fa-baby fa-3x mb-3" style="color:var(--text-muted)"></i>
    <h6 style="color:var(--text-h)">Belum ada data balita</h6>
    <p style="color:var(--text-muted);font-size:.85rem;">Hubungi kader posyandu untuk mendaftarkan balita Anda.</p>
</div>
@endif

{{-- ── Jadwal Posyandu ── --}}
<h6 class="mb-3" style="color:var(--text-muted);font-size:.78rem;letter-spacing:1px;text-transform:uppercase;">
    <i class="fas fa-calendar-alt me-2"></i>Jadwal Posyandu Berikutnya
</h6>
<div class="card mb-4">
    <div class="card-body p-0">
        @forelse($jadwalBerikutnya as $j)
        <div class="d-flex align-items-center gap-3 p-3" style="border-bottom:1px solid var(--border);">
            <div style="width:52px;height:52px;border-radius:14px;flex-shrink:0;
                        background:linear-gradient(135deg,var(--brand),#a855f7);
                        display:flex;flex-direction:column;align-items:center;justify-content:center;color:#fff;">
                <div style="font-size:1.2rem;font-weight:900;line-height:1;">{{ $j->tanggal->format('d') }}</div>
                <div style="font-size:.6rem;text-transform:uppercase;">{{ $j->tanggal->format('M') }}</div>
            </div>
            <div class="flex-grow-1">
                <div style="color:var(--text-h);font-weight:700;">{{ $j->posyandu->nama }}</div>
                <div style="font-size:.78rem;color:var(--text-muted);">
                    <i class="fas fa-clock me-1"></i>{{ $j->jam_mulai }} – {{ $j->jam_selesai }}
                    @if($j->tema) &nbsp;·&nbsp; <i class="fas fa-tag me-1"></i>{{ $j->tema }} @endif
                </div>
            </div>
            <div style="font-size:.72rem;color:var(--text-muted);">
                {{ $j->tanggal->diffForHumans() }}
            </div>
        </div>
        @empty
        <div class="text-center p-4" style="color:var(--text-muted);">
            <i class="fas fa-calendar-times fa-2x mb-2 d-block"></i>
            Tidak ada jadwal mendatang
        </div>
        @endforelse
    </div>
</div>

{{-- ── Riwayat Pengukuran Terbaru ── --}}
@if($pengukuranTerbaru->isNotEmpty())
<h6 class="mb-3" style="color:var(--text-muted);font-size:.78rem;letter-spacing:1px;text-transform:uppercase;">
    <i class="fas fa-history me-2"></i>Pengukuran Terbaru
</h6>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead>
                    <tr>
                        <th>Balita</th>
                        <th>Tanggal</th>
                        <th>BB</th>
                        <th>TB</th>
                        <th>Status Gizi</th>
                        <th>Status Tinggi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengukuranTerbaru as $p)
                    <tr>
                        <td style="color:var(--text-h);font-weight:600;">{{ $p->balita->nama ?? '-' }}</td>
                        <td style="font-size:.8rem;color:var(--text-muted);">{{ $p->tanggal_ukur->format('d M Y') }}</td>
                        <td>{{ $p->berat_badan }} kg</td>
                        <td>{{ $p->tinggi_badan }} cm</td>
                        <td><span class="badge bg-{{ $p->status_gizi_color }}">{{ $p->status_bbu ?? '-' }}</span></td>
                        <td><span class="badge bg-{{ $p->status_tbu_color }}">{{ $p->status_tbu ?? '-' }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

@endsection