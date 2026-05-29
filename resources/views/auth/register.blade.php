<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun | Posyandu Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    :root {
        --bg:    #0b0c14;
        --card:  #12131f;
        --card2: #181928;
        --card3: #1e2035;
        --brand: #6366f1;
        --brand2:#818cf8;
        --glow:  rgba(99,102,241,0.28);
        --border:rgba(99,102,241,0.18);
        --th:    #f1f0ff;
        --tp:    #a09ec0;
        --tm:    #5a5880;
        --green: #10b981; --green-bg: rgba(16,185,129,0.12); --green-border: rgba(16,185,129,0.3);
        --red:   #f43f5e; --red-bg:   rgba(244,63,94,0.12);  --red-border:   rgba(244,63,94,0.28);
        --r: 14px; --rl: 20px; --rxl: 26px;
    }
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
    body {
        font-family:'Plus Jakarta Sans',sans-serif;
        background:var(--bg);
        min-height:100vh;
        display:flex; align-items:center; justify-content:center;
        position:relative; overflow-x:hidden;
        padding: 24px 16px;
    }
    /* blobs */
    .blob { position:fixed; border-radius:50%; filter:blur(80px); pointer-events:none; z-index:0; }
    .blob-1 { width:500px;height:500px; background:rgba(99,102,241,0.11); top:-120px; left:-100px; }
    .blob-2 { width:400px;height:400px; background:rgba(168,85,247,0.09); bottom:-80px; right:-80px; }
    body::before {
        content:''; position:fixed; inset:0; z-index:0;
        background-image:
            linear-gradient(rgba(99,102,241,0.035) 1px, transparent 1px),
            linear-gradient(90deg, rgba(99,102,241,0.035) 1px, transparent 1px);
        background-size:48px 48px;
    }

    .reg-wrap { position:relative; z-index:1; width:100%; max-width:520px; }

    /* brand */
    .brand-header { text-align:center; margin-bottom:28px; }
    .brand-logo {
        width:56px;height:56px;border-radius:17px;margin:0 auto 14px;
        background:linear-gradient(135deg,var(--brand),#a855f7);
        display:flex;align-items:center;justify-content:center;
        font-size:24px;color:#fff;
        box-shadow:0 10px 28px var(--glow);
        animation:logoFloat 3s ease-in-out infinite;
    }
    @keyframes logoFloat{0%,100%{transform:translateY(0)}50%{transform:translateY(-5px)}}
    .brand-name { font-size:20px;font-weight:800;color:var(--th);letter-spacing:-.3px; }
    .brand-sub  { font-size:12.5px;color:var(--tp);margin-top:3px; }

    /* stepper */
    .stepper {
        display:flex; align-items:center; justify-content:center;
        gap:0; margin-bottom:28px;
    }
    .step-item { display:flex; align-items:center; }
    .step-dot {
        width:32px;height:32px;border-radius:50%;
        display:flex;align-items:center;justify-content:center;
        font-size:12px;font-weight:800;
        border:2px solid var(--border);
        background:var(--card2);
        color:var(--tm);
        transition:all .3s;
        position:relative; z-index:1;
        flex-shrink:0;
    }
    .step-dot.active {
        background:linear-gradient(135deg,var(--brand),#a855f7);
        border-color:var(--brand);
        color:#fff;
        box-shadow:0 0 0 4px rgba(99,102,241,0.2);
    }
    .step-dot.done {
        background:var(--green-bg);
        border-color:var(--green-border);
        color:var(--green);
    }
    .step-label {
        font-size:11px;font-weight:700;color:var(--tm);
        position:absolute;top:36px;left:50%;transform:translateX(-50%);
        white-space:nowrap;
        transition:color .3s;
    }
    .step-item:nth-child(odd) { position:relative; padding-bottom:20px; }
    .step-line {
        flex:1; height:2px; min-width:40px;
        background:var(--border);
        transition:background .3s;
        margin: 0 4px;
    }
    .step-line.done { background:var(--green); }

    /* card */
    .reg-card {
        background:var(--card);
        border:1px solid var(--border);
        border-radius:var(--rxl);
        padding:32px 30px;
        box-shadow:0 24px 60px rgba(0,0,0,0.5), 0 0 0 1px rgba(99,102,241,0.07);
    }
    .card-title { font-size:17px;font-weight:800;color:var(--th);margin-bottom:4px; }
    .card-sub   { font-size:13px;color:var(--tp);margin-bottom:26px; }

    /* role cards */
    .role-grid { display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:24px; }
    .role-card {
        border:2px solid var(--border);
        border-radius:var(--rl);
        padding:22px 16px;
        text-align:center;
        cursor:pointer;
        transition:all .25s;
        background:var(--card2);
        text-decoration:none;
        display:block;
    }
    .role-card:hover {
        border-color:rgba(99,102,241,0.4);
        background:rgba(99,102,241,0.06);
        transform:translateY(-3px);
        box-shadow:0 8px 24px rgba(99,102,241,0.2);
    }
    .role-icon {
        width:54px;height:54px;border-radius:16px;margin:0 auto 12px;
        display:flex;align-items:center;justify-content:center;
        font-size:22px;
    }
    .role-icon.ortu  { background:rgba(56,189,248,0.12);color:#38bdf8; }
    .role-icon.kader { background:rgba(16,185,129,0.12);color:#10b981; }
    .role-name { font-size:15px;font-weight:800;color:var(--th);margin-bottom:4px; }
    .role-desc { font-size:11.5px;color:var(--tp);line-height:1.5; }

    /* form */
    .form-label {
    font-size:11.5px;
    font-weight:700;
    color:#ffffff;
    text-transform:uppercase;
    letter-spacing:.5px;
    margin-bottom:6px;
    }
    .input-wrap { position:relative; }
    .input-icon {
        position:absolute;left:13px;top:50%;transform:translateY(-50%);
        color:var(--tm);font-size:13.5px;pointer-events:none;transition:color .2s;
    }
    .form-control, .form-select {
        width:100%;
        background:var(--card2) !important;
        border:1px solid var(--border) !important;
        border-radius:var(--r) !important;
        color:var(--th) !important;
        padding:11px 14px 11px 40px !important;
        font-size:13.5px !important;font-weight:500 !important;
        transition:all .2s !important;font-family:inherit;
    }
    .form-control.no-icon, .form-select.no-icon { padding-left:14px !important; }
    .form-control::placeholder{
    color:#cbd5e1 !important;
    }
    .form-control:focus, .form-select:focus {
        border-color:var(--brand) !important;
        box-shadow:0 0 0 3px var(--glow) !important;
        background:rgba(30,32,53,0.9) !important;
        outline:none;
    }
    .form-select option { background:var(--card2);color:var(--th); }
    .input-wrap:focus-within .input-icon { color:var(--brand2); }
    .invalid-feedback { color:var(--red);font-size:11.5px;margin-top:5px;font-weight:600;display:block; }
    .is-invalid { border-color:rgba(244,63,94,0.5) !important;box-shadow:0 0 0 3px rgba(244,63,94,0.15) !important; }

    .pw-toggle {
        position:absolute;right:12px;top:50%;transform:translateY(-50%);
        color:var(--tm);cursor:pointer;font-size:14px;
        background:none;border:none;padding:0;transition:color .2s;
    }
    .pw-toggle:hover { color:var(--brand2); }

    /* posyandu pilihan */
    .posyandu-option {
        border:1.5px solid var(--border);border-radius:var(--r);
        padding:13px 14px;cursor:pointer;transition:all .2s;
        display:flex;align-items:center;gap:12px;
    }
    .posyandu-option:hover { border-color:rgba(99,102,241,0.35);background:rgba(99,102,241,0.05); }
    .posyandu-option.selected {
        border-color:var(--brand);background:rgba(99,102,241,0.1);
        box-shadow:0 0 0 3px var(--glow);
    }
    .posyandu-option input[type=radio] { display:none; }
    .radio-dot {
        width:18px;height:18px;border-radius:50%;border:2px solid var(--border);
        display:flex;align-items:center;justify-content:center;flex-shrink:0;
        transition:all .2s;
    }
    .posyandu-option.selected .radio-dot {
        border-color:var(--brand);background:var(--brand);
    }
    .posyandu-option.selected .radio-dot::after {
        content:'';width:7px;height:7px;border-radius:50%;background:#fff;
    }
    .psy-name  { font-size:13.5px;font-weight:700;color:var(--th); }
    .psy-addr  { font-size:11.5px;color:var(--tp);margin-top:2px; }

    /* buttons */
    .btn-primary-reg {
        width:100%;padding:12px !important;
        background:linear-gradient(135deg,var(--brand),#a855f7) !important;
        border:none !important;border-radius:var(--r) !important;
        color:#fff !important;font-size:14px !important;font-weight:800 !important;
        font-family:inherit;cursor:pointer;
        box-shadow:0 8px 24px var(--glow);
        transition:all .25s !important;
        display:flex;align-items:center;justify-content:center;gap:8px;
    }
    .btn-primary-reg:hover { transform:translateY(-2px);box-shadow:0 12px 30px rgba(99,102,241,0.4) !important; }
    .btn-secondary-reg {
        width:100%;padding:11px !important;
        background:transparent !important;
        border:1px solid var(--border) !important;border-radius:var(--r) !important;
        color:var(--tp) !important;font-size:13.5px !important;font-weight:700 !important;
        font-family:inherit;cursor:pointer;
        transition:all .2s !important;
        display:flex;align-items:center;justify-content:center;gap:8px;
    }
    .btn-secondary-reg:hover { background:rgba(255,255,255,0.04) !important;color:var(--th) !important; }

    .alert-danger-reg {
        background:var(--red-bg) !important;border:1px solid var(--red-border) !important;
        border-radius:var(--r) !important;color:var(--red) !important;
        padding:12px 16px !important;font-size:13px !important;
        display:flex;align-items:center;gap:8px;margin-bottom:18px;
    }

    .role-badge {
        display:inline-flex;align-items:center;gap:7px;
        padding:5px 12px;border-radius:99px;font-size:12px;font-weight:700;
        background:rgba(99,102,241,0.15);color:var(--brand2);
        border:1px solid rgba(99,102,241,0.3);
        margin-bottom:20px;
    }

    .back-link {
        display:block;text-align:center;margin-top:18px;
        font-size:12.5px;color:var(--tp);text-decoration:none;font-weight:600;
        transition:color .2s;
    }
    .back-link:hover { color:var(--brand2); }
    .login-link {
        display:block;text-align:center;margin-top:18px;
        font-size:13px;color:var(--tp);font-weight:600;
    }
    .login-link a { color:var(--brand2);text-decoration:none;font-weight:700; }
    .login-link a:hover { text-decoration:underline; }

    .footer-note { text-align:center;margin-top:22px;font-size:11.5px;color:var(--tm); }

    .divider { display:flex;align-items:center;gap:12px;margin:8px 0 20px; }
    .divider-line { flex:1;height:1px;background:var(--border); }
    .divider-text { font-size:11px;color:var(--tm);font-weight:700; }

    .form-check-input {
        background-color:var(--card2) !important;border-color:var(--border) !important;
        border-radius:5px !important;
    }
    .form-check-input:checked {
        background-color:var(--brand) !important;border-color:var(--brand) !important;
    }
    .form-check-label { font-size:13px;color:var(--tp); }
    .form-check-label a { color:var(--brand2);text-decoration:none;font-weight:700; }
    </style>
</head>
<body>

<div class="blob blob-1"></div>
<div class="blob blob-2"></div>

<div class="reg-wrap">

    {{-- Brand Header --}}
    <div class="brand-header">
        <div class="brand-logo"><i class="fas fa-heartbeat"></i></div>
        <div class="brand-name">Posyandu Digital</div>
        <div class="brand-sub">Buat akun baru untuk melanjutkan</div>
    </div>

    {{-- Stepper --}}
    <div class="stepper">
        <div class="step-item">
            <div class="step-dot {{ $step >= 1 ? ($step > 1 ? 'done' : 'active') : '' }}" id="dot1">
                @if($step > 1)
                    <i class="fas fa-check" style="font-size:11px;"></i>
                @else
                    1
                @endif
                <span class="step-label" style="color: {{ $step >= 1 ? ($step > 1 ? 'var(--green)' : 'var(--brand2)') : 'var(--tm)' }}">Pilih Peran</span>
            </div>
        </div>
        <div class="step-line {{ $step > 1 ? 'done' : '' }}"></div>
        <div class="step-item">
            <div class="step-dot {{ $step >= 2 ? ($step > 2 ? 'done' : 'active') : '' }}" id="dot2">
                @if($step > 2)
                    <i class="fas fa-check" style="font-size:11px;"></i>
                @else
                    2
                @endif
                <span class="step-label" style="color: {{ $step >= 2 ? ($step > 2 ? 'var(--green)' : 'var(--brand2)') : 'var(--tm)' }}">Data Diri</span>
            </div>
        </div>
        <div class="step-line {{ $step > 2 ? 'done' : '' }}"></div>
        <div class="step-item">
            <div class="step-dot {{ $step >= 3 ? 'active' : '' }}" id="dot3">
                3
                <span class="step-label" style="color: {{ $step >= 3 ? 'var(--brand2)' : 'var(--tm)' }}">Selesai</span>
            </div>
        </div>
    </div>

    <div class="reg-card">

        {{-- Global error --}}
        @if($errors->has('email') && $step == 2)
        {{-- handled inline --}}
        @elseif($errors->any() && $step == 1)
        <div class="alert-danger-reg">
            <i class="fas fa-exclamation-circle"></i>
            {{ $errors->first() }}
        </div>
        @endif

        {{-- ══════════════════════════════ STEP 1 ══════════════════════════════ --}}
        @if($step == 1)

        <div class="card-title">Pilih Peran Anda</div>
        <div class="card-sub">Pilih sesuai peran Anda dalam sistem Posyandu</div>

        <form method="POST" action="{{ route('register.step2') }}">
            @csrf
            <div class="role-grid">
                <button type="submit" name="role" value="ortu" class="role-card">
                    <div class="role-icon ortu"><i class="fas fa-user-friends"></i></div>
                    <div class="role-name">Orang Tua</div>
                    <div class="role-desc">Pantau tumbuh kembang dan riwayat gizi anak Anda</div>
                </button>
                <button type="submit" name="role" value="kader" class="role-card">
                    <div class="role-icon kader"><i class="fas fa-user-nurse"></i></div>
                    <div class="role-name">Kader</div>
                    <div class="role-desc">Catat pengukuran dan kelola data balita di posyandu</div>
                </button>
            </div>
        </form>

        <div class="divider">
            <div class="divider-line"></div>
            <span class="divider-text">SUDAH PUNYA AKUN?</span>
            <div class="divider-line"></div>
        </div>
        <a href="{{ route('login') }}" class="btn-secondary-reg">
            <i class="fas fa-arrow-right-to-bracket"></i>
            Masuk Sekarang
        </a>

        {{-- ══════════════════════════════ STEP 2 ══════════════════════════════ --}}
        @elseif($step == 2)

        @php $isKader = $role === 'kader'; @endphp

        <div class="role-badge">
            <i class="fas {{ $isKader ? 'fa-user-nurse' : 'fa-user-friends' }}"></i>
            Mendaftar sebagai {{ $isKader ? 'Kader' : 'Orang Tua' }}
        </div>

        <div class="card-title">Lengkapi Data Diri</div>
        <div class="card-sub">Isi informasi akun Anda dengan benar</div>

        @if($errors->any())
        <div class="alert-danger-reg">
            <i class="fas fa-exclamation-circle"></i>
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <input type="hidden" name="role" value="{{ $role }}">

            {{-- Nama Lengkap --}}
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <div class="input-wrap">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Masukkan nama lengkap"
                           value="{{ old('name') }}" required autofocus>
                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

            {{-- Email --}}
            <div class="mb-3">
                <label class="form-label">Email</label>
                <div class="input-wrap">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="nama@email.com"
                           value="{{ old('email') }}" required>
                    @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

            {{-- No. HP --}}
            <div class="mb-3">
                <label class="form-label">Nomor HP</label>
                <div class="input-wrap">
                    <i class="fas fa-phone input-icon"></i>
                    <input type="tel" name="phone"
                           class="form-control @error('phone') is-invalid @enderror"
                           placeholder="08xxxxxxxxxx"
                           value="{{ old('phone') }}">
                    @error('phone')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

            {{-- Alamat --}}
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <div class="input-wrap">
                    <i class="fas fa-map-marker-alt input-icon" style="top:16px;transform:none;"></i>
                    <textarea name="address" rows="2"
                              class="form-control @error('address') is-invalid @enderror"
                              placeholder="Jl. Contoh No. 1, Kelurahan, Kecamatan"
                              style="padding-top:11px !important;">{{ old('address') }}</textarea>
                    @error('address')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

            {{-- Pilih Posyandu (khusus Kader) --}}
            @if($isKader)
            <div class="mb-3">
                <label class="form-label">Pilih Posyandu</label>
                @error('posyandu_id')
                <span class="invalid-feedback d-block mb-2">{{ $message }}</span>
                @enderror
                <div style="display:flex;flex-direction:column;gap:8px;max-height:200px;overflow-y:auto;padding-right:4px;">
                    @forelse($posyandus as $p)
                    <label class="posyandu-option {{ old('posyandu_id') == $p->id ? 'selected' : '' }}" id="psy-{{ $p->id }}">
                        <input type="radio" name="posyandu_id" value="{{ $p->id }}"
                               {{ old('posyandu_id') == $p->id ? 'checked' : '' }}
                               onchange="selectPosyandu({{ $p->id }})">
                        <div class="radio-dot"></div>
                        <div>
                            <div class="psy-name">{{ $p->nama }}</div>
                            <div class="psy-addr"><i class="fas fa-map-marker-alt" style="font-size:10px;margin-right:3px;"></i>{{ $p->kecamatan }}, {{ $p->kota }}</div>
                        </div>
                    </label>
                    @empty
                    <div style="text-align:center;color:var(--tm);font-size:13px;padding:16px;">
                        <i class="fas fa-clinic-medical" style="font-size:20px;display:block;margin-bottom:6px;"></i>
                        Belum ada posyandu terdaftar
                    </div>
                    @endforelse
                </div>
            </div>
            @endif

            {{-- Password --}}
            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-wrap">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password" id="pw1"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Minimal 8 karakter" required>
                    <button type="button" class="pw-toggle" onclick="togglePw('pw1','pwIcon1')">
                        <i class="fas fa-eye" id="pwIcon1"></i>
                    </button>
                    @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

            {{-- Konfirmasi Password --}}
            <div class="mb-4">
                <label class="form-label">Konfirmasi Password</label>
                <div class="input-wrap">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password_confirmation" id="pw2"
                           class="form-control"
                           placeholder="Ulangi password" required>
                    <button type="button" class="pw-toggle" onclick="togglePw('pw2','pwIcon2')">
                        <i class="fas fa-eye" id="pwIcon2"></i>
                    </button>
                </div>
            </div>

            {{-- Syarat --}}
            <div class="mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="agree" required>
                    <label class="form-check-label" for="agree">
                        Saya menyetujui <a href="#">syarat &amp; ketentuan</a> penggunaan layanan
                    </label>
                </div>
            </div>

            <button type="submit" class="btn-primary-reg">
                <i class="fas fa-user-plus"></i>
                Buat Akun Sekarang
            </button>
        </form>

        <a href="{{ route('register') }}" class="back-link">
            <i class="fas fa-arrow-left" style="font-size:11px;margin-right:4px;"></i>
            Kembali pilih peran
        </a>

        @endif

    </div>

    <div class="login-link">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
    </div>

    <div class="footer-note">
        &copy; {{ date('Y') }} Posyandu Digital &mdash; Kelompok D
    </div>

</div>

<script>
function togglePw(id, iconId) {
    const f = document.getElementById(id);
    const i = document.getElementById(iconId);
    if (f.type === 'password') {
        f.type = 'text';
        i.classList.replace('fa-eye','fa-eye-slash');
    } else {
        f.type = 'password';
        i.classList.replace('fa-eye-slash','fa-eye');
    }
}

function selectPosyandu(id) {
    document.querySelectorAll('.posyandu-option').forEach(el => el.classList.remove('selected'));
    const el = document.getElementById('psy-' + id);
    if (el) el.classList.add('selected');
}
</script>
</body>
</html>