<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Orang Tua') | Posyandu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
    :root {
        --sidebar-w:    240px;
        --sidebar-w-col: 68px;
        --topbar-h:     62px;

        --bg-base:    #0b0c14;
        --bg-surface: #12131f;
        --bg-card:    #181928;
        --bg-card2:   #1e2035;
        --bg-hover:   #232540;

        /* Ortu brand: teal/green agar beda dari admin (indigo) */
        --brand:      #10b981;
        --brand2:     #34d399;
        --brand-glow: rgba(16,185,129,0.25);

        --sidebar-bg:     #0d1117;
        --sidebar-border: rgba(16,185,129,0.14);

        --text-h:     #f0fdf4;
        --text-p:     #94a3b8;
        --text-muted: #4b5563;
        --border:     rgba(16,185,129,0.14);

        --green:  #10b981; --green-bg:  rgba(16,185,129,0.12); --green-border:  rgba(16,185,129,0.3);
        --red:    #f43f5e; --red-bg:    rgba(244,63,94,0.12);  --red-border:    rgba(244,63,94,0.25);
        --yellow: #f59e0b; --yellow-bg: rgba(245,158,11,0.12); --yellow-border: rgba(245,158,11,0.25);
        --blue:   #38bdf8; --blue-bg:   rgba(56,189,248,0.12); --blue-border:   rgba(56,189,248,0.25);
        --purple: #a855f7; --purple-bg: rgba(168,85,247,0.12); --purple-border: rgba(168,85,247,0.25);

        --radius-sm: 10px;
        --radius:    14px;
        --radius-lg: 20px;

        --shadow-sm:    0 1px 4px rgba(0,0,0,0.4);
        --shadow-md:    0 4px 20px rgba(0,0,0,0.5);
        --shadow-brand: 0 8px 24px rgba(16,185,129,0.3);
    }

    *, *::before, *::after { box-sizing: border-box; margin:0; padding:0; }
    html { background: var(--bg-base); }
    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: var(--bg-base);
        color: var(--text-p);
        min-height: 100vh;
    }

    /* ─── SIDEBAR ─── */
    .sidebar {
        position: fixed; top:0; left:0; bottom:0;
        width: var(--sidebar-w);
        background: var(--sidebar-bg);
        border-right: 1px solid var(--sidebar-border);
        z-index: 1000;
        display: flex; flex-direction: column;
        transition: width .28s cubic-bezier(.4,0,.2,1);
        overflow: hidden;
    }
    .sidebar.collapsed { width: var(--sidebar-w-col); }

    .sidebar-brand {
        display:flex; align-items:center; gap:11px;
        padding: 0 16px;
        height: var(--topbar-h);
        text-decoration:none;
        border-bottom: 1px solid var(--sidebar-border);
        flex-shrink:0;
    }
    .brand-icon {
        width:36px; height:36px; border-radius:11px; flex-shrink:0;
        background: linear-gradient(135deg,var(--brand),#059669);
        display:flex; align-items:center; justify-content:center;
        box-shadow: var(--shadow-brand);
    }
    .brand-icon i { color:#fff; font-size:16px; }
    .brand-text {
        font-size:14px; font-weight:800; color:var(--text-h);
        white-space:nowrap; letter-spacing:-.3px;
        transition: opacity .2s, transform .2s;
    }
    .sidebar.collapsed .brand-text { opacity:0; transform:translateX(-6px); pointer-events:none; }

    .sidebar-user {
        display:flex; align-items:center; gap:10px;
        padding:14px;
        border-bottom: 1px solid var(--sidebar-border);
        flex-shrink:0;
    }
    .user-ava {
        width:36px; height:36px; border-radius:10px; flex-shrink:0;
        background: linear-gradient(135deg,var(--brand),#059669);
        display:flex; align-items:center; justify-content:center;
        font-size:13px; font-weight:800; color:#fff; overflow:hidden;
    }
    .user-ava img { width:100%; height:100%; object-fit:cover; border-radius:9px; }
    .user-info { overflow:hidden; transition:opacity .2s; }
    .user-name { font-size:12.5px; font-weight:700; color:var(--text-h); white-space:nowrap; text-overflow:ellipsis; overflow:hidden; }
    .user-role { font-size:10.5px; color:var(--text-muted); }
    .sidebar.collapsed .user-info { opacity:0; pointer-events:none; }

    .sidebar-nav { flex:1; overflow-y:auto; overflow-x:hidden; padding:10px 0; scrollbar-width:none; }
    .sidebar-nav::-webkit-scrollbar { display:none; }

    .nav-group-label {
        font-size:9.5px; font-weight:800; letter-spacing:1.2px;
        text-transform:uppercase; color:var(--text-muted);
        padding:12px 18px 4px;
        white-space:nowrap; transition:opacity .2s;
    }
    .sidebar.collapsed .nav-group-label { opacity:0; }

    .nav-link-item {
        display:flex; align-items:center; gap:11px;
        padding:10px 12px; margin:2px 8px;
        border-radius: var(--radius-sm);
        text-decoration:none; color:var(--text-p);
        font-size:13px; font-weight:600;
        transition:all .2s; white-space:nowrap; position:relative;
    }
    .nav-link-item:hover { background:var(--bg-hover); color:var(--text-h); transform:translateX(3px); }
    .nav-link-item.active {
        background: linear-gradient(135deg,rgba(16,185,129,0.2),rgba(5,150,105,0.15));
        color: var(--brand2);
        border: 1px solid rgba(16,185,129,0.25);
    }
    .nav-link-item.active::before {
        content:''; position:absolute; left:-8px; top:50%; transform:translateY(-50%);
        width:3px; height:18px;
        background: linear-gradient(180deg,var(--brand),#059669);
        border-radius:0 3px 3px 0;
    }
    .nav-icon-wrap {
        width:32px; height:32px; border-radius:9px; flex-shrink:0;
        display:flex; align-items:center; justify-content:center; font-size:14px;
        background: rgba(255,255,255,0.04); transition:background .2s;
    }
    .nav-link-item.active .nav-icon-wrap { background:rgba(16,185,129,0.2); color:var(--brand2); }
    .nav-link-item:hover .nav-icon-wrap { background:rgba(255,255,255,0.07); }
    .nav-label { transition:opacity .2s; }
    .sidebar.collapsed .nav-label { opacity:0; pointer-events:none; }

    .collapse-btn {
        margin:8px; border:1px solid var(--sidebar-border);
        background:rgba(255,255,255,0.03); border-radius:var(--radius-sm);
        color:var(--text-muted); padding:9px; cursor:pointer;
        display:flex; align-items:center; justify-content:center;
        transition:all .2s; font-size:13px; flex-shrink:0;
    }
    .collapse-btn:hover { background:var(--bg-hover); color:var(--text-h); }

    /* ─── TOPBAR ─── */
    .topbar {
        position:fixed; top:0; right:0;
        left: var(--sidebar-w);
        height: var(--topbar-h);
        background: rgba(18,19,31,0.88);
        backdrop-filter: blur(14px);
        border-bottom: 1px solid var(--sidebar-border);
        display:flex; align-items:center;
        padding:0 20px; gap:12px;
        z-index:900;
        transition: left .28s cubic-bezier(.4,0,.2,1);
    }
    .topbar.collapsed { left: var(--sidebar-w-col); }

    .topbar-page-title {
        font-size:14px; font-weight:700; color:var(--text-h);
        flex:1; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
    }

    .topbar-actions { display:flex; align-items:center; gap:8px; margin-left:auto; }

    .t-btn {
        width:38px; height:38px; border-radius:var(--radius-sm);
        background:rgba(255,255,255,0.04); border:1px solid var(--border);
        color:var(--text-p); display:flex; align-items:center; justify-content:center;
        cursor:pointer; transition:all .2s; font-size:14px;
    }
    .t-btn:hover { background:var(--bg-hover); color:var(--text-h); }

    .user-chip {
        display:flex; align-items:center; gap:10px;
        padding:5px 12px 5px 5px;
        background:rgba(255,255,255,0.04); border:1px solid var(--border);
        border-radius:50px; cursor:pointer; text-decoration:none;
        transition:all .2s;
    }
    .user-chip:hover { background:var(--bg-hover); border-color:var(--brand); }
    .chip-ava {
        width:30px; height:30px; border-radius:50%; overflow:hidden;
        flex-shrink:0;
    }
    .chip-ava img { width:100%; height:100%; object-fit:cover; }
    .chip-name { font-size:12px; font-weight:700; color:var(--text-h); line-height:1.2; }
    .chip-role { font-size:10px; color:var(--text-muted); line-height:1.2; }

    /* ─── DROPDOWN ─── */
    .dropdown-menu {
        background:var(--bg-card2); border:1px solid var(--border);
        border-radius:var(--radius); box-shadow: 0 8px 32px rgba(0,0,0,0.6);
        padding:6px;
    }
    .dropdown-item {
        color:var(--text-p); border-radius:8px; padding:8px 12px;
        font-size:13px; font-weight:500; transition:all .15s;
    }
    .dropdown-item:hover { background:var(--bg-hover); color:var(--text-h); }
    .dropdown-item.text-danger:hover { background:var(--red-bg); color:var(--red); }
    .dropdown-divider { border-color:var(--border); margin:4px 0; }

    /* ─── MAIN WRAP ─── */
    .main-wrap {
        margin-left: var(--sidebar-w);
        padding-top: var(--topbar-h);
        min-height: 100vh;
        transition: margin-left .28s cubic-bezier(.4,0,.2,1);
    }
    .main-wrap.collapsed { margin-left: var(--sidebar-w-col); }

    .page-body { padding: 24px 28px; max-width:1400px; }

    .page-top {
        display:flex; align-items:flex-start; justify-content:space-between;
        flex-wrap:wrap; gap:12px; margin-bottom:24px;
    }
    .page-title { font-size:22px; font-weight:800; color:var(--text-h); letter-spacing:-.5px; }

    .breadcrumb { font-size:12px; background:none; padding:0; margin:0; }
    .breadcrumb-item { color:var(--text-muted); }
    .breadcrumb-item.active { color:var(--brand2); font-weight:600; }
    .breadcrumb-item + .breadcrumb-item::before { color:var(--text-muted); }

    /* ─── CARDS ─── */
    .card {
        background:var(--bg-card); border:1px solid var(--border);
        border-radius:var(--radius-lg); overflow:hidden;
    }
    .card-header {
        background:var(--bg-card2); border-bottom:1px solid var(--border);
        padding:14px 18px; font-size:13px; font-weight:700; color:var(--text-h);
    }
    .card-body { padding:18px; }
    .card-footer { background:var(--bg-card2); border-top:1px solid var(--border); padding:12px 18px; }

    /* ─── STAT CARDS ─── */
    .stat-card {
        background:var(--bg-card); border:1px solid var(--border);
        border-radius:var(--radius-lg); padding:20px; position:relative; overflow:hidden;
        transition:transform .2s, box-shadow .2s;
    }
    .stat-card:hover { transform:translateY(-2px); box-shadow:var(--shadow-md); }
    .stat-card .stat-icon {
        width:46px; height:46px; border-radius:12px;
        display:flex; align-items:center; justify-content:center;
        font-size:18px; margin-bottom:14px;
    }
    .stat-card .stat-value { font-size:26px; font-weight:800; color:var(--text-h); line-height:1; }
    .stat-card .stat-label { font-size:12px; color:var(--text-muted); margin-top:4px; font-weight:600; text-transform:uppercase; letter-spacing:.5px; }
    .stat-card .stat-sub { font-size:11.5px; color:var(--text-muted); margin-top:6px; }

    /* ─── ALERTS ─── */
    .alert {
        border-radius:var(--radius); padding:12px 16px;
        font-size:13px; font-weight:500; display:flex; align-items:center; gap:10px;
    }
    .alert-success { background:var(--green-bg); border:1px solid var(--green-border); color:var(--green); }
    .alert-danger  { background:var(--red-bg);   border:1px solid var(--red-border);   color:var(--red); }
    .alert-warning { background:var(--yellow-bg);border:1px solid var(--yellow-border);color:var(--yellow); }
    .alert-info    { background:var(--blue-bg);  border:1px solid var(--blue-border);  color:var(--blue); }
    .btn-close { filter:invert(1); opacity:.5; }
    .btn-close:hover { opacity:1; }

    /* ─── TABLES ─── */
    .table { color:var(--text-p); margin:0; }
    .table thead th {
        background:var(--bg-card2); color:var(--text-muted);
        font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.7px;
        border-bottom:1px solid var(--border); padding:11px 14px; white-space:nowrap;
    }
    .table tbody td { border-bottom:1px solid rgba(99,102,241,0.06); padding:11px 14px; font-size:13px; vertical-align:middle; }
    .table tbody tr:hover td { background:rgba(16,185,129,0.04); }
    .table-responsive { border-radius:var(--radius); overflow:hidden; }

    /* ─── BADGES ─── */
    .badge-green  { background:var(--green-bg);  color:var(--green);  border:1px solid var(--green-border);  border-radius:20px; padding:3px 10px; font-size:11px; font-weight:700; }
    .badge-red    { background:var(--red-bg);    color:var(--red);    border:1px solid var(--red-border);    border-radius:20px; padding:3px 10px; font-size:11px; font-weight:700; }
    .badge-yellow { background:var(--yellow-bg); color:var(--yellow); border:1px solid var(--yellow-border); border-radius:20px; padding:3px 10px; font-size:11px; font-weight:700; }
    .badge-blue   { background:var(--blue-bg);   color:var(--blue);   border:1px solid var(--blue-border);   border-radius:20px; padding:3px 10px; font-size:11px; font-weight:700; }
    .badge-purple { background:var(--purple-bg); color:var(--purple); border:1px solid var(--purple-border); border-radius:20px; padding:3px 10px; font-size:11px; font-weight:700; }

    /* ─── BUTTONS ─── */
    .btn-brand {
        background: linear-gradient(135deg,var(--brand),#059669);
        color:#fff; border:none; border-radius:var(--radius-sm);
        padding:9px 18px; font-size:13px; font-weight:700;
        cursor:pointer; transition:all .2s;
        box-shadow: 0 4px 14px rgba(16,185,129,0.3);
    }
    .btn-brand:hover { transform:translateY(-1px); box-shadow: 0 6px 20px rgba(16,185,129,0.4); }

    /* ─── FOOTER ─── */
    .main-footer {
        margin-left: var(--sidebar-w);
        padding:14px 28px;
        font-size:11.5px; color:var(--text-muted);
        border-top:1px solid var(--border);
        display:flex; justify-content:space-between;
        transition: margin-left .28s cubic-bezier(.4,0,.2,1);
    }
    .main-footer.collapsed { margin-left: var(--sidebar-w-col); }

    /* ─── MOBILE OVERLAY ─── */
    .sb-overlay {
        display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6);
        z-index:999; backdrop-filter:blur(2px);
    }
    .sb-overlay.show { display:block; }
    @media(max-width:768px){
        .sidebar { transform:translateX(-100%); width:var(--sidebar-w)!important; transition:transform .28s; }
        .sidebar.open { transform:translateX(0); }
        .topbar,.main-wrap,.main-footer { left:0!important; margin-left:0!important; }
    }
    </style>
    @yield('extra-css')
</head>
<body>

{{-- ─── SIDEBAR ─── --}}
<aside class="sidebar" id="sidebar">
    <a href="{{ route('user.dashboard') }}" class="sidebar-brand">
        <div class="brand-icon"><i class="fas fa-heartbeat"></i></div>
        <span class="brand-text">Posyandu Digital</span>
    </a>

    <div class="sidebar-user">
        <div class="user-ava">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=10b981&color=fff&size=80" alt="">
        </div>
        <div class="user-info">
            <div class="user-name">{{ auth()->user()->name }}</div>
            <div class="user-role">Orang Tua</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <a href="{{ route('user.dashboard') }}"
           class="nav-link-item {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
            <div class="nav-icon-wrap"><i class="fas fa-home"></i></div>
            <span class="nav-label">Dashboard</span>
        </a>

        <div class="nav-group-label">Data Anak</div>

        @foreach(auth()->user()->balitaOrtu()->where('status','active')->get() as $b)
        <a href="{{ route('user.balita.show', $b) }}"
           class="nav-link-item {{ request()->is('user/balita/'.$b->id.'*') ? 'active' : '' }}">
            <div class="nav-icon-wrap"><i class="fas fa-baby"></i></div>
            <span class="nav-label" style="max-width:140px;overflow:hidden;text-overflow:ellipsis;">{{ $b->nama }}</span>
        </a>
        @endforeach

        <div class="nav-group-label">Informasi</div>

        <a href="{{ route('user.jadwal') }}"
           class="nav-link-item {{ request()->routeIs('user.jadwal') ? 'active' : '' }}">
            <div class="nav-icon-wrap"><i class="fas fa-calendar-alt"></i></div>
            <span class="nav-label">Jadwal Posyandu</span>
        </a>

        <a href="{{ route('user.profile') }}"
           class="nav-link-item {{ request()->routeIs('user.profile') ? 'active' : '' }}">
            <div class="nav-icon-wrap"><i class="fas fa-user-circle"></i></div>
            <span class="nav-label">Profil Saya</span>
        </a>
    </nav>

    <button class="collapse-btn" onclick="toggleSidebar()" id="collapseBtn">
        <i class="fas fa-chevron-left" id="collapseIcon"></i>
    </button>
</aside>

<div class="sb-overlay" id="sbOverlay" onclick="closeSidebar()"></div>

{{-- ─── TOPBAR ─── --}}
<header class="topbar" id="topbar">
    <button class="t-btn d-md-none" onclick="openSidebar()"><i class="fas fa-bars"></i></button>
    <div class="topbar-page-title d-none d-md-block">@yield('page-title','Dashboard')</div>

    <div class="topbar-actions">
        <div class="dropdown">
            <a class="user-chip dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="chip-ava">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=10b981&color=fff&size=60" alt="">
                </div>
                <div class="d-none d-sm-block">
                    <div class="chip-name">{{ auth()->user()->name }}</div>
                    <div class="chip-role">Orang Tua</div>
                </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="{{ route('user.profile') }}">
                        <i class="fas fa-user-cog me-2" style="color:var(--brand2)"></i>Profil Saya
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger" style="width:100%;background:none;border:none;text-align:left;">
                            <i class="fas fa-sign-out-alt me-2"></i>Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>

{{-- ─── CONTENT ─── --}}
<main class="main-wrap" id="mainWrap">
    <div class="page-body">
        <div class="page-top">
            <div>
                <h1 class="page-title">@yield('page-title','Dashboard')</h1>
                <nav aria-label="breadcrumb" class="mt-1">
                    <ol class="breadcrumb">@yield('breadcrumb')</ol>
                </nav>
            </div>
            @yield('page-actions')
        </div>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')
    </div>
</main>

<footer class="main-footer" id="mainFooter">
    <span><strong style="color:var(--text-p)">Sistem Informasi Posyandu</strong> &copy; {{ date('Y') }}</span>
    <span>Kelompok D</span>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
let _col = localStorage.getItem('ortuSbCol') === '1';

function _applyCol() {
    const sb = document.getElementById('sidebar');
    const tb = document.getElementById('topbar');
    const mw = document.getElementById('mainWrap');
    const ft = document.getElementById('mainFooter');
    const ic = document.getElementById('collapseIcon');
    if (_col) {
        [sb,tb,mw,ft].forEach(el => el && el.classList.add('collapsed'));
        ic && ic.classList.replace('fa-chevron-left','fa-chevron-right');
    } else {
        [sb,tb,mw,ft].forEach(el => el && el.classList.remove('collapsed'));
        ic && ic.classList.replace('fa-chevron-right','fa-chevron-left');
    }
}
function toggleSidebar() { _col = !_col; localStorage.setItem('ortuSbCol',_col?'1':'0'); _applyCol(); }
function openSidebar()   { document.getElementById('sidebar').classList.add('open'); document.getElementById('sbOverlay').classList.add('show'); }
function closeSidebar()  { document.getElementById('sidebar').classList.remove('open'); document.getElementById('sbOverlay').classList.remove('show'); }
_applyCol();

setTimeout(() => {
    document.querySelectorAll('.alert').forEach(el => {
        try { bootstrap.Alert.getOrCreateInstance(el).close(); } catch(e){}
    });
}, 4000);
</script>
@yield('extra-js')
</body>
</html>