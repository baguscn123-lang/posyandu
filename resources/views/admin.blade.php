<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | Posyandu</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    {{-- AdminLTE & Bootstrap --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    {{-- DataTables --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

    <style>
        body { font-family: 'Nunito', sans-serif; }
        .brand-link { background-color: #0d6efd !important; }
        .main-sidebar { background-color: #1a1f2e !important; }
        .nav-sidebar .nav-item .nav-link { color: #c4c9d4; }
        .nav-sidebar .nav-item .nav-link.active,
        .nav-sidebar .nav-item .nav-link:hover { background-color: #0d6efd !important; color: #fff; }
        .nav-sidebar .nav-item .nav-link .nav-icon { color: #a3aab7; }
        .nav-sidebar .nav-item .nav-link.active .nav-icon { color: #fff; }
        .main-header { border-bottom: 1px solid #dee2e6; }
        .card { border: none; box-shadow: 0 0 15px rgba(0,0,0,.05); border-radius: 10px; }
        .card-header { border-radius: 10px 10px 0 0 !important; font-weight: 600; }
        .badge-status-normal   { background-color: #198754; }
        .badge-status-berisiko { background-color: #dc3545; }
        .info-box { border-radius: 10px; }
        .table td, .table th { vertical-align: middle; }
        @yield('extra-css-inline')
    </style>

    @yield('extra-css')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    {{-- Navbar --}}
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">
                    <i class="fas fa-user-circle me-1"></i>
                    {{ auth()->user()->name }}
                    <span class="badge badge-info ml-1">{{ auth()->user()->getRoleNames()->first() }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="#">
                        <i class="fas fa-user-cog mr-2"></i> Profil Saya
                    </a>
                    <div class="dropdown-divider"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt mr-2"></i> Keluar
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </nav>

    {{-- Sidebar --}}
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ route('admin.dashboard') }}" class="brand-link px-3">
            <i class="fas fa-heartbeat mr-2 text-white"></i>
            <span class="brand-text font-weight-bold text-white">Posyandu Digital</span>
        </a>

        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=0d6efd&color=fff"
                         class="img-circle elevation-2" alt="User">
                </div>
                <div class="info">
                    <a href="#" class="d-block text-white">{{ auth()->user()->name }}</a>
                </div>
            </div>

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}"
                           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header text-muted" style="font-size:10px;">DATA UTAMA</li>

                    <li class="nav-item">
                        <a href="{{ route('admin.balita.index') }}"
                           class="nav-link {{ request()->routeIs('admin.balita*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-baby"></i>
                            <p>Data Balita</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.pengukuran.index') }}"
                           class="nav-link {{ request()->routeIs('admin.pengukuran*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-weight"></i>
                            <p>Pencatatan Gizi</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.jadwal.index') }}"
                           class="nav-link {{ request()->routeIs('admin.jadwal*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-calendar-alt"></i>
                            <p>Jadwal Posyandu</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.laporan.index') }}"
                           class="nav-link {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-chart-bar"></i>
                            <p>Laporan & Grafik</p>
                        </a>
                    </li>

                    @role('admin')
                    <li class="nav-header text-muted" style="font-size:10px;">PENGATURAN</li>

                    <li class="nav-item">
                        <a href="{{ route('admin.posyandu.index') }}"
                           class="nav-link {{ request()->routeIs('admin.posyandu*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-clinic-medical"></i>
                            <p>Data Posyandu</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.users.index') }}"
                           class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users-cog"></i>
                            <p>Manajemen User</p>
                        </a>
                    </li>
                    @endrole

                </ul>
            </nav>
        </div>
    </aside>

    {{-- Content Wrapper --}}
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0" style="font-size:1.4rem;font-weight:700;">
                            @yield('page-title', 'Dashboard')
                        </h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            @yield('breadcrumb')
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="container-fluid">

                {{-- Alert Success --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                @endif

                {{-- Alert Error --}}
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <footer class="main-footer text-sm">
        <strong>Sistem Informasi Posyandu &copy; {{ date('Y') }}</strong>
        <div class="float-right d-none d-sm-inline-block">Kelompok D</div>
    </footer>

</div>

{{-- Scripts --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
    // Auto-dismiss alerts
    setTimeout(() => $('.alert').fadeOut('slow'), 4000);

    // Init DataTable default
    if ($('.data-table').length) {
        $('.data-table').DataTable({
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
            },
            responsive: true,
            pageLength: 15,
        });
    }
</script>

@yield('extra-js')
</body>
</html>