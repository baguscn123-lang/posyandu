<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | Posyandu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <style>
    :root {
        --sidebar-w: 256px;
        --sidebar-w-col: 70px;
        --topbar-h: 62px;

        --bg-base:    #0b0c14;
        --bg-surface: #12131f;
        --bg-card:    #181928;
        --bg-card2:   #1e2035;
        --bg-hover:   #232540;

        --brand:      #6366f1;
        --brand2:     #818cf8;
        --brand-glow: rgba(99,102,241,0.25);

        --sidebar-bg: #0e0f1c;
        --sidebar-border: rgba(99,102,241,0.12);

        --text-h:     #f1f0ff;
        --text-p:     #a09ec0;
        --text-muted: #5a5880;
        --border:     rgba(99,102,241,0.14);

        --green:  #10b981; --green-bg:  rgba(16,185,129,0.12); --green-border:  rgba(16,185,129,0.25);
        --red:    #f43f5e; --red-bg:    rgba(244,63,94,0.12);  --red-border:    rgba(244,63,94,0.25);
        --yellow: #f59e0b; --yellow-bg: rgba(245,158,11,0.12); --yellow-border: rgba(245,158,11,0.25);
        --blue:   #38bdf8; --blue-bg:   rgba(56,189,248,0.12); --blue-border:   rgba(56,189,248,0.25);
        --teal:   #2dd4bf; --teal-bg:   rgba(45,212,191,0.12); --teal-border:   rgba(45,212,191,0.25);
        --pink:   #e879f9; --pink-bg:   rgba(232,121,249,0.12);--pink-border:   rgba(232,121,249,0.25);

        --radius-sm: 10px;
        --radius:    14px;
        --radius-lg: 20px;
        --radius-xl: 26px;

        --shadow-sm: 0 1px 4px rgba(0,0,0,0.4);
        --shadow-md: 0 4px 20px rgba(0,0,0,0.5);
        --shadow-lg: 0 12px 40px rgba(0,0,0,0.6);
        --shadow-brand: 0 8px 24px rgba(99,102,241,0.3);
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
        position: fixed;
        top:0; left:0; bottom:0;
        width: var(--sidebar-w);
        background: var(--sidebar-bg);
        border-right: 1px solid var(--sidebar-border);
        z-index: 1000;
        display: flex;
        flex-direction: column;
        transition: width .28s cubic-bezier(.4,0,.2,1);
        overflow: hidden;
    }
    .sidebar.collapsed { width: var(--sidebar-w-col); }

    .sidebar-brand {
        display: flex; align-items: center; gap: 11px;
        padding: 0 16px;
        height: var(--topbar-h);
        text-decoration: none;
        border-bottom: 1px solid var(--sidebar-border);
        flex-shrink: 0;
    }
    .brand-icon {
        width: 36px; height: 36px; border-radius: 11px; flex-shrink: 0;
        background: linear-gradient(135deg,var(--brand),#a855f7);
        display:flex; align-items:center; justify-content:center;
        box-shadow: var(--shadow-brand);
    }
    .brand-icon i { color:#fff; font-size:16px; }
    .brand-text {
        font-size:15px; font-weight:800; color:var(--text-h);
        white-space:nowrap; letter-spacing:-.3px;
        transition: opacity .2s, transform .2s;
    }
    .sidebar.collapsed .brand-text { opacity:0; transform:translateX(-6px); pointer-events:none; }

    .sidebar-user {
        display: flex; align-items: center; gap: 10px;
        padding: 14px 14px;
        border-bottom: 1px solid var(--sidebar-border);
        flex-shrink: 0;
    }
    .user-ava {
        width:36px; height:36px; border-radius:10px; flex-shrink:0;
        background: linear-gradient(135deg,var(--brand),#a855f7);
        display:flex; align-items:center; justify-content:center;
        font-size:13px; font-weight:800; color:#fff;
        overflow:hidden;
    }
    .user-ava img { width:100%; height:100%; object-fit:cover; border-radius:9px; }
    .user-info { overflow:hidden; transition: opacity .2s; }
    .user-name { font-size:12.5px; font-weight:700; color:var(--text-h); white-space:nowrap; text-overflow:ellipsis; overflow:hidden; }
    .user-role { font-size:10.5px; color:var(--text-muted); }
    .sidebar.collapsed .user-info { opacity:0; pointer-events:none; }

    .sidebar-nav { flex:1; overflow-y:auto; overflow-x:hidden; padding: 10px 0; scrollbar-width:none; }
    .sidebar-nav::-webkit-scrollbar { display:none; }

    .nav-group-label {
        font-size:9.5px; font-weight:800; letter-spacing:1.2px;
        text-transform:uppercase; color:var(--text-muted);
        padding: 12px 18px 4px;
        white-space:nowrap;
        transition: opacity .2s;
    }
    .sidebar.collapsed .nav-group-label { opacity:0; }

    .nav-link-item {
        display:flex; align-items:center; gap:11px;
        padding: 10px 12px;
        margin: 2px 8px;
        border-radius: var(--radius-sm);
        text-decoration:none;
        color: var(--text-p);
        font-size:13px; font-weight:600;
        transition: all .2s;
        white-space:nowrap;
        position:relative;
    }
    .nav-link-item:hover { background: var(--bg-hover); color: var(--text-h); transform:translateX(3px); }
    .nav-link-item.active {
        background: linear-gradient(135deg,rgba(99,102,241,0.25),rgba(168,85,247,0.18));
        color: var(--brand2);
        border: 1px solid rgba(99,102,241,0.25);
    }
    .nav-link-item.active::before {
        content:'';
        position:absolute; left:-8px; top:50%; transform:translateY(-50%);
        width:3px; height:18px;
        background: linear-gradient(180deg,var(--brand),#a855f7);
        border-radius: 0 3px 3px 0;
    }

    .nav-icon-wrap {
        width:32px; height:32px; border-radius:9px; flex-shrink:0;
        display:flex; align-items:center; justify-content:center;
        font-size:14px;
        background: rgba(255,255,255,0.04);
        transition: background .2s;
    }
    .nav-link-item.active .nav-icon-wrap { background: rgba(99,102,241,0.2); color:var(--brand2); }
    .nav-link-item:hover .nav-icon-wrap { background: rgba(255,255,255,0.07); }

    .nav-label { transition: opacity .2s; }
    .sidebar.collapsed .nav-label { opacity:0; pointer-events:none; }

    .collapse-btn {
        margin: 8px;
        border: 1px solid var(--sidebar-border);
        background: rgba(255,255,255,0.03);
        border-radius: var(--radius-sm);
        color: var(--text-muted);
        padding: 9px;
        cursor:pointer;
        display:flex; align-items:center; justify-content:center;
        transition: all .2s;
        font-size:13px;
        flex-shrink:0;
    }
    .collapse-btn:hover { background: var(--bg-hover); color: var(--text-h); }

    /* ─── TOPBAR ─── */
    .topbar {
        position:fixed; top:0; right:0;
        left: var(--sidebar-w);
        height: var(--topbar-h);
        background: rgba(18,19,31,0.88);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border-bottom: 1px solid var(--border);
        display:flex; align-items:center;
        padding: 0 22px;
        gap:14px;
        z-index:999;
        transition: left .28s cubic-bezier(.4,0,.2,1);
    }
    .topbar.collapsed { left: var(--sidebar-w-col); }

    .topbar-page-title {
        font-size:17px; font-weight:800; color:var(--text-h);
        flex:1;
    }

    .topbar-actions { display:flex; align-items:center; gap:8px; margin-left:auto; }

    .t-btn {
        width:36px; height:36px; border-radius: var(--radius-sm);
        border: 1px solid var(--border);
        background: var(--bg-card);
        color:var(--text-p);
        display:flex; align-items:center; justify-content:center;
        cursor:pointer; font-size:14px;
        transition: all .2s; text-decoration:none;
    }
    .t-btn:hover { background: var(--bg-hover); color:var(--text-h); border-color: rgba(99,102,241,0.3); }

    .user-chip {
        display:flex; align-items:center; gap:8px;
        padding: 4px 12px 4px 4px;
        border-radius: var(--radius);
        border: 1px solid var(--border);
        background: var(--bg-card);
        cursor:pointer; text-decoration:none;
        transition: all .2s;
    }
    .user-chip:hover { border-color:rgba(99,102,241,0.3); background: var(--bg-hover); }
    .chip-ava {
        width:28px; height:28px; border-radius:8px;
        background: linear-gradient(135deg,var(--brand),#a855f7);
        display:flex; align-items:center; justify-content:center;
        font-size:11px; font-weight:700; color:#fff; overflow:hidden;
    }
    .chip-ava img { width:100%; height:100%; object-fit:cover; border-radius:7px; }
    .chip-name { font-size:12.5px; font-weight:700; color:var(--text-h); }
    .chip-role { font-size:10px; color:var(--text-muted); }

    /* Bootstrap dropdown overrides */
    .dropdown-menu {
        background: var(--bg-card2) !important;
        border: 1px solid var(--border) !important;
        border-radius: var(--radius-lg) !important;
        box-shadow: var(--shadow-lg) !important;
        padding: 8px !important;
        min-width: 190px;
    }
    .dropdown-item {
        color: var(--text-p) !important;
        border-radius: var(--radius-sm) !important;
        padding: 9px 13px !important;
        font-size:13px !important; font-weight:600 !important;
        transition: all .15s !important;
    }
    .dropdown-item:hover { background: var(--bg-hover) !important; color:var(--text-h) !important; }
    .dropdown-item.text-danger { color: var(--red) !important; }
    .dropdown-item.text-danger:hover { background: var(--red-bg) !important; }
    .dropdown-divider { border-color: var(--border) !important; }

    /* ─── MAIN ─── */
    .main-wrap {
        margin-left: var(--sidebar-w);
        padding-top: var(--topbar-h);
        min-height: 100vh;
        transition: margin-left .28s cubic-bezier(.4,0,.2,1);
    }
    .main-wrap.collapsed { margin-left: var(--sidebar-w-col); }

    .page-body { padding: 26px 26px 40px; }

    .page-top {
        display:flex; align-items:center; justify-content:space-between;
        margin-bottom: 22px;
    }
    .page-title { font-size:20px; font-weight:800; color:var(--text-h); }
    .breadcrumb { background:none !important; padding:0 !important; margin:0 !important; font-size:11.5px; }
    .breadcrumb-item a { color:var(--brand2); text-decoration:none; font-weight:600; }
    .breadcrumb-item.active { color:var(--text-muted); }
    .breadcrumb-item + .breadcrumb-item::before { color:var(--text-muted); }

    /* ─── CARDS ─── */
    .card {
        background: var(--bg-card) !important;
        border: 1px solid var(--border) !important;
        border-radius: var(--radius-xl) !important;
        box-shadow: var(--shadow-sm) !important;
        transition: transform .25s, box-shadow .25s !important;
    }
    .card:hover { transform:translateY(-3px); box-shadow: var(--shadow-md) !important; }
    .card-header {
        background: transparent !important;
        border-bottom: 1px solid var(--border) !important;
        padding: 17px 22px !important;
        color: var(--text-h) !important;
        font-size:15px !important; font-weight:800 !important;
    }
    .card-body { padding: 20px 22px; }

    /* stat cards */
    .stat-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius-xl);
        padding: 20px;
        display:flex; align-items:center; gap:15px;
        transition: all .25s;
        box-shadow: var(--shadow-sm);
    }
    .stat-card:hover { transform:translateY(-4px); box-shadow: var(--shadow-md); }
    .stat-icon {
        width:50px; height:50px; border-radius:15px;
        display:flex; align-items:center; justify-content:center;
        font-size:20px; flex-shrink:0;
    }
    .stat-label { font-size:11.5px; font-weight:600; color:var(--text-muted); margin-bottom:4px; }
    .stat-val { font-size:26px; font-weight:800; color:var(--text-h); line-height:1; }

    /* ─── TABLE ─── */
    .table { color: var(--text-h) !important; }
    .table > :not(caption) > * > * {
        background: transparent !important;
        border-color: var(--border) !important;
        color: var(--text-h) !important;
        padding: 13px 16px !important;
        vertical-align: middle !important;
    }
    .table thead th {
        font-size:10.5px !important; font-weight:800 !important;
        text-transform:uppercase !important; letter-spacing:.8px !important;
        color: var(--text-muted) !important;
    }
    .table tbody tr:hover > * { background: var(--bg-hover) !important; }

    /* ─── BADGES ─── */
    .bd {
        display:inline-flex; align-items:center;
        padding: 4px 11px; border-radius:99px;
        font-size:11px; font-weight:700; border:1px solid;
    }
    .bd-green  { background:var(--green-bg);  color:var(--green);  border-color:var(--green-border); }
    .bd-red    { background:var(--red-bg);    color:var(--red);    border-color:var(--red-border); }
    .bd-yellow { background:var(--yellow-bg); color:var(--yellow); border-color:var(--yellow-border); }
    .bd-blue   { background:var(--blue-bg);   color:var(--blue);   border-color:var(--blue-border); }
    .bd-brand  { background:rgba(99,102,241,0.15); color:var(--brand2); border-color:rgba(99,102,241,0.3); }
    .bd-teal   { background:var(--teal-bg);   color:var(--teal);   border-color:var(--teal-border); }
    .bd-pink   { background:var(--pink-bg);   color:var(--pink);   border-color:var(--pink-border); }

    /* ─── BUTTONS ─── */
    .btn {
        border-radius: var(--radius) !important;
        font-weight:700 !important; font-size:13px !important;
        padding: 9px 18px !important;
        border:none !important;
        transition: all .2s !important;
        display:inline-flex; align-items:center; gap:6px;
    }
    .btn-primary {
        background: linear-gradient(135deg,var(--brand),#a855f7) !important;
        color:#fff !important;
        box-shadow: var(--shadow-brand) !important;
    }
    .btn-primary:hover { transform:translateY(-1px); box-shadow: 0 10px 28px rgba(99,102,241,0.4) !important; }
    .btn-success { background:linear-gradient(135deg,#059669,var(--green)) !important; color:#fff !important; box-shadow:0 4px 14px rgba(16,185,129,0.3) !important; }
    .btn-danger  { background:linear-gradient(135deg,#be123c,var(--red)) !important; color:#fff !important; box-shadow:0 4px 14px rgba(244,63,94,0.3) !important; }
    .btn-warning { background:linear-gradient(135deg,#b45309,var(--yellow)) !important; color:#fff !important; box-shadow:0 4px 14px rgba(245,158,11,0.3) !important; }
    .btn-info    { background:linear-gradient(135deg,#0284c7,var(--blue)) !important; color:#fff !important; box-shadow:0 4px 14px rgba(56,189,248,0.3) !important; }
    .btn-secondary { background: var(--bg-hover) !important; color:var(--text-p) !important; border:1px solid var(--border) !important; }
    .btn-sm { padding:6px 13px !important; font-size:11.5px !important; border-radius:9px !important; }
    .btn-icon { width:33px; height:33px; padding:0 !important; display:inline-flex; align-items:center; justify-content:center; border-radius:9px !important; }

    /* ─── FORMS ─── */
    .form-control, .form-select {
        background: var(--bg-card2) !important;
        border: 1px solid var(--border) !important;
        border-radius: var(--radius) !important;
        color: var(--text-h) !important;
        padding: 10px 14px !important;
        font-size:13px !important; font-weight:500 !important;
        transition: all .2s !important;
    }
    .form-control::placeholder { color:var(--text-muted) !important; }
    .form-control:focus, .form-select:focus {
        border-color: var(--brand) !important;
        box-shadow: 0 0 0 3px var(--brand-glow) !important;
        background: var(--bg-hover) !important;
        color: var(--text-h) !important;
    }
    .form-select option { background: var(--bg-card2); color:var(--text-h); }
    .form-label { font-size:11.5px; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:.5px; margin-bottom:6px; }

    /* ─── ALERTS ─── */
    .alert {
        border-radius: var(--radius) !important;
        padding: 13px 17px !important;
        font-size:13px !important; font-weight:600 !important;
        border:1px solid !important;
        display:flex; align-items:center; gap:9px;
    }
    .alert-success { background:var(--green-bg) !important; border-color:var(--green-border) !important; color:var(--green) !important; }
    .alert-danger  { background:var(--red-bg) !important;   border-color:var(--red-border) !important;   color:var(--red) !important; }
    .alert-warning { background:var(--yellow-bg) !important;border-color:var(--yellow-border) !important;color:var(--yellow) !important; }
    .alert-info    { background:var(--blue-bg) !important;  border-color:var(--blue-border) !important;  color:var(--blue) !important; }
    .btn-close { filter: invert(1) !important; opacity:.5 !important; }

    /* ─── MODAL ─── */
    .modal-content {
        background: var(--bg-card) !important;
        border: 1px solid var(--border) !important;
        border-radius: var(--radius-xl) !important;
        box-shadow: var(--shadow-lg) !important;
        color: var(--text-p);
    }
    .modal-header {
        border-bottom: 1px solid var(--border) !important;
        padding: 18px 22px !important;
        background: linear-gradient(135deg,rgba(99,102,241,0.08),rgba(168,85,247,0.06)) !important;
        border-radius: var(--radius-xl) var(--radius-xl) 0 0 !important;
    }
    .modal-title { font-size:16px !important; font-weight:800 !important; color:var(--text-h) !important; }
    .modal-body { padding: 22px !important; }
    .modal-footer { border-top:1px solid var(--border) !important; padding:16px 22px !important; background:transparent !important; }
    .modal-backdrop { background: rgba(0,0,0,0.75) !important; }

    /* ─── DATATABLES ─── */
    .dataTables_wrapper .dataTables_length ,
    .dataTables_wrapper .dataTables_filter {
    background: var(--bg-card2) !important;
    border:1px solid var(--border) !important;
    border-radius: var(--radius-sm) !important;
    color:#ffffff !important;
    font-weight:bold !important;
    padding: 6px 11px !important;
    font-size:13px !important;
}
    .dataTables_wrapper .dataTables_info { font-size:12px; color:var(--text-muted); }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-radius: 8px !important; border:none !important;
        color:var(--text-muted) !important; font-weight:600 !important; font-size:13px !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: var(--bg-hover) !important; color:var(--text-h) !important; border:none !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: linear-gradient(135deg,var(--brand),#a855f7) !important;
        color:#fff !important; border:none !important;
    }

    /* ─── FOOTER ─── */
    .main-footer {
        margin-left: var(--sidebar-w);
        border-top:1px solid var(--border);
        background: var(--bg-surface);
        padding: 15px 26px;
        font-size:12px; color:var(--text-muted);
        display:flex; align-items:center; justify-content:space-between;
        transition: margin-left .28s cubic-bezier(.4,0,.2,1);
    }
    .main-footer.collapsed { margin-left: var(--sidebar-w-col); }

    /* ─── OVERLAY mobile ─── */
    .sb-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6); z-index:999; backdrop-filter:blur(2px); }
    @media(max-width:768px) {
        .sidebar { transform:translateX(-100%); width:var(--sidebar-w) !important; }
        .sidebar.open { transform:translateX(0); }
        .topbar { left:0 !important; }
        .main-wrap { margin-left:0 !important; }
        .main-footer { margin-left:0 !important; }
        .sb-overlay.show { display:block; }
    }

    ::-webkit-scrollbar { width:4px; height:4px; }
    ::-webkit-scrollbar-track { background:transparent; }
    ::-webkit-scrollbar-thumb { background:rgba(99,102,241,0.25); border-radius:99px; }
    </style>

    @yield('extra-css')
</head>
<body>

{{-- ─── SIDEBAR ─── --}}
<aside class="sidebar" id="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        <div class="brand-icon"><i class="fas fa-heartbeat"></i></div>
        <span class="brand-text">Posyandu Digital</span>
    </a>

    <div class="sidebar-user">
        <div class="user-ava">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=6366f1&color=fff&size=80" alt="">
        </div>
        <div class="user-info">
            <div class="user-name">{{ auth()->user()->name }}</div>
            <div class="user-role">{{ auth()->user()->getRoleNames()->first() }}</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <a href="{{ route('admin.dashboard') }}"
           class="nav-link-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <div class="nav-icon-wrap"><i class="fas fa-tachometer-alt"></i></div>
            <span class="nav-label">Dashboard</span>
        </a>

        <div class="nav-group-label">Data Utama</div>

        <a href="{{ route('admin.balita.index') }}"
           class="nav-link-item {{ request()->routeIs('admin.balita*') ? 'active' : '' }}">
            <div class="nav-icon-wrap"><i class="fas fa-baby"></i></div>
            <span class="nav-label">Data Balita</span>
        </a>

        <a href="{{ route('admin.pengukuran.index') }}"
           class="nav-link-item {{ request()->routeIs('admin.pengukuran*') ? 'active' : '' }}">
            <div class="nav-icon-wrap"><i class="fas fa-weight"></i></div>
            <span class="nav-label">Pencatatan Gizi</span>
        </a>

        <a href="{{ route('admin.jadwal.index') }}"
           class="nav-link-item {{ request()->routeIs('admin.jadwal*') ? 'active' : '' }}">
            <div class="nav-icon-wrap"><i class="fas fa-calendar-alt"></i></div>
            <span class="nav-label">Jadwal Posyandu</span>
        </a>

        <a href="{{ route('admin.laporan.index') }}"
           class="nav-link-item {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
            <div class="nav-icon-wrap"><i class="fas fa-chart-bar"></i></div>
            <span class="nav-label">Laporan &amp; Grafik</span>
        </a>

        @role('admin')
        <div class="nav-group-label">Pengaturan</div>

        <a href="{{ route('admin.posyandu.index') }}"
           class="nav-link-item {{ request()->routeIs('admin.posyandu*') ? 'active' : '' }}">
            <div class="nav-icon-wrap"><i class="fas fa-clinic-medical"></i></div>
            <span class="nav-label">Data Posyandu</span>
        </a>

        <a href="{{ route('admin.users.index') }}"
           class="nav-link-item {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
            <div class="nav-icon-wrap"><i class="fas fa-users-cog"></i></div>
            <span class="nav-label">Manajemen User</span>
        </a>
        @endrole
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
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=6366f1&color=fff&size=60" alt="">
                </div>
                <div class="d-none d-sm-block">
                    <div class="chip-name">{{ auth()->user()->name }}</div>
                    <div class="chip-role">{{ auth()->user()->getRoleNames()->first() }}</div>
                </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="{{ route('admin.profile') }}">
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
        </div>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <i class="fas fa-check-circle"></i>{{ session('success') }}
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            <i class="fas fa-exclamation-circle"></i>{{ session('error') }}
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

{{-- ─── SCRIPTS ─── --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
let _col = localStorage.getItem('sbCol') === '1';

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

function toggleSidebar() { _col = !_col; localStorage.setItem('sbCol',_col?'1':'0'); _applyCol(); }
function openSidebar()   { document.getElementById('sidebar').classList.add('open'); document.getElementById('sbOverlay').classList.add('show'); }
function closeSidebar()  { document.getElementById('sidebar').classList.remove('open'); document.getElementById('sbOverlay').classList.remove('show'); }

_applyCol();

setTimeout(() => {
    document.querySelectorAll('.alert').forEach(el => {
        try { bootstrap.Alert.getOrCreateInstance(el).close(); } catch(e){}
    });
}, 4000);

$(function(){
    if($('.data-table').length){
        $('.data-table').DataTable({
            language:{ url:'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' },
            responsive:true, pageLength:15
        });
    }
});
</script>
@yield('extra-js')
</body>
</html>