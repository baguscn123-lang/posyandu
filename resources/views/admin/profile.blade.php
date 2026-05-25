@extends('layouts.admin')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('extra-css')
<style>
    .profile-cover{
        background: linear-gradient(135deg,#0d6efd,#0a58ca);
        border-radius:20px;
        padding:40px;
        color:white;
        position:relative;
        overflow:hidden;
        box-shadow:0 10px 30px rgba(13,110,253,.25);
    }

    .profile-cover::before{
        content:'';
        position:absolute;
        right:-50px;
        top:-50px;
        width:200px;
        height:200px;
        background:rgba(255,255,255,.08);
        border-radius:50%;
    }

    .profile-avatar{
        width:120px;
        height:120px;
        border-radius:50%;
        border:5px solid rgba(255,255,255,.3);
        object-fit:cover;
        box-shadow:0 10px 25px rgba(0,0,0,.2);
    }

    .modern-card{
        border:none;
        border-radius:18px;
        overflow:hidden;
        box-shadow:0 5px 20px rgba(0,0,0,.06);
        transition:.3s;
    }

    .modern-card:hover{
        transform:translateY(-3px);
        box-shadow:0 10px 30px rgba(0,0,0,.1);
    }

    .glass-card{
        background:rgba(255,255,255,.7);
        backdrop-filter:blur(10px);
        border-radius:18px;
        border:1px solid rgba(255,255,255,.2);
    }

    .info-title{
        font-size:.8rem;
        color:#6c757d;
        margin-bottom:4px;
    }

    .info-value{
        font-weight:700;
        color:#1a1f2e;
    }

    .profile-btn{
        border-radius:12px;
        padding:10px 18px;
        font-weight:600;
    }

    .activity-item{
        display:flex;
        align-items:center;
        padding:14px;
        border-radius:12px;
        background:#f8f9fa;
        margin-bottom:12px;
    }

    .activity-icon{
        width:45px;
        height:45px;
        border-radius:12px;
        display:flex;
        align-items:center;
        justify-content:center;
        color:white;
        margin-right:15px;
    }

</style>
@endsection

@section('content')

<div class="profile-cover mb-4">
    <div class="row align-items-center">

        <div class="col-md-2 text-center">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=ffffff&color=0d6efd&size=200"
                 class="profile-avatar">
        </div>

        <div class="col-md-7">
            <h2 class="font-weight-bold mb-1">
                {{ auth()->user()->name }}
            </h2>

            <p class="mb-2">
                {{ auth()->user()->email }}
            </p>

            <span class="badge badge-light px-3 py-2">
                <i class="fas fa-user-shield mr-1"></i>
                {{ auth()->user()->getRoleNames()->first() }}
            </span>
        </div>

        <div class="col-md-3 text-md-right mt-3 mt-md-0">

            <button class="btn btn-light profile-btn mb-2">
                <i class="fas fa-edit mr-1"></i>
                Edit Profil
            </button>

            <button class="btn btn-outline-light profile-btn">
                <i class="fas fa-key mr-1"></i>
                Ubah Password
            </button>

        </div>

    </div>
</div>

<div class="row">

    {{-- LEFT --}}
    <div class="col-lg-4">

        <div class="card modern-card mb-4">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0 font-weight-bold">
                    <i class="fas fa-user-circle text-primary mr-2"></i>
                    Informasi Profil
                </h5>
            </div>

            <div class="card-body">

                <div class="mb-4">
                    <div class="info-title">Nama Lengkap</div>
                    <div class="info-value">
                        {{ auth()->user()->name }}
                    </div>
                </div>

                <div class="mb-4">
                    <div class="info-title">Email</div>
                    <div class="info-value">
                        {{ auth()->user()->email }}
                    </div>
                </div>

                <div class="mb-4">
                    <div class="info-title">Role</div>
                    <div class="info-value">
                        {{ auth()->user()->getRoleNames()->first() }}
                    </div>
                </div>

                <div class="mb-0">
                    <div class="info-title">Bergabung</div>
                    <div class="info-value">
                        {{ auth()->user()->created_at->format('d F Y') }}
                    </div>
                </div>

            </div>
        </div>

        <div class="card modern-card">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0 font-weight-bold">
                    <i class="fas fa-chart-pie text-success mr-2"></i>
                    Statistik Akun
                </h5>
            </div>

            <div class="card-body">

                <div class="info-box shadow-none bg-primary">
                    <span class="info-box-icon bg-white text-primary">
                        <i class="fas fa-sign-in-alt"></i>
                    </span>

                    <div class="info-box-content">
                        <span class="info-box-text text-white">
                            Login Hari Ini
                        </span>

                        <span class="info-box-number text-white">
                            1 Kali
                        </span>
                    </div>
                </div>

                <div class="info-box shadow-none bg-success">
                    <span class="info-box-icon bg-white text-success">
                        <i class="fas fa-user-check"></i>
                    </span>

                    <div class="info-box-content">
                        <span class="info-box-text text-white">
                            Status Akun
                        </span>

                        <span class="info-box-number text-white">
                            Aktif
                        </span>
                    </div>
                </div>

            </div>
        </div>

    </div>

    {{-- RIGHT --}}
    <div class="col-lg-8">

        <div class="card modern-card mb-4">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0 font-weight-bold">
                    <i class="fas fa-bolt text-warning mr-2"></i>
                    Aktivitas Terbaru
                </h5>
            </div>

            <div class="card-body">

                <div class="activity-item">
                    <div class="activity-icon bg-primary">
                        <i class="fas fa-sign-in-alt"></i>
                    </div>

                    <div>
                        <div class="font-weight-bold">
                            Login ke sistem
                        </div>

                        <small class="text-muted">
                            {{ now()->format('d M Y H:i') }}
                        </small>
                    </div>
                </div>

                <div class="activity-item">
                    <div class="activity-icon bg-success">
                        <i class="fas fa-user-edit"></i>
                    </div>

                    <div>
                        <div class="font-weight-bold">
                            Profil aktif dan berjalan normal
                        </div>

                        <small class="text-muted">
                            Tidak ada aktivitas mencurigakan
                        </small>
                    </div>
                </div>

                <div class="activity-item">
                    <div class="activity-icon bg-danger">
                        <i class="fas fa-shield-alt"></i>
                    </div>

                    <div>
                        <div class="font-weight-bold">
                            Keamanan akun aktif
                        </div>

                        <small class="text-muted">
                            Sistem terlindungi
                        </small>
                    </div>
                </div>

            </div>
        </div>

        <div class="card modern-card glass-card">
            <div class="card-body">

                <h4 class="font-weight-bold mb-3">
                    <i class="fas fa-star text-warning mr-2"></i>
                    Tentang Sistem
                </h4>

                <p class="text-muted mb-0" style="line-height:1.8;">
                    Sistem Informasi Posyandu Digital digunakan untuk membantu
                    pencatatan gizi balita, pemantauan pertumbuhan,
                    pengelolaan data posyandu, serta pelaporan kesehatan
                    secara modern dan terintegrasi.
                </p>

            </div>
        </div>

    </div>

</div>

@endsection