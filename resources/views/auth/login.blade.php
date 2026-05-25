<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Posyandu Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #0d6efd 0%, #0a4ebf 60%, #083d99 100%);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
        }
        .login-box {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
            padding: 40px 36px;
            width: 100%; max-width: 420px;
        }
        .logo-area { text-align: center; margin-bottom: 28px; }
        .logo-icon {
            width: 68px; height: 68px; border-radius: 18px;
            background: linear-gradient(135deg, #0d6efd, #0a4ebf);
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 1.8rem; color: #fff; margin-bottom: 12px;
            box-shadow: 0 8px 24px rgba(13,110,253,.35);
        }
        .logo-title { font-size: 1.4rem; font-weight: 800; color: #1a1f2e; }
        .logo-sub   { font-size: .8rem; color: #6c757d; }
        .form-control {
            border-radius: 10px; padding: 10px 14px;
            border: 1.5px solid #dee2e6; font-family: 'Nunito', sans-serif;
        }
        .form-control:focus { border-color: #0d6efd; box-shadow: 0 0 0 3px rgba(13,110,253,.15); }
        .input-group-text { border-radius: 10px 0 0 10px; background: #f8f9fa; border: 1.5px solid #dee2e6; }
        .input-group .form-control { border-radius: 0 10px 10px 0; }
        .btn-login {
            background: linear-gradient(135deg, #0d6efd, #0a4ebf);
            border: none; border-radius: 10px; padding: 11px;
            font-weight: 700; font-size: 1rem; letter-spacing: .3px;
            box-shadow: 0 4px 15px rgba(13,110,253,.35);
            transition: transform .15s, box-shadow .15s;
        }
        .btn-login:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(13,110,253,.45); }
        .divider { border-top: 1px solid #f0f0f0; margin: 20px 0; }
        .role-info { background: #f8f9ff; border-radius: 10px; padding: 14px 16px; }
        .role-info .role-row { font-size: .78rem; color: #495057; }
        .role-row + .role-row { margin-top: 4px; }
    </style>
</head>
<body>
<div class="login-box">
    <div class="logo-area">
        <div class="logo-icon"><i class="fas fa-heartbeat"></i></div>
        <div class="logo-title">Posyandu Digital</div>
        <div class="logo-sub">Sistem Informasi Pemantauan Gizi Balita</div>
    </div>

    @if(session('status'))
        <div class="alert alert-success alert-sm py-2 px-3" style="font-size:.85rem;">
            {{ session('status') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger py-2 px-3" style="font-size:.85rem;">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <div class="form-group mb-3">
            <label class="small font-weight-bold text-muted mb-1">Email</label>
            <div class="input-group">
                <div class="input-group-text"><i class="fas fa-envelope text-muted" style="font-size:.85rem;"></i></div>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       placeholder="email@posyandu.id" value="{{ old('email') }}" required autofocus>
            </div>
        </div>

        <div class="form-group mb-3">
            <label class="small font-weight-bold text-muted mb-1">Password</label>
            <div class="input-group">
                <div class="input-group-text"><i class="fas fa-lock text-muted" style="font-size:.85rem;"></i></div>
                <input type="password" name="password" id="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="••••••••" required>
                <div class="input-group-append">
                    <button type="button" class="btn btn-outline-secondary" id="togglePwd"
                            style="border-radius:0 10px 10px 0;border:1.5px solid #dee2e6;border-left:none;">
                        <i class="fas fa-eye" style="font-size:.8rem;"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="form-group d-flex justify-content-between align-items-center mb-4">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" class="custom-control-input" id="remember" name="remember">
                <label class="custom-control-label small" for="remember">Ingat saya</label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-login btn-block text-white">
            <i class="fas fa-sign-in-alt mr-2"></i>Masuk
        </button>
    </form>

    <div class="divider"></div>

    <div class="role-info">
        <div class="small font-weight-bold text-muted mb-2"><i class="fas fa-info-circle mr-1"></i>Akun Demo</div>
        <div class="role-row"><span class="badge badge-danger mr-1">Admin</span> admin@posyandu.id</div>
        <div class="role-row"><span class="badge badge-warning mr-1">Kader</span> kader@posyandu.id</div>
        <div class="role-row"><span class="badge badge-info mr-1">Ortu</span> ortu@posyandu.id</div>
        <div class="role-row text-muted mt-1" style="font-size:.72rem;">Password: <strong>password</strong></div>
    </div>

    <div class="text-center mt-3 text-muted" style="font-size:.72rem;">
        Sistem Informasi Posyandu &copy; {{ date('Y') }} &mdash; Kelompok D
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('#togglePwd').on('click', function() {
        const input = $('#password');
        const icon  = $(this).find('i');
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            input.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });
</script>
</body>
</html>