@extends('layouts.ortu')

@section('title', 'Jadwal Posyandu')
@section('page-title', 'Jadwal Posyandu')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}" style="color:var(--brand2);text-decoration:none;">Dashboard</a></li>
    <li class="breadcrumb-item active">Jadwal Posyandu</li>
@endsection

@section('content')

{{-- ── Filter ── --}}
<div class="card mb-4">
    <div class="card-body" style="padding:16px 20px;">
        <form method="GET" action="{{ route('user.jadwal') }}" class="d-flex flex-wrap gap-2 align-items-end">
            <div>
                <label style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.6px;display:block;margin-bottom:5px;">Bulan</label>
                <select name="bulan" style="background:var(--bg-card2);border:1px solid var(--border);color:var(--text-h);border-radius:8px;padding:8px 12px;font-size:13px;min-width:130px;" onchange="this.form.submit()">
                    @foreach(range(1,12) as $m)
                    <option value="{{ $m }}" {{ $m == $bulan ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.6px;display:block;margin-bottom:5px;">Tahun</label>
                <select name="tahun" style="background:var(--bg-card2);border:1px solid var(--border);color:var(--text-h);border-radius:8px;padding:8px 12px;font-size:13px;" onchange="this.form.submit()">
                    @foreach(range(now()->year - 1, now()->year + 1) as $y)
                    <option value="{{ $y }}" {{ $y == $tahun ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            @if($posyanduOrtu)
            <div>
                <label style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.6px;display:block;margin-bottom:5px;">Posyandu</label>
                <select name="posyandu_id" style="background:var(--bg-card2);border:1px solid var(--border);color:var(--text-h);border-radius:8px;padding:8px 12px;font-size:13px;min-width:180px;" onchange="this.form.submit()">
                    <option value="">Semua Posyandu</option>
                    @foreach($posyanduOrtu as $p)
                    <option value="{{ $p->id }}" {{ request('posyandu_id') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                    @endforeach
                </select>
            </div>
            @endif
        </form>
    </div>
</div>

{{-- ── Jadwal Mendatang ── --}}
@if($jadwalMendatang->isNotEmpty())
<div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.8px;color:var(--text-muted);margin-bottom:12px;">
    <i class="fas fa-calendar-alt me-1" style="color:var(--brand2);"></i> Jadwal Mendatang — {{ $jadwalMendatang->count() }} acara
</div>

<div class="row g-3 mb-4">
    @foreach($jadwalMendatang as $j)
    @php
        $statusColor = match($j->status) {
            'ongoing'   => ['color' => 'var(--green)',  'bg' => 'var(--green-bg)',  'border' => 'var(--green-border)',  'label' => 'Berlangsung'],
            'scheduled' => ['color' => 'var(--blue)',   'bg' => 'var(--blue-bg)',   'border' => 'var(--blue-border)',   'label' => 'Terjadwal'],
            'done'      => ['color' => 'var(--text-muted)', 'bg' => 'rgba(255,255,255,0.04)', 'border' => 'var(--border)', 'label' => 'Selesai'],
            'cancelled' => ['color' => 'var(--red)',    'bg' => 'var(--red-bg)',    'border' => 'var(--red-border)',    'label' => 'Dibatalkan'],
            default     => ['color' => 'var(--text-muted)', 'bg' => 'var(--bg-card2)', 'border' => 'var(--border)', 'label' => $j->status],
        };
        $isHariIni = $j->tanggal->isToday();
    @endphp
    <div class="col-md-6 col-xl-4">
        <div style="background:var(--bg-card);border:1px solid {{ $isHariIni ? 'var(--green-border)' : 'var(--border)' }};border-radius:var(--radius-lg);padding:18px;position:relative;overflow:hidden;transition:transform .2s,box-shadow .2s;"
             onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='var(--shadow-md)'"
             onmouseout="this.style.transform='';this.style.boxShadow=''">

            @if($isHariIni)
            <div style="position:absolute;top:10px;right:10px;">
                <span class="badge-green" style="font-size:10px;">Hari Ini!</span>
            </div>
            @endif

            {{-- Tanggal besar --}}
            <div class="d-flex align-items-center gap-3 mb-3">
                <div style="min-width:52px;height:52px;border-radius:12px;background:{{ $statusColor['bg'] }};border:1px solid {{ $statusColor['border'] }};display:flex;flex-direction:column;align-items:center;justify-content:center;">
                    <div style="font-size:20px;font-weight:800;color:{{ $statusColor['color'] }};line-height:1;">{{ $j->tanggal->format('d') }}</div>
                    <div style="font-size:9px;color:{{ $statusColor['color'] }};text-transform:uppercase;letter-spacing:.5px;">{{ $j->tanggal->format('M Y') }}</div>
                </div>
                <div>
                    <div style="font-size:14px;font-weight:800;color:var(--text-h);">{{ $j->posyandu->nama }}</div>
                    <div style="font-size:11px;color:var(--text-muted);margin-top:2px;">
                        {{ $j->tanggal->translatedFormat('l') }}
                    </div>
                </div>
            </div>

            {{-- Detail --}}
            <div style="font-size:12px;color:var(--text-muted);line-height:1.8;">
                <div><i class="fas fa-clock me-2" style="color:var(--brand2);width:14px;"></i>{{ $j->jam_mulai }} – {{ $j->jam_selesai }}</div>
                @if($j->tema)
                <div><i class="fas fa-tag me-2" style="color:var(--yellow);width:14px;"></i>{{ $j->tema }}</div>
                @endif
                @if($j->posyandu->alamat)
                <div><i class="fas fa-map-marker-alt me-2" style="color:var(--red);width:14px;"></i>{{ $j->posyandu->alamat }}</div>
                @endif
                @if($j->keterangan)
                <div class="mt-2" style="background:var(--bg-card2);border-left:3px solid var(--brand);border-radius:0 6px 6px 0;padding:7px 10px;font-size:11.5px;color:var(--text-p);">
                    {{ $j->keterangan }}
                </div>
                @endif
            </div>

            {{-- Status badge --}}
            <div class="mt-3 pt-2" style="border-top:1px solid var(--border);">
                <span style="font-size:11px;font-weight:700;color:{{ $statusColor['color'] }};background:{{ $statusColor['bg'] }};border:1px solid {{ $statusColor['border'] }};border-radius:20px;padding:3px 10px;">
                    {{ $statusColor['label'] }}
                </span>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

{{-- ── Jadwal Lampau ── --}}
@if($jadwalLampau->isNotEmpty())
<div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.8px;color:var(--text-muted);margin-bottom:12px;margin-top:8px;">
    <i class="fas fa-history me-1"></i> Jadwal Telah Lewat
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Posyandu</th>
                    <th>Waktu</th>
                    <th>Tema</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jadwalLampau as $j)
                <tr style="opacity:.7;">
                    <td style="font-size:12.5px;color:var(--text-muted);">{{ $j->tanggal->format('d M Y') }}</td>
                    <td style="font-size:12.5px;">{{ $j->posyandu->nama }}</td>
                    <td style="font-size:12.5px;color:var(--text-muted);">{{ $j->jam_mulai }} – {{ $j->jam_selesai }}</td>
                    <td style="font-size:12.5px;">{{ $j->tema ?? '-' }}</td>
                    <td>
                        @if($j->status === 'done')
                            <span class="badge-green" style="font-size:10px;">Selesai</span>
                        @elseif($j->status === 'cancelled')
                            <span class="badge-red" style="font-size:10px;">Dibatalkan</span>
                        @else
                            <span style="font-size:10px;color:var(--text-muted);">{{ $j->status }}</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

@if($jadwalMendatang->isEmpty() && $jadwalLampau->isEmpty())
<div class="card">
    <div class="card-body text-center" style="padding:60px 20px;">
        <div style="font-size:48px;margin-bottom:16px;">📅</div>
        <div style="font-size:16px;font-weight:700;color:var(--text-h);">Tidak Ada Jadwal</div>
        <div style="font-size:13px;color:var(--text-muted);margin-top:6px;">Belum ada jadwal posyandu untuk periode yang dipilih.</div>
    </div>
</div>
@endif

@endsection