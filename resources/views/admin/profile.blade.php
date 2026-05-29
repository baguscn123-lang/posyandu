@php $isOrtu = auth()->user()->isOrtu(); @endphp
@extends($isOrtu ? 'layouts.ortu' : 'layouts.admin')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('breadcrumb')
    <li class="breadcrumb-item active">Profil</li>
@endsection

@section('extra-css')
<style>
/* ── Upload Avatar ── */
.avatar-upload-wrap {
    position: relative;
    width: 108px; height: 108px;
    margin: 0 auto;
    cursor: pointer;
}
.avatar-upload-wrap img,
.avatar-upload-wrap .avatar-initials {
    width: 108px; height: 108px;
    border-radius: 28px;
    object-fit: cover;
    display: block;
    border: 2.5px solid var(--border);
    transition: filter .25s;
}
.avatar-upload-wrap .avatar-initials {
    background: linear-gradient(135deg, var(--brand), var(--brand2));
    display: flex; align-items: center; justify-content: center;
    font-size: 36px; font-weight: 800; color: #fff;
    letter-spacing: -1px;
}
.avatar-upload-overlay {
    position: absolute; inset: 0;
    border-radius: 28px;
    background: rgba(0,0,0,0.55);
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    opacity: 0; transition: opacity .22s;
    gap: 4px;
}
.avatar-upload-overlay i  { font-size: 18px; color: #fff; }
.avatar-upload-overlay span { font-size: 10px; color: rgba(255,255,255,.8); font-weight: 700; letter-spacing: .4px; }
.avatar-upload-wrap:hover .avatar-upload-overlay { opacity: 1; }
.avatar-upload-wrap:hover img,
.avatar-upload-wrap:hover .avatar-initials { filter: brightness(0.55); }
.avatar-badge {
    position: absolute; bottom: -6px; right: -6px;
    width: 28px; height: 28px; border-radius: 8px;
    background: var(--brand);
    display: flex; align-items: center; justify-content: center;
    border: 2px solid var(--bg-card);
    box-shadow: 0 2px 8px rgba(0,0,0,.4);
    cursor: pointer; transition: transform .18s;
}
.avatar-badge:hover { transform: scale(1.12); }
.avatar-badge i { font-size: 11px; color: #fff; }

/* ── Stat pill ── */
.profile-stat {
    display: flex; flex-direction: column; align-items: center; gap: 2px;
    padding: 12px 20px;
    background: var(--bg-card2);
    border: 1px solid var(--border);
    border-radius: 14px;
    flex: 1; min-width: 80px;
    transition: border-color .2s;
}
.profile-stat:hover { border-color: var(--brand); }
.profile-stat .ps-val { font-size: 22px; font-weight: 800; color: var(--text-h); line-height: 1; }
.profile-stat .ps-lbl { font-size: 10px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: .6px; margin-top: 2px; }

/* ── Form Controls ── */
.fc-group { display: flex; flex-direction: column; gap: 6px; }
.fc-label {
    font-size: 11px; font-weight: 800;
    color: var(--text-muted);
    text-transform: uppercase; letter-spacing: .7px;
}
.fc-label span { color: var(--red); margin-left: 2px; }
.fc {
    background: var(--bg-card2);
    border: 1.5px solid var(--border);
    color: var(--text-h);
    border-radius: 12px;
    padding: 11px 14px;
    font-size: 13.5px;
    font-family: inherit;
    width: 100%;
    transition: border-color .18s, box-shadow .18s;
}
.fc:focus {
    outline: none;
    border-color: var(--brand);
    box-shadow: 0 0 0 3px var(--brand-glow);
}
.fc::placeholder { color: var(--text-muted); }
.fc:disabled { opacity: .45; cursor: not-allowed; background: rgba(255,255,255,.02); }
textarea.fc { resize: vertical; min-height: 88px; }
.fc-error { font-size: 11.5px; color: var(--red); display: flex; align-items: center; gap: 5px; }
.fc-hint  { font-size: 11px; color: var(--text-muted); }

/* ── Password toggle ── */
.pw-wrap { position: relative; }
.pw-toggle {
    position: absolute; right: 13px; top: 50%; transform: translateY(-50%);
    background: none; border: none; color: var(--text-muted); cursor: pointer;
    font-size: 13px; padding: 4px; transition: color .15s;
}
.pw-toggle:hover { color: var(--text-h); }

/* ── Section heading ── */
.sect-head {
    display: flex; align-items: center; gap: 10px;
    padding-bottom: 14px;
    margin-bottom: 20px;
    border-bottom: 1px solid var(--border);
}
.sect-head-icon {
    width: 34px; height: 34px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; flex-shrink: 0;
}
.sect-head-title  { font-size: 14px; font-weight: 800; color: var(--text-h); }
.sect-head-sub    { font-size: 11.5px; color: var(--text-muted); margin-top: 1px; }

/* ── Buttons ── */
.btn-save {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 10px 22px;
    background: linear-gradient(135deg, var(--brand), var(--brand2));
    color: #fff; border: none; border-radius: 11px;
    font-size: 13px; font-weight: 700; cursor: pointer;
    transition: opacity .18s, transform .18s, box-shadow .18s;
    box-shadow: 0 4px 16px var(--brand-glow);
}
.btn-save:hover { opacity: .9; transform: translateY(-1px); box-shadow: 0 6px 22px var(--brand-glow); }

.btn-pw {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 10px 22px;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: #fff; border: none; border-radius: 11px;
    font-size: 13px; font-weight: 700; cursor: pointer;
    transition: opacity .18s, transform .18s;
    box-shadow: 0 4px 16px rgba(245,158,11,.25);
}
.btn-pw:hover { opacity: .9; transform: translateY(-1px); }

/* ── Activity / Info item ── */
.info-row {
    display: flex; align-items: center; gap: 12px;
    padding: 11px 0;
    border-bottom: 1px solid rgba(99,102,241,.06);
    font-size: 13px;
}
.info-row:last-child { border-bottom: none; padding-bottom: 0; }
.info-row-icon {
    width: 30px; height: 30px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; flex-shrink: 0;
}
.info-row-label { color: var(--text-muted); font-size: 11px; margin-top: 1px; }
.info-row-val   { color: var(--text-h); font-weight: 600; font-size: 13px; }

/* ── Card glow top border ── */
.card-accent-top { border-top: 2px solid var(--brand) !important; }

/* ── Progress strength bar ── */
.pw-strength { height: 4px; border-radius: 4px; background: var(--bg-card2); margin-top: 6px; overflow: hidden; }
.pw-strength-fill { height: 100%; border-radius: 4px; width: 0%; transition: width .3s, background .3s; }
</style>
@endsection

@section('content')

<div class="row g-4">

    {{-- ══════════════════════════════════
         KOLOM KIRI — Identitas & Ringkasan
         ══════════════════════════════════ --}}
    <div class="col-xl-4 col-lg-5">

        {{-- ── Avatar Card ── --}}
        <div class="card card-accent-top mb-3" style="overflow:visible;">
            <div class="card-body" style="padding:28px 22px 24px;">

                {{-- Upload area --}}
                <form method="POST"
                      action="{{ $isOrtu ? route('user.profile.avatar') : route('admin.profile.avatar') }}"
                      enctype="multipart/form-data" id="avatarForm">
                    @csrf @method('POST')
                    <input type="file" id="avatarInput" name="avatar" accept="image/*" style="display:none">

                    <div class="avatar-upload-wrap" onclick="document.getElementById('avatarInput').click()">
                        @if(auth()->user()->avatar)
                            <img src="{{ Storage::url(auth()->user()->avatar) }}" alt="Avatar" id="avatarPreview">
                        @else
                            <div class="avatar-initials" id="avatarInitials">{{ auth()->user()->initials }}</div>
                        @endif
                        <div class="avatar-upload-overlay">
                            <i class="fas fa-camera"></i>
                            <span>Ubah Foto</span>
                        </div>
                        <div class="avatar-badge" onclick="event.stopPropagation(); document.getElementById('avatarInput').click()">
                            <i class="fas fa-camera"></i>
                        </div>
                    </div>
                </form>

                {{-- Nama & Role --}}
                <div class="text-center mt-4">
                    <div style="font-size:18px;font-weight:800;color:var(--text-h);letter-spacing:-.3px;">
                        {{ auth()->user()->name }}
                    </div>
                    <div style="font-size:12px;color:var(--text-muted);margin-top:3px;">
                        {{ auth()->user()->email }}
                    </div>
                    <div class="mt-2 d-flex justify-content-center gap-2 flex-wrap">
                        @php
                            $role = auth()->user()->getRoleNames()->first();
                            [$cls, $lbl] = match($role) {
                                'admin' => ['badge-purple', 'Administrator'],
                                'kader' => ['badge-blue',   'Kader Posyandu'],
                                'ortu'  => ['badge-green',  'Orang Tua'],
                                default => ['badge-yellow',  ucfirst($role)],
                            };
                        @endphp
                        <span class="{{ $cls }}">{{ $lbl }}</span>
                        @if(auth()->user()->status === 'active')
                            <span class="badge-green" style="font-size:10px;">● Aktif</span>
                        @endif
                    </div>
                </div>

                {{-- Stat pills --}}
                <div class="d-flex gap-2 mt-4">
                    @if($isOrtu)
                        <div class="profile-stat">
                            <span class="ps-val">{{ auth()->user()->balitaOrtu()->where('status','active')->count() }}</span>
                            <span class="ps-lbl">Anak</span>
                        </div>
                        <div class="profile-stat">
                            <span class="ps-val">
                                {{ \App\Models\Pengukuran::whereIn('balita_id', auth()->user()->balitaOrtu->pluck('id'))->count() }}
                            </span>
                            <span class="ps-lbl">Pengukuran</span>
                        </div>
                    @elseif(auth()->user()->isKader())
                        <div class="profile-stat">
                            <span class="ps-val">{{ auth()->user()->posyanduAktif()->count() }}</span>
                            <span class="ps-lbl">Posyandu</span>
                        </div>
                        <div class="profile-stat">
                            <span class="ps-val">{{ auth()->user()->pengukuran()->count() }}</span>
                            <span class="ps-lbl">Pencatatan</span>
                        </div>
                    @else
                        <div class="profile-stat">
                            <span class="ps-val">{{ \App\Models\User::count() }}</span>
                            <span class="ps-lbl">Total User</span>
                        </div>
                        <div class="profile-stat">
                            <span class="ps-val">{{ \App\Models\Posyandu::where('status','active')->count() }}</span>
                            <span class="ps-lbl">Posyandu</span>
                        </div>
                    @endif
                </div>

                {{-- Bergabung & terakhir aktif --}}
                <div class="mt-4">
                    <div class="info-row">
                        <div class="info-row-icon" style="background:var(--blue-bg);color:var(--blue);">
                            <i class="fas fa-calendar-plus"></i>
                        </div>
                        <div>
                            <div class="info-row-val">{{ auth()->user()->created_at->format('d M Y') }}</div>
                            <div class="info-row-label">Bergabung sejak</div>
                        </div>
                    </div>
                    @if(auth()->user()->phone)
                    <div class="info-row">
                        <div class="info-row-icon" style="background:var(--green-bg);color:var(--green);">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <div class="info-row-val">{{ auth()->user()->phone }}</div>
                            <div class="info-row-label">No. Telepon</div>
                        </div>
                    </div>
                    @endif
                    @if(auth()->user()->address)
                    <div class="info-row">
                        <div class="info-row-icon" style="background:var(--red-bg);color:var(--red);">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div class="info-row-val" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:180px;">{{ auth()->user()->address }}</div>
                            <div class="info-row-label">Alamat</div>
                        </div>
                    </div>
                    @endif
                </div>

            </div>
        </div>

        {{-- ── Kader: posyandu ── --}}
        @if(auth()->user()->isKader())
        <div class="card mb-3">
            <div class="card-header" style="padding:14px 18px;">
                <div class="sect-head" style="margin-bottom:0;padding-bottom:0;border:none;">
                    <div class="sect-head-icon" style="background:var(--blue-bg);color:var(--blue);">
                        <i class="fas fa-clinic-medical"></i>
                    </div>
                    <div>
                        <div class="sect-head-title">Posyandu Ditugaskan</div>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                @forelse(auth()->user()->posyanduAktif as $ps)
                <div class="d-flex align-items-center gap-3 p-3" style="border-bottom:1px solid var(--border);">
                    <div style="width:38px;height:38px;border-radius:10px;background:var(--blue-bg);display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0;color:var(--blue);">
                        <i class="fas fa-hospital-alt"></i>
                    </div>
                    <div>
                        <div style="font-size:13px;font-weight:700;color:var(--text-h);">{{ $ps->nama }}</div>
                        <div style="font-size:11px;color:var(--text-muted);">{{ $ps->kecamatan }}, {{ $ps->kota }}</div>
                    </div>
                    <span class="badge-green ms-auto" style="font-size:10px;">Aktif</span>
                </div>
                @empty
                <div style="padding:20px;text-align:center;font-size:13px;color:var(--text-muted);">
                    Belum ditugaskan ke posyandu
                </div>
                @endforelse
            </div>
        </div>
        @endif

        {{-- ── Ortu: daftar anak ── --}}
        @if($isOrtu)
        <div class="card">
            <div class="card-header" style="padding:14px 18px;">
                <div class="sect-head" style="margin-bottom:0;padding-bottom:0;border:none;">
                    <div class="sect-head-icon" style="background:var(--green-bg);color:var(--green);">
                        <i class="fas fa-baby"></i>
                    </div>
                    <div>
                        <div class="sect-head-title">Anak Terdaftar</div>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                @forelse(auth()->user()->balitaOrtu()->where('status','active')->with('posyandu')->get() as $b)
                <a href="{{ route('user.balita.show', $b) }}"
                   style="display:flex;align-items:center;gap:12px;padding:12px 16px;border-bottom:1px solid var(--border);text-decoration:none;transition:background .15s;"
                   onmouseover="this.style.background='var(--bg-hover)'"
                   onmouseout="this.style.background=''">
                    <div style="width:38px;height:38px;border-radius:10px;background:{{ $b->jenis_kelamin==='L' ? 'var(--blue-bg)' : 'rgba(232,121,249,0.12)' }};display:flex;align-items:center;justify-content:center;font-size:17px;flex-shrink:0;">
                        {{ $b->jenis_kelamin === 'L' ? '👦' : '👧' }}
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:13px;font-weight:700;color:var(--text-h);">{{ $b->nama }}</div>
                        <div style="font-size:11px;color:var(--text-muted);">{{ $b->umur_text }} · {{ $b->posyandu->nama ?? '-' }}</div>
                    </div>
                    <i class="fas fa-chevron-right" style="font-size:10px;color:var(--text-muted);flex-shrink:0;"></i>
                </a>
                @empty
                <div style="padding:20px;text-align:center;font-size:13px;color:var(--text-muted);">Belum ada data anak</div>
                @endforelse
            </div>
        </div>
        @endif

    </div>

    {{-- ══════════════════════════════════
         KOLOM KANAN — Form Edit
         ══════════════════════════════════ --}}
    <div class="col-xl-8 col-lg-7">

        {{-- Flash --}}
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        {{-- ── Form Data Diri ── --}}
        <div class="card mb-4">
            <div class="card-body" style="padding:24px 26px;">

                <div class="sect-head">
                    <div class="sect-head-icon" style="background:var(--brand-glow);color:var(--brand2);">
                        <i class="fas fa-user-edit"></i>
                    </div>
                    <div>
                        <div class="sect-head-title">Informasi Pribadi</div>
                        <div class="sect-head-sub">Perbarui nama, telepon, dan alamat Anda</div>
                    </div>
                </div>

                <form method="POST"
                      action="{{ $isOrtu ? route('user.profile.update') : route('admin.profile.update') }}">
                    @csrf @method('PUT')

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="fc-group">
                                <label class="fc-label">Nama Lengkap <span>*</span></label>
                                <input type="text" name="name" class="fc"
                                       value="{{ old('name', auth()->user()->name) }}"
                                       placeholder="Nama lengkap" required>
                                @error('name')<div class="fc-error"><i class="fas fa-exclamation-circle"></i>{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="fc-group">
                                <label class="fc-label">Email</label>
                                <div style="position:relative;">
                                    <input type="email" class="fc" value="{{ auth()->user()->email }}" disabled>
                                    <span style="position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:11px;color:var(--text-muted);background:var(--bg-card2);padding:2px 6px;border-radius:6px;border:1px solid var(--border);">
                                        Terkunci
                                    </span>
                                </div>
                                <span class="fc-hint">Email tidak dapat diubah</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="fc-group">
                                <label class="fc-label">No. Telepon</label>
                                <div style="position:relative;">
                                    <span style="position:absolute;left:13px;top:50%;transform:translateY(-50%);font-size:13px;color:var(--text-muted);">
                                        <i class="fas fa-phone-alt"></i>
                                    </span>
                                    <input type="text" name="phone" class="fc" style="padding-left:36px;"
                                           value="{{ old('phone', auth()->user()->phone) }}"
                                           placeholder="08xxxxxxxxxx">
                                </div>
                                @error('phone')<div class="fc-error"><i class="fas fa-exclamation-circle"></i>{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="fc-group">
                                <label class="fc-label">Alamat Lengkap</label>
                                <textarea name="address" class="fc"
                                          placeholder="Jl. ... No. ..., Kelurahan, Kecamatan, Kota">{{ old('address', auth()->user()->address) }}</textarea>
                                @error('address')<div class="fc-error"><i class="fas fa-exclamation-circle"></i>{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3 mt-4 pt-2" style="border-top:1px solid var(--border);">
                        <button type="submit" class="btn-save">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                        <span style="font-size:12px;color:var(--text-muted);">
                            Terakhir diperbarui: {{ auth()->user()->updated_at->diffForHumans() }}
                        </span>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── Form Ganti Password ── --}}
        <div class="card">
            <div class="card-body" style="padding:24px 26px;">

                <div class="sect-head">
                    <div class="sect-head-icon" style="background:var(--yellow-bg);color:var(--yellow);">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div>
                        <div class="sect-head-title">Keamanan Akun</div>
                        <div class="sect-head-sub">Ubah password untuk menjaga keamanan akun Anda</div>
                    </div>
                </div>

                <form method="POST"
                      action="{{ $isOrtu ? route('user.profile.password') : route('admin.profile.password') }}">
                    @csrf @method('PUT')

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="fc-group">
                                <label class="fc-label">Password Saat Ini <span>*</span></label>
                                <div class="pw-wrap">
                                    <input type="password" name="current_password" id="pwCur" class="fc"
                                           placeholder="Password lama" autocomplete="current-password">
                                    <button type="button" class="pw-toggle" onclick="togglePw('pwCur','icCur')">
                                        <i class="fas fa-eye" id="icCur"></i>
                                    </button>
                                </div>
                                @error('current_password')
                                <div class="fc-error"><i class="fas fa-exclamation-circle"></i>{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="fc-group">
                                <label class="fc-label">Password Baru <span>*</span></label>
                                <div class="pw-wrap">
                                    <input type="password" name="password" id="pwNew" class="fc"
                                           placeholder="Min. 8 karakter" autocomplete="new-password"
                                           oninput="calcStrength(this.value)">
                                    <button type="button" class="pw-toggle" onclick="togglePw('pwNew','icNew')">
                                        <i class="fas fa-eye" id="icNew"></i>
                                    </button>
                                </div>
                                {{-- Strength bar --}}
                                <div class="pw-strength">
                                    <div class="pw-strength-fill" id="strengthFill"></div>
                                </div>
                                <span class="fc-hint" id="strengthLabel"></span>
                                @error('password')<div class="fc-error"><i class="fas fa-exclamation-circle"></i>{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="fc-group">
                                <label class="fc-label">Konfirmasi Password Baru <span>*</span></label>
                                <div class="pw-wrap">
                                    <input type="password" name="password_confirmation" id="pwConf" class="fc"
                                           placeholder="Ulangi password baru" autocomplete="new-password">
                                    <button type="button" class="pw-toggle" onclick="togglePw('pwConf','icConf')">
                                        <i class="fas fa-eye" id="icConf"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Tips --}}
                    <div style="margin-top:16px;background:var(--bg-card2);border:1px solid var(--border);border-radius:12px;padding:12px 16px;">
                        <div style="font-size:11px;font-weight:800;color:var(--text-muted);text-transform:uppercase;letter-spacing:.6px;margin-bottom:8px;">Tips Password Kuat</div>
                        <div class="d-flex flex-wrap gap-2">
                            <span id="tip1" style="font-size:11px;padding:3px 9px;border-radius:20px;border:1px solid var(--border);color:var(--text-muted);transition:all .2s;">
                                <i class="fas fa-circle me-1" style="font-size:6px;"></i> 8+ karakter
                            </span>
                            <span id="tip2" style="font-size:11px;padding:3px 9px;border-radius:20px;border:1px solid var(--border);color:var(--text-muted);transition:all .2s;">
                                <i class="fas fa-circle me-1" style="font-size:6px;"></i> Huruf besar
                            </span>
                            <span id="tip3" style="font-size:11px;padding:3px 9px;border-radius:20px;border:1px solid var(--border);color:var(--text-muted);transition:all .2s;">
                                <i class="fas fa-circle me-1" style="font-size:6px;"></i> Angka
                            </span>
                            <span id="tip4" style="font-size:11px;padding:3px 9px;border-radius:20px;border:1px solid var(--border);color:var(--text-muted);transition:all .2s;">
                                <i class="fas fa-circle me-1" style="font-size:6px;"></i> Simbol
                            </span>
                        </div>
                    </div>

                    <div class="mt-4 pt-2" style="border-top:1px solid var(--border);">
                        <button type="submit" class="btn-pw">
                            <i class="fas fa-key"></i> Perbarui Password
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
// ── Toggle password visibility ──
function togglePw(inputId, iconId) {
    const inp = document.getElementById(inputId);
    const ico = document.getElementById(iconId);
    inp.type = inp.type === 'password' ? 'text' : 'password';
    ico.classList.toggle('fa-eye');
    ico.classList.toggle('fa-eye-slash');
}

// ── Password strength meter ──
function calcStrength(val) {
    let score = 0;
    const checks = {
        tip1: val.length >= 8,
        tip2: /[A-Z]/.test(val),
        tip3: /[0-9]/.test(val),
        tip4: /[^A-Za-z0-9]/.test(val),
    };
    Object.entries(checks).forEach(([id, pass]) => {
        const el = document.getElementById(id);
        if (pass) {
            el.style.borderColor = 'var(--green)';
            el.style.color       = 'var(--green)';
            el.style.background  = 'var(--green-bg)';
            score++;
        } else {
            el.style.borderColor = 'var(--border)';
            el.style.color       = 'var(--text-muted)';
            el.style.background  = '';
        }
    });

    const fill  = document.getElementById('strengthFill');
    const label = document.getElementById('strengthLabel');
    const levels = [
        { w: '0%',   bg: '',                     txt: '' },
        { w: '25%',  bg: 'var(--red)',            txt: 'Sangat Lemah' },
        { w: '50%',  bg: 'var(--yellow)',         txt: 'Lemah' },
        { w: '75%',  bg: '#60a5fa',               txt: 'Cukup' },
        { w: '100%', bg: 'var(--green)',          txt: 'Kuat 💪' },
    ];
    const lv = val.length === 0 ? 0 : Math.max(1, score);
    fill.style.width      = levels[lv].w;
    fill.style.background = levels[lv].bg;
    label.textContent     = levels[lv].txt;
    label.style.color     = levels[lv].bg;
}

// ── Avatar preview & auto-submit ──
document.getElementById('avatarInput').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;

    // Validasi client-side
    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran foto maksimal 2MB.');
        return;
    }

    const reader = new FileReader();
    reader.onload = e => {
        // Tampilkan preview
        const wrap = document.querySelector('.avatar-upload-wrap');
        let img = document.getElementById('avatarPreview');
        if (!img) {
            const init = document.getElementById('avatarInitials');
            if (init) init.remove();
            img = document.createElement('img');
            img.id = 'avatarPreview';
            img.alt = 'Avatar';
            wrap.prepend(img);
        }
        img.src = e.target.result;

        // Submit form
        document.getElementById('avatarForm').submit();
    };
    reader.readAsDataURL(file);
});
</script>
@endsection