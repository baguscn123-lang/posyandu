<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Posyandu Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    :root {
        --bg:    #0b0c14;
        --card:  #12131f;
        --card2: #181928;
        --brand: #6366f1;
        --brand2:#818cf8;
        --glow:  rgba(99,102,241,0.3);
        --border:rgba(99,102,241,0.18);
        --th:    #f1f0ff;
        --tp:    #a09ec0;
        --tm:    #5a5880;
        --green: #10b981;
        --red:   #f43f5e;
        --r: 14px; --rl: 20px; --rxl: 26px;
    }
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
    body {
    font-family:'Plus Jakarta Sans',sans-serif;
    background:var(--bg);
    min-height:100vh;
    display:flex;
    align-items:flex-start;
    justify-content:center;
    position:relative;

    overflow-x:hidden;
    overflow-y:auto;

    padding:40px 0;
    }
    .blob { position:fixed; border-radius:50%; filter:blur(80px); pointer-events:none; z-index:0; }
    .blob-1 { width:500px;height:500px; background:rgba(99,102,241,0.12); top:-120px; left:-100px; }
    .blob-2 { width:400px;height:400px; background:rgba(168,85,247,0.10); bottom:-80px; right:-80px; }
    .blob-3 { width:300px;height:300px; background:rgba(45,212,191,0.06); top:50%; left:60%; transform:translate(-50%,-50%); }
    body::before {
        content:''; position:fixed; inset:0; z-index:0;
        background-image:
            linear-gradient(rgba(99,102,241,0.04) 1px, transparent 1px),
            linear-gradient(90deg, rgba(99,102,241,0.04) 1px, transparent 1px);
        background-size:48px 48px;
    }
    .login-wrap { position:relative; z-index:1; width:100%; max-width:440px; padding:16px; }
    .login-wrap {
    position:relative;
    z-index:1;
    width:100%;
    max-width:440px;
    padding:16px;
}
    .brand-header { text-align:center; margin-bottom:32px; }
    .brand-logo {
        width:60px;height:60px;border-radius:18px;margin:0 auto 16px;
        background:linear-gradient(135deg,var(--brand),#a855f7);
        display:flex;align-items:center;justify-content:center;
        font-size:26px;color:#fff;
        box-shadow:0 12px 32px var(--glow);
        animation:logoFloat 3s ease-in-out infinite;
    }
    @keyframes logoFloat{0%,100%{transform:translateY(0)}50%{transform:translateY(-6px)}}
    .brand-name { font-size:22px;font-weight:800;color:var(--th);letter-spacing:-.4px; }
    .brand-sub  { font-size:13px;color:var(--tp);margin-top:4px; }
    .login-card {
        background:var(--card);
        border:1px solid var(--border);
        border-radius:var(--rxl);
        padding:32px 30px;
        box-shadow:0 24px 60px rgba(0,0,0,0.5), 0 0 0 1px rgba(99,102,241,0.08);
        backdrop-filter:blur(20px);
    }
    .card-title { font-size:17px;font-weight:800;color:var(--th);margin-bottom:4px; }
    .card-sub   { font-size:13px;color:var(--tp);margin-bottom:26px; }
    .form-label {
        font-size:11px;font-weight:800;letter-spacing:.6px;text-transform:uppercase;
        color:var(--tm);margin-bottom:7px;display:block;
    }
    .input-wrap { position:relative; }
    .input-icon {
        position:absolute;left:13px;top:50%;transform:translateY(-50%);
        color:var(--tm);font-size:14px;pointer-events:none;transition:color .2s;
    }
    .form-control {
        width:100%;
        background:var(--card2) !important;
        border:1px solid var(--border) !important;
        border-radius:var(--r) !important;
        color:var(--th) !important;
        padding:11px 14px 11px 40px !important;
        font-size:13.5px !important;font-weight:500 !important;
        transition:all .2s !important;font-family:inherit;
    }
    .form-control::placeholder { color:var(--tm) !important; }
    .form-control:focus {
        border-color:var(--brand) !important;
        box-shadow:0 0 0 3px var(--glow) !important;
        background:rgba(30,32,53,0.9) !important;
        outline:none;
    }
    .input-wrap:focus-within .input-icon { color:var(--brand2); }
    .pw-toggle {
        position:absolute;right:12px;top:50%;transform:translateY(-50%);
        color:var(--tm);cursor:pointer;font-size:14px;
        background:none;border:none;padding:0;transition:color .2s;
    }
    .pw-toggle:hover { color:var(--brand2); }
    .form-check-input {
        background-color:var(--card2) !important;border-color:var(--border) !important;border-radius:5px !important;
    }
    .form-check-input:checked {
        background-color:var(--brand) !important;border-color:var(--brand) !important;
    }
    .form-check-label { font-size:13px;color:var(--tp); }
    .btn-login {
        width:100%;padding:12px !important;
        background:linear-gradient(135deg,var(--brand),#a855f7) !important;
        border:none !important;border-radius:var(--r) !important;
        color:#fff !important;font-size:14px !important;font-weight:800 !important;
        font-family:inherit;cursor:pointer;
        box-shadow:0 8px 24px var(--glow);
        transition:all .25s !important;
        display:flex;align-items:center;justify-content:center;gap:8px;
    }
    .btn-login:hover { transform:translateY(-2px);box-shadow:0 12px 30px rgba(99,102,241,0.45) !important; }
    .btn-login:active { transform:translateY(0); }
    .divider { display:flex;align-items:center;gap:12px;margin:22px 0; }
    .divider-line { flex:1;height:1px;background:var(--border); }
    .divider-text { font-size:11.5px;color:var(--tm);font-weight:600; }
    .register-link {
        display:block;text-align:center;
        padding:11px;
        border:1px solid var(--border);
        border-radius:var(--r);
        font-size:13.5px;font-weight:700;color:var(--tp);
        text-decoration:none;transition:all .2s;
    }
    .register-link:hover { background:rgba(99,102,241,0.08);color:var(--brand2);border-color:rgba(99,102,241,0.3); }
    .register-link span { color:var(--brand2); }
    .alert-danger {
        background:rgba(244,63,94,0.1) !important;border:1px solid rgba(244,63,94,0.25) !important;
        border-radius:var(--r) !important;color:var(--red) !important;
        padding:12px 16px !important;font-size:13px !important;
        display:flex;align-items:center;gap:8px;margin-bottom:18px;
    }
    .invalid-feedback { color:var(--red);font-size:11.5px;margin-top:5px;font-weight:600; }
    .footer-note { text-align:center;margin-top:24px;font-size:11.5px;color:var(--tm); }

    /* Success flash */
    .alert-success-top {
        background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.25);
        border-radius:var(--r);color:var(--green);
        padding:12px 16px;font-size:13px;
        display:flex;align-items:center;gap:8px;margin-bottom:18px;
    }

    @media (max-height: 750px) {
    body {
        align-items:flex-start;
    }

    .login-wrap {
        padding-top:30px;
        padding-bottom:30px;
    }
}
    </style>
</head>
<body>

<div class="blob blob-1"></div>
<div class="blob blob-2"></div>
<div class="blob blob-3"></div>

<div class="login-wrap">

    <div class="brand-header">
        <div class="brand-logo"><i class="fas fa-heartbeat"></i></div>
        <div class="brand-name">Posyandu Digital</div>
        <div class="brand-sub">Sistem Informasi Posyandu Terpadu</div>
    </div>

    <div class="login-card">
        <div class="card-title">Selamat Datang 👋</div>
        <div class="card-sub">Masuk ke akun Anda untuk melanjutkan</div>

        @if(session('success'))
        <div class="alert-success-top">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-4">
                <label class="form-label">Email</label>
                <div class="input-wrap">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="nama@email.com"
                           value="{{ old('email') }}" required autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-wrap">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password" id="pwField"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Masukkan password" required>
                    <button type="button" class="pw-toggle" onclick="togglePw()">
                        <i class="fas fa-eye" id="pwIcon"></i>
                    </button>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
                @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" style="font-size:12.5px;color:var(--brand2);font-weight:700;text-decoration:none;">Lupa password?</a>
                @endif
            </div>

            <button type="submit" class="btn-login">
                <i class="fas fa-arrow-right-to-bracket"></i>
                Masuk Sekarang
            </button>
        </form>

        <div class="divider">
            <div class="divider-line"></div>
            <span class="divider-text">BELUM PUNYA AKUN?</span>
            <div class="divider-line"></div>
        </div>
        <a href="{{ route('register') }}" class="register-link">
            Daftar sebagai Orang Tua atau Kader &rarr; <span>Daftar sekarang</span>
        </a>
    </div>

    <div class="footer-note">
        &copy; {{ date('Y') }} Posyandu Digital &mdash; Kelompok D
    </div>

</div>

<script>
function togglePw() {
    const f = document.getElementById('pwField');
    const i = document.getElementById('pwIcon');
    if (f.type === 'password') {
        f.type = 'text';
        i.classList.replace('fa-eye','fa-eye-slash');
    } else {
        f.type = 'password';
        i.classList.replace('fa-eye-slash','fa-eye');
    }
}
</script>
</body>
</html>