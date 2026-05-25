<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Orang Tua | Posyandu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Nunito', sans-serif; background: #f4f6fb; }
        .top-navbar {
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
            padding: 12px 24px;
        }
        .hero-card {
            background: linear-gradient(135deg, #0d6efd 0%, #0a4ebf 100%);
            border-radius: 16px;
            color: #fff;
            padding: 28px 28px 20px;
            margin-bottom: 24px;
        }
        .balita-card {
            border-radius: 14px;
            border: none;
            box-shadow: 0 2px 12px rgba(0,0,0,.07);
            transition: transform .2s, box-shadow .2s;
            overflow: hidden;
        }
        .balita-card:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,.12); }
        .status-pill {
            font-size: .72rem;
            padding: 3px 10px;
            border-radius: 20px;
            font-weight: 700;
        }
        .jadwal-item {
            border-left: 4px solid #0d6efd;
            background: #fff;
            border-radius: 0 10px 10px 0;
            padding: 12px 16px;
            margin-bottom: 10px;
            box-shadow: 0 1px 6px rgba(0,0,0,.05);
        }
        .avatar-circle {
            width: 52px; height: 52px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; font-weight: 800;
            flex-shrink: 0;
        }
        .gender-L { background: #dbeafe; color: #1d4ed8; }
        .gender-P { background: #fce7f3; color: #be185d; }
        .section-title { font-weight: 800; font-size: 1rem; color: #1a1f2e; margin-bottom: 14px; }
        .logout-link { color: rgba(255,255,255,.8); font-size: .85rem; }
        .logout-link:hover { color: #fff; text-decoration: none; }
    </style>
</head>
<body>

{{-- Navbar --}}
<nav class="top-navbar d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center">
        <i class="fas fa-heartbeat text-white mr-2" style="font-size:1.2rem;"></i>
        <span class="text-white font-weight-bold">Posyandu Digital</span>
    </div>
    <div class="d-flex align-items-center">
        <span class="text-white mr-3 d-none d-sm-inline small">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-light">
                <i class="fas fa-sign-out-alt mr-1"></i> Keluar
            </button>
        </form>
    </div>
</nav>

<div class="container py-4" style="max-width:800px;">

    {{-- Hero --}}
    <div class="hero-card">
        <div class="d-flex align-items-center">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=ffffff&color=0d6efd&size=64"
                 class="rounded-circle mr-3" style="width:54px;height:54px;" alt="">
            <div>
                <div style="font-size:.8rem;opacity:.8;">Selamat datang,</div>
                <div style="font-size:1.2rem;font-weight:800;">{{ auth()->user()->name }}</div>
                <div style="font-size:.78rem;opacity:.75;">Portal Orang Tua — Posyandu Digital</div>
            </div>
        </div>
        <hr style="border-color:rgba(255,255,255,.2);" class="my-3">
        <div class="row text-center">
            <div class="col-4">
                <div style="font-size:1.5rem;font-weight:800;">{{ $balita->count() }}</div>
                <div style="font-size:.75rem;opacity:.8;">Balita Terdaftar</div>
            </div>
            <div class="col-4">
                <div style="font-size:1.5rem;font-weight:800;">
                    {{ $balita->sum(fn($b) => $b->pengukuranTerakhir ? 1 : 0) }}
                </div>
                <div style="font-size:.75rem;opacity:.8;">Sudah Diukur</div>
            </div>
            <div class="col-4">
                <div style="font-size:1.5rem;font-weight:800;">{{ $jadwal->count() }}</div>
                <div style="font-size:.75rem;opacity:.8;">Jadwal Mendatang</div>
            </div>
        </div>
    </div>

    {{-- Data Balita --}}
    <div class="section-title"><i class="fas fa-baby mr-2 text-primary"></i>Data Balita Saya</div>

    @forelse($balita as $b)
    @php
        $umur = \Carbon\Carbon::parse($b->tanggal_lahir)->diff(now());
        $p    = $b->pengukuranTerakhir;
        $colorStatus = match($p->status_bbu ?? '') {
            'Gizi Buruk'  => '#dc3545',
            'Gizi Kurang' => '#fd7e14',
            'Normal'      => '#198754',
            'Gizi Lebih'  => '#0dcaf0',
            default       => '#6c757d',
        };
    @endphp
    <div class="balita-card card mb-3">
        <div class="card-body">
            <div class="d-flex align-items-start">
                <div class="avatar-circle gender-{{ $b->jenis_kelamin }} mr-3">
                    {{ $b->jenis_kelamin === 'L' ? '♂' : '♀' }}
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="font-weight-bold" style="font-size:1rem;">{{ $b->nama }}</div>
                            <div class="text-muted small">
                                {{ $umur->y > 0 ? $umur->y . ' thn ' : '' }}{{ $umur->m }} bulan
                                &nbsp;·&nbsp; {{ $b->posyandu->nama ?? '-' }}
                            </div>
                        </div>
                        @if($p)
                        <span class="status-pill" style="background:{{ $colorStatus }}20;color:{{ $colorStatus }};">
                            {{ $p->status_bbu ?? '-' }}
                        </span>
                        @endif
                    </div>

                    @if($p)
                    <div class="row mt-2 text-center">
                        <div class="col-4">
                            <div class="font-weight-bold text-primary">{{ $p->berat_badan }} kg</div>
                            <div class="text-muted" style="font-size:.7rem;">Berat Badan</div>
                        </div>
                        <div class="col-4">
                            <div class="font-weight-bold text-info">{{ $p->tinggi_badan }} cm</div>
                            <div class="text-muted" style="font-size:.7rem;">Tinggi Badan</div>
                        </div>
                        <div class="col-4">
                            <div class="font-weight-bold text-muted">{{ $p->tanggal_ukur->format('d/m/Y') }}</div>
                            <div class="text-muted" style="font-size:.7rem;">Terakhir Ukur</div>
                        </div>
                    </div>
                    @else
                    <div class="mt-2">
                        <span class="badge badge-warning" style="font-size:.72rem;">Belum ada data pengukuran</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="card-footer bg-white py-2 d-flex justify-content-end" style="border-top:1px solid #f0f0f0;">
            <a href="{{ route('user.balita.show', $b) }}" class="btn btn-primary btn-sm">
                <i class="fas fa-chart-line mr-1"></i> Lihat Grafik & Detail
            </a>
        </div>
    </div>
    @empty
    <div class="card text-center py-5">
        <div class="text-muted">
            <i class="fas fa-baby fa-3x mb-3 opacity-25"></i><br>
            Belum ada data balita yang terdaftar atas akun Anda.<br>
            <small>Hubungi kader Posyandu untuk mendaftarkan balita Anda.</small>
        </div>
    </div>
    @endforelse

    {{-- Jadwal Posyandu --}}
    @if($jadwal->count())
    <div class="section-title mt-4"><i class="fas fa-calendar-alt mr-2 text-primary"></i>Jadwal Posyandu Mendatang</div>
    @foreach($jadwal as $j)
    <div class="jadwal-item">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <div class="font-weight-bold small">{{ $j->posyandu->nama }}</div>
                <div class="text-muted" style="font-size:.78rem;">
                    <i class="fas fa-calendar mr-1"></i>
                    {{ \Carbon\Carbon::parse($j->tanggal)->translatedFormat('l, d F Y') }}
                    &nbsp;·&nbsp;
                    <i class="fas fa-clock mr-1"></i>
                    {{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }} WIB
                </div>
                @if($j->tema)
                <div class="text-muted" style="font-size:.75rem;"><i class="fas fa-tag mr-1"></i>{{ $j->tema }}</div>
                @endif
            </div>
            <span class="badge badge-info" style="font-size:.72rem;">
                {{ \Carbon\Carbon::parse($j->tanggal)->diffInDays(now()) === 0 ? 'Hari ini' : \Carbon\Carbon::parse($j->tanggal)->diffInDays(now()) . ' hari lagi' }}
            </span>
        </div>
    </div>
    @endforeach
    @endif

    <div class="text-center mt-4 text-muted small">
        Sistem Informasi Posyandu &copy; {{ date('Y') }}
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>