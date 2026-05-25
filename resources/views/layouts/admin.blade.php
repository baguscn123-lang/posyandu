<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | Posyandu</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    {{-- DataTables Bootstrap 5 --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <style>
    /* ═══════════════════════════════════════
       DESIGN TOKENS
    ═══════════════════════════════════════ */
    :root {
        --sidebar-w: 260px;
        --sidebar-w-collapsed: 72px;
        --topbar-h: 64px;

        /* Brand */
        --brand-from: #4f46e5;
        --brand-to: #7c3aed;
        --brand-mid: #6366f1;

        /* Light mode */
        --bg-page: #f5f3ff;
        --bg-card: #ffffff;
        --bg-card2: #fafafe;
        --bg-sidebar: linear-gradient(170deg, #4f46e5 0%, #7c3aed 60%, #a855f7 100%);
        --bg-topbar: rgba(255,255,255,0.85);
        --text-primary: #1e1b4b;
        --text-secondary: #6b7280;
        --text-muted: #9ca3af;
        --border: rgba(99,102,241,0.12);
        --shadow-sm: 0 1px 3px rgba(79,70,229,0.08), 0 1px 2px rgba(0,0,0,0.04);
        --shadow-md: 0 4px 16px rgba(79,70,229,0.10), 0 2px 6px rgba(0,0,0,0.04);
        --shadow-lg: 0 12px 32px rgba(79,70,229,0.14), 0 4px 12px rgba(0,0,0,0.06);

        /* Status colors */
        --c-blue-bg: #eff6ff; --c-blue-text: #1d4ed8; --c-blue-border: #bfdbfe;
        --c-green-bg: #f0fdf4; --c-green-text: #15803d; --c-green-border: #bbf7d0;
        --c-yellow-bg: #fffbeb; --c-yellow-text: #b45309; --c-yellow-border: #fde68a;
        --c-red-bg: #fef2f2; --c-red-text: #b91c1c; --c-red-border: #fecaca;
        --c-purple-bg: #f5f3ff; --c-purple-text: #5b21b6; --c-purple-border: #ddd6fe;
        --c-teal-bg: #f0fdfa; --c-teal-text: #0f766e; --c-teal-border: #99f6e4;
    }

    [data-theme="dark"] {
        --bg-page: #0f0e1a;
        --bg-card: #1a1829;
        --bg-card2: #1e1c2e;
        --bg-topbar: rgba(26,24,41,0.92);
        --text-primary: #f1f0ff;
        --text-secondary: #a09ec0;
        --text-muted: #6b6890;
        --border: rgba(139,135,255,0.12);
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.3);
        --shadow-md: 0 4px 16px rgba(0,0,0,0.35);
        --shadow-lg: 0 12px 32px rgba(0,0,0,0.45);

        --c-blue-bg: #1e293b; --c-blue-text: #93c5fd; --c-blue-border: #1e3a5f;
        --c-green-bg: #14291f; --c-green-text: #86efac; --c-green-border: #14532d;
        --c-yellow-bg: #2a200a; --c-yellow-text: #fcd34d; --c-yellow-border: #78350f;
        --c-red-bg: #2a0f0f; --c-red-text: #fca5a5; --c-red-border: #7f1d1d;
        --c-purple-bg: #1e1840; --c-purple-text: #c4b5fd; --c-purple-border: #3b2e7a;
        --c-teal-bg: #0d2520; --c-teal-text: #5eead4; --c-teal-border: #134e4a;
    }

    /* ═══════════════════════════════════════
       BASE
    ═══════════════════════════════════════ */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: var(--bg-page);
        color: var(--text-primary);
        min-height: 100vh;
        transition: background 0.3s, color 0.3s;
    }

    /* ═══════════════════════════════════════
       SIDEBAR
    ═══════════════════════════════════════ */
    .sidebar {
        position: fixed;
        top: 0; left: 0; bottom: 0;
        width: var(--sidebar-w);
        background: var(--bg-sidebar);
        z-index: 1000;
        display: flex;
        flex-direction: column;
        transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }

    .sidebar.collapsed { width: var(--sidebar-w-collapsed); }

    /* Brand */
    .sidebar-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 20px 18px;
        text-decoration: none;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        min-height: var(--topbar-h);
    }

    .sidebar-brand-icon {
        width: 36px; height: 36px;
        background: rgba(255,255,255,0.2);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255,255,255,0.3);
    }

    .sidebar-brand-icon i { color: #fff; font-size: 17px; }

    .sidebar-brand-text {
        font-size: 16px;
        font-weight: 800;
        color: #fff;
        letter-spacing: -0.3px;
        white-space: nowrap;
        transition: opacity 0.2s, width 0.3s;
    }

    .sidebar.collapsed .sidebar-brand-text { opacity: 0; width: 0; overflow: hidden; }

    /* User panel */
    .sidebar-user {
        padding: 16px 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        border-bottom: 1px solid rgba(255,255,255,0.08);
    }

    .sidebar-avatar {
        width: 38px; height: 38px;
        border-radius: 12px;
        background: rgba(255,255,255,0.25);
        border: 2px solid rgba(255,255,255,0.35);
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 700; color: #fff;
        flex-shrink: 0;
        overflow: hidden;
    }

    .sidebar-user-info { overflow: hidden; transition: opacity 0.2s; }
    .sidebar-user-name { font-size: 13px; font-weight: 700; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .sidebar-user-role { font-size: 11px; color: rgba(255,255,255,0.6); white-space: nowrap; }
    .sidebar.collapsed .sidebar-user-info { opacity: 0; width: 0; overflow: hidden; }

    /* Nav */
    .sidebar-nav { flex: 1; overflow-y: auto; overflow-x: hidden; padding: 12px 0; scrollbar-width: none; }
    .sidebar-nav::-webkit-scrollbar { display: none; }

    .nav-section-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        color: rgba(255,255,255,0.4);
        padding: 10px 18px 5px;
        white-space: nowrap;
        text-transform: uppercase;
        transition: opacity 0.2s;
    }
    .sidebar.collapsed .nav-section-label { opacity: 0; }

    .nav-item-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 11px 14px;
        margin: 2px 10px;
        border-radius: 12px;
        text-decoration: none;
        color: rgba(255,255,255,0.65);
        font-size: 13.5px;
        font-weight: 600;
        transition: all 0.2s;
        position: relative;
        white-space: nowrap;
    }

    .nav-item-link:hover {
        background: rgba(255,255,255,0.12);
        color: #fff;
        transform: translateX(3px);
    }

    .nav-item-link.active {
        background: rgba(255,255,255,0.2);
        color: #fff;
        box-shadow: 0 4px 14px rgba(0,0,0,0.2);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255,255,255,0.25);
    }

    .nav-item-link.active::before {
        content: '';
        position: absolute;
        left: -10px; top: 50%; transform: translateY(-50%);
        width: 4px; height: 20px;
        background: #fff;
        border-radius: 0 4px 4px 0;
    }

    .nav-icon {
        width: 34px; height: 34px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        font-size: 15px;
        background: rgba(255,255,255,0.1);
        transition: background 0.2s;
    }

    .nav-item-link.active .nav-icon { background: rgba(255,255,255,0.25); }
    .nav-item-link:hover .nav-icon { background: rgba(255,255,255,0.18); }

    .nav-label { transition: opacity 0.2s; }
    .sidebar.collapsed .nav-label { opacity: 0; width: 0; overflow: hidden; }

    /* Collapse toggle */
    .sidebar-toggle-btn {
        margin: 10px;
        padding: 10px;
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.15);
        background: rgba(255,255,255,0.08);
        color: rgba(255,255,255,0.7);
        cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        transition: all 0.2s;
        font-size: 14px;
    }
    .sidebar-toggle-btn:hover { background: rgba(255,255,255,0.15); color: #fff; }

    /* ═══════════════════════════════════════
       TOPBAR
    ═══════════════════════════════════════ */
    .topbar {
        position: fixed;
        top: 0;
        left: var(--sidebar-w);
        right: 0;
        height: var(--topbar-h);
        background: var(--bg-topbar);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        padding: 0 24px;
        gap: 16px;
        z-index: 999;
        transition: left 0.3s cubic-bezier(0.4,0,0.2,1), background 0.3s;
        box-shadow: var(--shadow-sm);
    }

    .topbar.sidebar-collapsed { left: var(--sidebar-w-collapsed); }

    .topbar-title {
        font-size: 18px;
        font-weight: 800;
        color: var(--text-primary);
        flex: 1;
    }

    .topbar-actions { display: flex; align-items: center; gap: 8px; }

    .topbar-btn {
        width: 38px; height: 38px;
        border-radius: 10px;
        border: 1px solid var(--border);
        background: var(--bg-card);
        color: var(--text-secondary);
        display: flex; align-items: center; justify-content: center;
        cursor: pointer;
        font-size: 15px;
        transition: all 0.2s;
        text-decoration: none;
    }
    .topbar-btn:hover { background: var(--c-purple-bg); color: var(--c-purple-text); border-color: var(--c-purple-border); }

    /* Dark toggle */
    .dark-toggle {
        width: 52px; height: 28px;
        border-radius: 99px;
        background: linear-gradient(135deg, var(--brand-from), var(--brand-to));
        border: none;
        cursor: pointer;
        position: relative;
        transition: all 0.3s;
        flex-shrink: 0;
    }
    .dark-toggle::after {
        content: '';
        position: absolute;
        top: 3px; left: 3px;
        width: 22px; height: 22px;
        border-radius: 50%;
        background: #fff;
        transition: transform 0.3s cubic-bezier(0.34,1.56,0.64,1);
        box-shadow: 0 2px 6px rgba(0,0,0,0.25);
    }
    [data-theme="dark"] .dark-toggle::after { transform: translateX(24px); }

    /* User dropdown */
    .user-dropdown-btn {
        display: flex; align-items: center; gap: 8px;
        padding: 5px 12px 5px 5px;
        border-radius: 12px;
        border: 1px solid var(--border);
        background: var(--bg-card);
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
    }
    .user-dropdown-btn:hover { box-shadow: var(--shadow-sm); border-color: var(--c-purple-border); }

    .user-dropdown-avatar {
        width: 30px; height: 30px;
        border-radius: 8px;
        background: linear-gradient(135deg, var(--brand-from), var(--brand-to));
        display: flex; align-items: center; justify-content: center;
        font-size: 11px; font-weight: 700; color: #fff;
        overflow: hidden;
    }

    .user-dropdown-name { font-size: 13px; font-weight: 700; color: var(--text-primary); white-space: nowrap; }
    .user-dropdown-role { font-size: 10px; color: var(--text-muted); }

    .dropdown-menu {
        border: 1px solid var(--border) !important;
        border-radius: 16px !important;
        box-shadow: var(--shadow-lg) !important;
        background: var(--bg-card) !important;
        padding: 8px !important;
        min-width: 200px;
    }

    .dropdown-item {
        border-radius: 10px !important;
        padding: 10px 14px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        color: var(--text-primary) !important;
        transition: all 0.15s !important;
    }
    .dropdown-item:hover { background: var(--c-purple-bg) !important; color: var(--c-purple-text) !important; }
    .dropdown-item.text-danger:hover { background: var(--c-red-bg) !important; color: var(--c-red-text) !important; }
    .dropdown-divider { border-color: var(--border) !important; margin: 4px 0 !important; }

    /* ═══════════════════════════════════════
       MAIN CONTENT
    ═══════════════════════════════════════ */
    .main-content {
        margin-left: var(--sidebar-w);
        padding-top: var(--topbar-h);
        min-height: 100vh;
        transition: margin-left 0.3s cubic-bezier(0.4,0,0.2,1);
    }
    .main-content.sidebar-collapsed { margin-left: var(--sidebar-w-collapsed); }

    .page-content { padding: 28px 28px 40px; }

    /* Breadcrumb */
    .breadcrumb {
        background: transparent !important;
        padding: 0 !important;
        margin: 0 !important;
        font-size: 12px;
    }
    .breadcrumb-item a { color: var(--brand-mid); text-decoration: none; font-weight: 600; }
    .breadcrumb-item.active { color: var(--text-muted); }
    .breadcrumb-item + .breadcrumb-item::before { color: var(--text-muted); }

    /* ═══════════════════════════════════════
       CARDS
    ═══════════════════════════════════════ */
    .card {
        border: 1px solid var(--border) !important;
        border-radius: 20px !important;
        background: var(--bg-card) !important;
        box-shadow: var(--shadow-sm) !important;
        transition: transform 0.25s, box-shadow 0.25s, background 0.3s !important;
        overflow: hidden;
    }
    .card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md) !important; }
    .card-header {
        border-bottom: 1px solid var(--border) !important;
        background: transparent !important;
        padding: 18px 22px !important;
        font-size: 15px !important;
        font-weight: 800 !important;
        color: var(--text-primary) !important;
    }
    .card-body { padding: 20px 22px; }

    /* Stat cards */
    .stat-card {
        border-radius: 20px;
        padding: 20px;
        border: 1px solid var(--border);
        background: var(--bg-card);
        display: flex;
        align-items: center;
        gap: 16px;
        transition: all 0.25s;
        box-shadow: var(--shadow-sm);
    }
    .stat-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); }

    .stat-icon {
        width: 52px; height: 52px;
        border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .stat-label { font-size: 12px; font-weight: 600; color: var(--text-secondary); margin-bottom: 4px; }
    .stat-value { font-size: 26px; font-weight: 800; color: var(--text-primary); line-height: 1; }

    /* ═══════════════════════════════════════
       TABLES
    ═══════════════════════════════════════ */
    .table { color: var(--text-primary) !important; }
    .table > :not(caption) > * > * { background: transparent !important; border-color: var(--border) !important; color: var(--text-primary) !important; padding: 14px 16px !important; vertical-align: middle !important; }
    .table thead th { font-size: 11px !important; font-weight: 700 !important; text-transform: uppercase !important; letter-spacing: 0.6px !important; color: var(--text-muted) !important; }
    .table tbody tr { transition: background 0.15s; }
    .table tbody tr:hover > * { background: var(--bg-card2) !important; }

    /* ═══════════════════════════════════════
       BADGES
    ═══════════════════════════════════════ */
    .badge-custom {
        display: inline-flex; align-items: center;
        padding: 5px 11px;
        border-radius: 99px;
        font-size: 11px;
        font-weight: 700;
        border: 1px solid;
    }
    .badge-blue { background: var(--c-blue-bg); color: var(--c-blue-text); border-color: var(--c-blue-border); }
    .badge-green { background: var(--c-green-bg); color: var(--c-green-text); border-color: var(--c-green-border); }
    .badge-yellow { background: var(--c-yellow-bg); color: var(--c-yellow-text); border-color: var(--c-yellow-border); }
    .badge-red { background: var(--c-red-bg); color: var(--c-red-text); border-color: var(--c-red-border); }
    .badge-purple { background: var(--c-purple-bg); color: var(--c-purple-text); border-color: var(--c-purple-border); }
    .badge-teal { background: var(--c-teal-bg); color: var(--c-teal-text); border-color: var(--c-teal-border); }

    /* ═══════════════════════════════════════
       BUTTONS
    ═══════════════════════════════════════ */
    .btn {
        border-radius: 12px !important;
        font-weight: 700 !important;
        font-size: 13px !important;
        padding: 9px 18px !important;
        transition: all 0.2s !important;
        border: none !important;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .btn-primary {
        background: linear-gradient(135deg, var(--brand-from), var(--brand-to)) !important;
        box-shadow: 0 6px 18px rgba(79,70,229,0.35) !important;
        color: #fff !important;
    }
    .btn-primary:hover { box-shadow: 0 8px 22px rgba(79,70,229,0.45) !important; transform: translateY(-1px); }
    .btn-success { background: linear-gradient(135deg, #059669, #10b981) !important; color: #fff !important; box-shadow: 0 4px 12px rgba(16,185,129,0.3) !important; }
    .btn-danger  { background: linear-gradient(135deg, #dc2626, #ef4444) !important; color: #fff !important; box-shadow: 0 4px 12px rgba(239,68,68,0.3) !important; }
    .btn-warning { background: linear-gradient(135deg, #d97706, #f59e0b) !important; color: #fff !important; box-shadow: 0 4px 12px rgba(245,158,11,0.3) !important; }
    .btn-info    { background: linear-gradient(135deg, #0284c7, #38bdf8) !important; color: #fff !important; box-shadow: 0 4px 12px rgba(56,189,248,0.3) !important; }
    .btn-secondary { background: var(--bg-card2) !important; color: var(--text-secondary) !important; border: 1px solid var(--border) !important; }
    .btn-sm { padding: 6px 12px !important; font-size: 12px !important; border-radius: 9px !important; }

    /* Icon buttons */
    .btn-icon {
        width: 34px; height: 34px;
        padding: 0 !important;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 10px !important;
    }

    /* ═══════════════════════════════════════
       FORMS
    ═══════════════════════════════════════ */
    .form-control, .form-select {
        border-radius: 12px !important;
        border: 1px solid var(--border) !important;
        background: var(--bg-card) !important;
        color: var(--text-primary) !important;
        padding: 10px 14px !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        transition: all 0.2s !important;
        box-shadow: none !important;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--brand-mid) !important;
        box-shadow: 0 0 0 4px rgba(99,102,241,0.12) !important;
        background: var(--bg-card) !important;
    }
    .form-label { font-size: 12px; font-weight: 700; color: var(--text-secondary); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px; }

    /* ═══════════════════════════════════════
       ALERTS
    ═══════════════════════════════════════ */
    .alert {
        border-radius: 14px !important;
        border: 1px solid !important;
        padding: 14px 18px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        display: flex; align-items: center; gap: 10px;
    }
    .alert-success { background: var(--c-green-bg) !important; border-color: var(--c-green-border) !important; color: var(--c-green-text) !important; }
    .alert-danger  { background: var(--c-red-bg) !important; border-color: var(--c-red-border) !important; color: var(--c-red-text) !important; }
    .alert-warning { background: var(--c-yellow-bg) !important; border-color: var(--c-yellow-border) !important; color: var(--c-yellow-text) !important; }
    .alert-info    { background: var(--c-blue-bg) !important; border-color: var(--c-blue-border) !important; color: var(--c-blue-text) !important; }
    .btn-close { filter: none !important; opacity: 0.5 !important; }

    /* ═══════════════════════════════════════
       FOOTER
    ═══════════════════════════════════════ */
    .main-footer {
        margin-left: var(--sidebar-w);
        border-top: 1px solid var(--border);
        background: var(--bg-card);
        padding: 16px 28px;
        font-size: 12px;
        color: var(--text-muted);
        display: flex; align-items: center; justify-content: space-between;
        transition: margin-left 0.3s cubic-bezier(0.4,0,0.2,1), background 0.3s;
    }
    .main-footer.sidebar-collapsed { margin-left: var(--sidebar-w-collapsed); }

    /* ═══════════════════════════════════════
       DATATABLES OVERRIDE
    ═══════════════════════════════════════ */
    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
        border-radius: 10px !important;
        border: 1px solid var(--border) !important;
        background: var(--bg-card) !important;
        color: var(--text-primary) !important;
        padding: 6px 10px !important;
        font-size: 13px !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-radius: 9px !important;
        border: none !important;
        color: var(--text-secondary) !important;
        font-weight: 600 !important;
        font-size: 13px !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: linear-gradient(135deg, var(--brand-from), var(--brand-to)) !important;
        color: #fff !important;
        border: none !important;
    }
    .dataTables_wrapper .dataTables_info { font-size: 12px; color: var(--text-muted); }

    /* ═══════════════════════════════════════
       MOBILE
    ═══════════════════════════════════════ */
    .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 999; }

    @media (max-width: 768px) {
        .sidebar { transform: translateX(-100%); width: var(--sidebar-w) !important; }
        .sidebar.mobile-open { transform: translateX(0); }
        .topbar { left: 0 !important; }
        .main-content { margin-left: 0 !important; }
        .main-footer { margin-left: 0 !important; }
        .sidebar-overlay.visible { display: block; }
    }

    /* ═══════════════════════════════════════
       MISC UTILITIES
    ═══════════════════════════════════════ */
    .page-header { margin-bottom: 24px; }
    .page-header h1 { font-size: 22px; font-weight: 800; color: var(--text-primary); margin: 0; }

    /* Scrollbar */
    ::-webkit-scrollbar { width: 5px; height: 5px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 99px; }
    ::-webkit-scrollbar-thumb:hover { background: rgba(99,102,241,0.3); }

    /* Transition all color-related */
    .sidebar, .topbar, .card, .stat-card, .form-control, .form-select, .main-footer,
    .table > :not(caption) > * > * { transition-property: background, color, border-color, box-shadow; transition-duration: 0.3s; }
    </style>

    @yield('extra-css')
</head>
<body>

{{-- ══════════════════════════
     SIDEBAR
══════════════════════════ --}}
<aside class="sidebar" id="sidebar">

    {{-- Brand --}}
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        <div class="sidebar-brand-icon">
            <i class="fas fa-heartbeat"></i>
        </div>
        <span class="sidebar-brand-text">Posyandu Digital</span>
    </a>

    {{-- User info --}}
    <div class="sidebar-user">
        <div class="sidebar-avatar">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=ffffff&color=4f46e5&size=80"
                 width="38" height="38" style="border-radius:10px;" alt="">
        </div>
        <div class="sidebar-user-info">
            <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
            <div class="sidebar-user-role">{{ auth()->user()->getRoleNames()->first() }}</div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="sidebar-nav">

        <a href="{{ route('admin.dashboard') }}"
           class="nav-item-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-tachometer-alt"></i></div>
            <span class="nav-label">Dashboard</span>
        </a>

        <div class="nav-section-label">Data Utama</div>

        <a href="{{ route('admin.balita.index') }}"
           class="nav-item-link {{ request()->routeIs('admin.balita*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-baby"></i></div>
            <span class="nav-label">Data Balita</span>
        </a>

        <a href="{{ route('admin.pengukuran.index') }}"
           class="nav-item-link {{ request()->routeIs('admin.pengukuran*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-weight"></i></div>
            <span class="nav-label">Pencatatan Gizi</span>
        </a>

        <a href="{{ route('admin.jadwal.index') }}"
           class="nav-item-link {{ request()->routeIs('admin.jadwal*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-calendar-alt"></i></div>
            <span class="nav-label">Jadwal Posyandu</span>
        </a>

        <a href="{{ route('admin.laporan.index') }}"
           class="nav-item-link {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-chart-bar"></i></div>
            <span class="nav-label">Laporan &amp; Grafik</span>
        </a>

        @role('admin')
        <div class="nav-section-label">Pengaturan</div>

        <a href="{{ route('admin.posyandu.index') }}"
           class="nav-item-link {{ request()->routeIs('admin.posyandu*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-clinic-medical"></i></div>
            <span class="nav-label">Data Posyandu</span>
        </a>

        <a href="{{ route('admin.users.index') }}"
           class="nav-item-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-users-cog"></i></div>
            <span class="nav-label">Manajemen User</span>
        </a>
        @endrole

    </nav>

    {{-- Collapse button --}}
    <button class="sidebar-toggle-btn" id="sidebarCollapseBtn" onclick="toggleSidebar()" title="Collapse sidebar">
        <i class="fas fa-chevron-left" id="collapseIcon"></i>
    </button>

</aside>

{{-- Mobile overlay --}}
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeMobileSidebar()"></div>

{{-- ══════════════════════════
     TOPBAR
══════════════════════════ --}}
<header class="topbar" id="topbar">

    {{-- Mobile hamburger --}}
    <button class="topbar-btn d-md-none" onclick="openMobileSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <div class="topbar-title d-none d-md-block">
        @yield('page-title', 'Dashboard')
    </div>

    <nav aria-label="breadcrumb" class="d-none d-lg-block">
        <ol class="breadcrumb">
            @yield('breadcrumb')
        </ol>
    </nav>

    <div class="ms-auto topbar-actions">

        {{-- Dark mode toggle --}}
        <button class="dark-toggle" id="darkToggle" onclick="toggleDarkMode()" title="Toggle dark mode" aria-label="Toggle dark mode"></button>

        {{-- User dropdown --}}
        <div class="dropdown">
            <a class="user-dropdown-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" style="text-decoration:none;">
                <div class="user-dropdown-avatar">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=ffffff&color=4f46e5&size=60"
                         width="30" height="30" style="border-radius:7px;" alt="">
                </div>
                <div class="d-none d-sm-block">
                    <div class="user-dropdown-name">{{ auth()->user()->name }}</div>
                    <div class="user-dropdown-role">{{ auth()->user()->getRoleNames()->first() }}</div>
                </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="{{ route('admin.profile') }}">
                        <i class="fas fa-user-cog me-2" style="color:var(--brand-mid)"></i> Profil Saya
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger" style="width:100%;text-align:left;background:none;">
                            <i class="fas fa-sign-out-alt me-2"></i> Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>

    </div>
</header>

{{-- ══════════════════════════
     MAIN CONTENT
══════════════════════════ --}}
<main class="main-content" id="mainContent">
    <div class="page-content">

        {{-- Page header --}}
        <div class="page-header d-flex align-items-center justify-content-between">
            <div>
                <h1>@yield('page-title', 'Dashboard')</h1>
                <nav aria-label="breadcrumb" class="d-lg-none mt-1">
                    <ol class="breadcrumb">@yield('breadcrumb')</ol>
                </nav>
            </div>
        </div>

        {{-- Alerts --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')

    </div>
</main>

{{-- ══════════════════════════
     FOOTER
══════════════════════════ --}}
<footer class="main-footer" id="mainFooter">
    <span><strong>Sistem Informasi Posyandu</strong> &copy; {{ date('Y') }}</span>
    <span>Kelompok D</span>
</footer>

{{-- ══════════════════════════
     SCRIPTS
══════════════════════════ --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
/* ── Sidebar collapse ── */
let isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';

function applyCollapse() {
    const sidebar      = document.getElementById('sidebar');
    const topbar       = document.getElementById('topbar');
    const mainContent  = document.getElementById('mainContent');
    const mainFooter   = document.getElementById('mainFooter');
    const icon         = document.getElementById('collapseIcon');

    if (isCollapsed) {
        sidebar.classList.add('collapsed');
        topbar.classList.add('sidebar-collapsed');
        mainContent.classList.add('sidebar-collapsed');
        mainFooter.classList.add('sidebar-collapsed');
        icon.classList.replace('fa-chevron-left', 'fa-chevron-right');
    } else {
        sidebar.classList.remove('collapsed');
        topbar.classList.remove('sidebar-collapsed');
        mainContent.classList.remove('sidebar-collapsed');
        mainFooter.classList.remove('sidebar-collapsed');
        icon.classList.replace('fa-chevron-right', 'fa-chevron-left');
    }
}

function toggleSidebar() {
    isCollapsed = !isCollapsed;
    localStorage.setItem('sidebarCollapsed', isCollapsed);
    applyCollapse();
}

/* ── Mobile sidebar ── */
function openMobileSidebar() {
    document.getElementById('sidebar').classList.add('mobile-open');
    document.getElementById('sidebarOverlay').classList.add('visible');
}
function closeMobileSidebar() {
    document.getElementById('sidebar').classList.remove('mobile-open');
    document.getElementById('sidebarOverlay').classList.remove('visible');
}

/* ── Dark mode ── */
function applyTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem('theme', theme);
}

function toggleDarkMode() {
    const current = document.documentElement.getAttribute('data-theme');
    applyTheme(current === 'dark' ? 'light' : 'dark');
}

/* ── Init ── */
(function init() {
    // Theme
    const savedTheme = localStorage.getItem('theme') || 'light';
    applyTheme(savedTheme);

    // Sidebar
    applyCollapse();

    // Auto-dismiss alerts
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(el => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(el);
            bsAlert.close();
        });
    }, 4000);
})();

/* ── DataTables default ── */
$(function () {
    if ($('.data-table').length) {
        $('.data-table').DataTable({
            language: { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' },
            responsive: true,
            pageLength: 15,
        });
    }
});
</script>

@yield('extra-js')
</body>
</html>