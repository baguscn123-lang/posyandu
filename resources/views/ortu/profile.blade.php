{{--
    resources/views/ortu/profile.blade.php
    Profil khusus panel orang tua.
    Logika form sama dengan admin/profile.blade.php,
    tapi extend layout ortu dan menampilkan daftar anak.
--}}
@extends('layouts.ortu')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}" style="color:var(--brand2);text-decoration:none;">Dashboard</a></li>
    <li class="breadcrumb-item active">Profil</li>
@endsection

@section('extra-css')
<style>
.form-ctrl {
    background:var(--bg-card2) !important;
    border:1px solid var(--border) !important;
    color:var(--text-h) !important;
    border-radius:10px !important;
    padding:10px 14px !important;
    font-size:13px !important;
    width:100%;
    transition:border-color .2s !important;
}
.form-ctrl:focus {
    outline:none !important;
    border-color:var(--brand) !important;
    box-shadow:0 0 0 3px var(--brand-glow) !important;
}
.form-ctrl::placeholder { color:var(--text-muted) !important; }
.form-ctrl:disabled { opacity:.5; cursor:not-allowed; }
.form-label-custom {
    font-size:11px; font-weight:700; color:var(--text-muted);
    text-transform:uppercase; letter-spacing:.6px;
    display:block; margin-bottom:6px;
}
.form-error { font-size:11.5px; color:var(--red); margin-top:4px; }
</style>
@endsection

@section('content')
<div class="row g-4">

    {{-- ── Kolom kiri ── --}}
    <div class="col-lg-4">

        {{-- Avatar Card --}}
        <div class="card mb-3">
            <div class="card-body text-center" style="padding:28px 20px;">
                <div style="width:88px;height:88px;border-radius:22px;overflow:hidden;background:linear-gradient(135deg,var(--brand),#059669);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;box-shadow:var(--shadow-brand);">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=10b981&color=fff&size=180" alt="" style="width:100%;height:100%;object-fit:cover;">
                </div>
                <div style="font-size:17px;font-weight:800;color:var(--text-h);">{{ $user->name }}</div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:3px;">{{ $user->email }}</div>
                <div class="mt-2"><span class="badge-green">Orang Tua</span></div>

                @if($user->phone)
                <div style="font-size:12px;color:var(--text-muted);margin-top:12px;">
                    <i class="fas fa-phone me-1" style="color:var(--brand2)"></i> {{ $user->phone }}
                </div>
                @endif
            </div>
        </div>

        {{-- Daftar anak --}}
        <div class="card">
            <div class="card-header"><i class="fas fa-baby me-2" style="color:var(--green)"></i>Anak Terdaftar</div>
            <div class="card-body p-0">
                @forelse($balitaList as $b)
                <a href="{{ route('user.balita.show', $b) }}"
                   style="display:flex;align-items:center;gap:10px;padding:12px 16px;border-bottom:1px solid var(--border);text-decoration:none;transition:background .15s;"
                   onmouseover="this.style.background='var(--bg-hover)'"
                   onmouseout="this.style.background=''">
                    <div style="width:34px;height:34px;border-radius:9px;background:{{ $b->jenis_kelamin==='L' ? 'var(--blue-bg)' : 'rgba(232,121,249,0.1)' }};display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;">
                        {{ $b->jenis_kelamin === 'L' ? '👦' : '👧' }}
                    </div>
                    <div>
                        <div style="font-size:13px;font-weight:700;color:var(--text-h);">{{ $b->nama }}</div>
                        <div style="font-size:11px;color:var(--text-muted);">{{ $b->umur_text }} &bull; {{ $b->posyandu->nama ?? '-' }}</div>
                    </div>
                    <i class="fas fa-chevron-right ms-auto" style="font-size:10px;color:var(--text-muted);"></i>
                </a>
                @empty
                <div style="padding:20px;text-align:center;font-size:13px;color:var(--text-muted);">
                    Belum ada data anak
                </div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- ── Kolom kanan ── --}}
    <div class="col-lg-8">

        {{-- Form Data Diri --}}
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-user-edit me-2" style="color:var(--brand2)"></i>Edit Data Diri
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('user.profile.update') }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-custom">Nama Lengkap <span style="color:var(--red)">*</span></label>
                            <input type="text" name="name" class="form-ctrl"
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name') <div class="form-error">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Email</label>
                            <input type="email" class="form-ctrl" value="{{ $user->email }}" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">No. Telepon</label>
                            <input type="text" name="phone" class="form-ctrl"
                                   value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx">
                            @error('phone') <div class="form-error">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label-custom">Alamat</label>
                            <textarea name="address" class="form-ctrl" rows="3">{{ old('address', $user->address) }}</textarea>
                            @error('address') <div class="form-error">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn-brand">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Form Ganti Password --}}
        <div class="card">
            <div class="card-header">
                <i class="fas fa-lock me-2" style="color:var(--yellow)"></i>Ganti Password
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('user.profile.password') }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-custom">Password Saat Ini <span style="color:var(--red)">*</span></label>
                            <div style="position:relative;">
                                <input type="password" name="current_password" id="p1" class="form-ctrl" autocomplete="current-password">
                                <button type="button" onclick="tp('p1','i1')" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-muted);cursor:pointer;">
                                    <i class="fas fa-eye" id="i1"></i>
                                </button>
                            </div>
                            @error('current_password') <div class="form-error">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Password Baru <span style="color:var(--red)">*</span></label>
                            <div style="position:relative;">
                                <input type="password" name="password" id="p2" class="form-ctrl" autocomplete="new-password">
                                <button type="button" onclick="tp('p2','i2')" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-muted);cursor:pointer;">
                                    <i class="fas fa-eye" id="i2"></i>
                                </button>
                            </div>
                            @error('password') <div class="form-error">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-ctrl" autocomplete="new-password">
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" style="background:linear-gradient(135deg,var(--yellow),#d97706);color:#fff;border:none;border-radius:var(--radius-sm);padding:9px 18px;font-size:13px;font-weight:700;cursor:pointer;">
                            <i class="fas fa-key me-2"></i>Perbarui Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection

@section('extra-js')
<script>
function tp(inputId, iconId) {
    const i = document.getElementById(inputId);
    const ic = document.getElementById(iconId);
    i.type = i.type === 'password' ? 'text' : 'password';
    ic.classList.toggle('fa-eye');
    ic.classList.toggle('fa-eye-slash');
}
</script>
@endsection