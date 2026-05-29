@extends('layouts.admin')

@section('title', 'Tambah Pengukuran')
@section('page-title', 'Tambah Pengukuran')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.pengukuran.index') }}">Pencatatan Gizi</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
<div class="row g-4 justify-content-center">
<div class="col-lg-7">
<div class="card">
    <div class="card-header"><i class="fas fa-weight me-2" style="color:var(--brand2)"></i>Form Pengukuran</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.pengukuran.store') }}" id="formPengukuran">
            @csrf

            <div class="row g-3">
                {{-- Balita --}}
                <div class="col-12">
                    <label class="form-label">Balita <span class="text-danger">*</span></label>
                    <select name="balita_id" id="balitaSelect"
                            class="form-control @error('balita_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Balita --</option>
                        @foreach($balita as $b)
                            <option value="{{ $b->id }}"
                                    data-lahir="{{ $b->tanggal_lahir->format('Y-m-d') }}"
                                    data-jk="{{ $b->jenis_kelamin }}"
                                    {{ (old('balita_id', $selected?->id)) == $b->id ? 'selected' : '' }}>
                                {{ $b->nama }} — {{ $b->umur_text }}
                                ({{ $b->jenis_kelamin_text }}, {{ $b->posyandu->nama ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                    @error('balita_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Posyandu --}}
                <div class="col-md-6">
                    <label class="form-label">Posyandu <span class="text-danger">*</span></label>
                    <select name="posyandu_id" class="form-control @error('posyandu_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Posyandu --</option>
                        @foreach($posyandu as $p)
                            <option value="{{ $p->id }}" {{ old('posyandu_id') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                        @endforeach
                    </select>
                    @error('posyandu_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Tanggal --}}
                <div class="col-md-6">
                    <label class="form-label">Tanggal Ukur <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_ukur" id="tanggalUkur"
                           class="form-control @error('tanggal_ukur') is-invalid @enderror"
                           value="{{ old('tanggal_ukur', date('Y-m-d')) }}"
                           max="{{ date('Y-m-d') }}" required>
                    @error('tanggal_ukur')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- BB --}}
                <div class="col-md-4">
                    <label class="form-label">Berat Badan (kg) <span class="text-danger">*</span></label>
                    <input type="number" name="berat_badan" id="beratBadan"
                           class="form-control @error('berat_badan') is-invalid @enderror"
                           value="{{ old('berat_badan') }}" step="0.01" min="0.5" max="30"
                           placeholder="Contoh: 8.5" required>
                    @error('berat_badan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- TB --}}
                <div class="col-md-4">
                    <label class="form-label">Tinggi Badan (cm) <span class="text-danger">*</span></label>
                    <input type="number" name="tinggi_badan" id="tinggiBadan"
                           class="form-control @error('tinggi_badan') is-invalid @enderror"
                           value="{{ old('tinggi_badan') }}" step="0.1" min="30" max="130"
                           placeholder="Contoh: 72.5" required>
                    @error('tinggi_badan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- LK --}}
                <div class="col-md-4">
                    <label class="form-label">Lingkar Kepala (cm)</label>
                    <input type="number" name="lingkar_kepala"
                           class="form-control" value="{{ old('lingkar_kepala') }}"
                           step="0.1" min="20" max="60" placeholder="Opsional">
                </div>

                {{-- Catatan --}}
                <div class="col-12">
                    <label class="form-label">Catatan</label>
                    <textarea name="catatan" class="form-control" rows="2"
                              placeholder="Catatan tambahan (opsional)">{{ old('catatan') }}</textarea>
                </div>
            </div>

            {{-- Preview Z-Score (dihitung JS, bukan final) --}}
            <div id="zsPreview" class="mt-4 p-3 rounded" style="background:var(--bg-card2);border:1px solid var(--border);display:none;">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="fas fa-calculator" style="color:var(--brand2)"></i>
                    <span style="color:var(--text-h);font-weight:700;font-size:.9rem;">Preview Z-Score</span>
                    <span style="font-size:.72rem;color:var(--text-muted)">(dihitung otomatis saat simpan)</span>
                </div>
                <div class="row g-2 text-center">
                    <div class="col-4">
                        <div style="font-size:.72rem;color:var(--text-muted)">BB/U (Gizi)</div>
                        <div id="prevBbu" style="font-size:1.4rem;font-weight:800;color:var(--text-h)">—</div>
                        <span id="prevBbuStatus" class="badge bg-secondary" style="font-size:.7rem">—</span>
                    </div>
                    <div class="col-4">
                        <div style="font-size:.72rem;color:var(--text-muted)">TB/U (Tinggi)</div>
                        <div id="prevTbu" style="font-size:1.4rem;font-weight:800;color:var(--text-h)">—</div>
                        <span id="prevTbuStatus" class="badge bg-secondary" style="font-size:.7rem">—</span>
                    </div>
                    <div class="col-4">
                        <div style="font-size:.72rem;color:var(--text-muted)">BB/TB</div>
                        <div id="prevBbtb" style="font-size:1.4rem;font-weight:800;color:var(--text-h)">—</div>
                        <span id="prevBbtbStatus" class="badge bg-secondary" style="font-size:.7rem">—</span>
                    </div>
                </div>
                <div id="prevUmur" class="mt-2 text-center" style="font-size:.75rem;color:var(--text-muted)"></div>
            </div>

            <div class="d-flex gap-2 justify-content-end mt-4">
                <a href="{{ route('admin.pengukuran.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i>Simpan & Hitung Z-Score
                </button>
            </div>
        </form>
    </div>
</div>
</div>

{{-- Info Panel --}}
<div class="col-lg-3">
    <div class="card">
        <div class="card-header" style="font-size:.82rem;"><i class="fas fa-info-circle me-1" style="color:var(--blue)"></i>Panduan Status Gizi</div>
        <div class="card-body" style="font-size:.78rem;">
            <p style="color:var(--text-muted)">Nilai Z-Score BB/U:</p>
            <div class="d-flex justify-content-between mb-1">
                <span class="badge bg-danger">Gizi Buruk</span>
                <span style="color:var(--text-muted)">&lt; -3</span>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span class="badge bg-warning">Gizi Kurang</span>
                <span style="color:var(--text-muted)">-3 s/d -2</span>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span class="badge bg-success">Normal</span>
                <span style="color:var(--text-muted)">-2 s/d +2</span>
            </div>
            <div class="d-flex justify-content-between mb-3">
                <span class="badge bg-info">Gizi Lebih</span>
                <span style="color:var(--text-muted)">&gt; +2</span>
            </div>
            <hr style="border-color:var(--border)">
            <p style="color:var(--text-muted)">Nilai Z-Score TB/U:</p>
            <div class="d-flex justify-content-between mb-1">
                <span class="badge bg-danger">Sangat Pendek</span>
                <span style="color:var(--text-muted)">&lt; -3</span>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span class="badge bg-warning">Pendek</span>
                <span style="color:var(--text-muted)">-3 s/d -2</span>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span class="badge bg-success">Normal</span>
                <span style="color:var(--text-muted)">-2 s/d +2</span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="badge bg-info">Tinggi</span>
                <span style="color:var(--text-muted)">&gt; +2</span>
            </div>
            <hr style="border-color:var(--border)">
            <p style="color:var(--text-muted);font-size:.73rem;">
                <i class="fas fa-lightbulb" style="color:var(--yellow)"></i>
                Z-Score dihitung otomatis oleh sistem menggunakan standar WHO 2006 saat data disimpan.
            </p>
        </div>
    </div>
</div>
</div>
@endsection

@section('extra-js')
<script>
// ── Data referensi LMS WHO BB/U (preview JS saja) ────────────
const bbuBoys   = {0:[.3487,3.3464,.14602],1:[.2297,4.4709,.13395],2:[.197,5.5675,.12385],3:[.2986,6.3762,.11727],4:[.3214,7.0023,.11316],5:[.2648,7.5105,.10979],6:[.192,7.934,.10736],7:[.0888,8.297,.10596],8:[.0784,8.6151,.10496],9:[.0976,8.9014,.10431],10:[.0875,9.1649,.10417],11:[.0653,9.4122,.10404],12:[.2304,9.6479,.10268],18:[.1943,11.0231,.10192],24:[.1579,12.3573,.10127],36:[.0813,14.3441,.10227],48:[.1268,16.3017,.10293],60:[.1454,18.3452,.10414]};
const bbuGirls  = {0:[.3809,3.2322,.14171],1:[.1714,4.1873,.13724],2:[.1714,5.1282,.13],3:[.2651,5.8458,.12619],4:[.3451,6.4237,.12214],5:[.3451,6.8985,.11816],6:[.3374,7.297,.11479],7:[.2375,7.6422,.11302],8:[.22,7.9487,.1109],9:[.2132,8.2254,.10962],10:[.22,8.48,.10873],11:[.2197,8.7192,.10797],12:[.2449,8.9481,.10718],18:[.2432,10.2336,.10465],24:[.2484,11.5023,.10317],36:[.2337,13.9302,.10091],48:[.2337,16.1182,.10118],60:[.2337,18.2568,.10179]};

function interpolateLMS(table, bulan) {
    const keys = Object.keys(table).map(Number).sort((a,b)=>a-b);
    if (bulan <= keys[0])              return table[keys[0]];
    if (bulan >= keys[keys.length-1]) return table[keys[keys.length-1]];
    for (let i=0; i<keys.length-1; i++) {
        const k1=keys[i], k2=keys[i+1];
        if (bulan>=k1 && bulan<=k2) {
            const r=(bulan-k1)/(k2-k1);
            return [table[k1][0]+r*(table[k2][0]-table[k1][0]),
                    table[k1][1]+r*(table[k2][1]-table[k1][1]),
                    table[k1][2]+r*(table[k2][2]-table[k1][2])];
        }
    }
    return table[keys[0]];
}

function calcBBU(bb, bulan, isBoy) {
    const [L,M,S] = interpolateLMS(isBoy ? bbuBoys : bbuGirls, bulan);
    return Math.abs(L) < 0.01 ? Math.log(bb/M)/S : (Math.pow(bb/M,L)-1)/(L*S);
}

function statusBBU(z) {
    if (z < -3) return ['Gizi Buruk','danger'];
    if (z < -2) return ['Gizi Kurang','warning'];
    if (z <=  2) return ['Normal','success'];
    return ['Gizi Lebih','info'];
}
function statusTBU(z) {
    if (z < -3) return ['Sangat Pendek','danger'];
    if (z < -2) return ['Pendek','warning'];
    if (z <=  2) return ['Normal','success'];
    return ['Tinggi','info'];
}
function statusBBTB(z) {
    if (z < -3) return ['Sangat Kurus','danger'];
    if (z < -2) return ['Kurus','warning'];
    if (z <=  1) return ['Normal','success'];
    if (z <=  2) return ['Berisiko Gemuk','warning'];
    return ['Gemuk','danger'];
}

function diffMonths(tglLahir, tglUkur) {
    const a = new Date(tglLahir), b = new Date(tglUkur);
    return (b.getFullYear()-a.getFullYear())*12 + (b.getMonth()-a.getMonth());
}

function updatePreview() {
    const sel = document.getElementById('balitaSelect');
    const opt = sel.options[sel.selectedIndex];
    const tglLahir = opt.dataset.lahir;
    const jk       = opt.dataset.jk;
    const tglUkur  = document.getElementById('tanggalUkur').value;
    const bb       = parseFloat(document.getElementById('beratBadan').value);
    const tb       = parseFloat(document.getElementById('tinggiBadan').value);

    if (!tglLahir || !tglUkur || isNaN(bb) || isNaN(tb)) {
        document.getElementById('zsPreview').style.display = 'none';
        return;
    }

    const bulan  = diffMonths(tglLahir, tglUkur);
    const isBoy  = jk === 'L';

    // BB/U
    const zBbu = calcBBU(bb, bulan, isBoy);
    // BB/TB estimasi
    const bbIdeal = isBoy ? (tb-100)*0.9 : (tb-100)*0.85;
    const zBbtb   = bbIdeal > 0 ? (bb-bbIdeal)/(bbIdeal*0.12) : 0;
    // TB/U estimasi sederhana (simplifed)
    const zTbu = bulan > 0 ? ((tb - (bulan*0.8+45)) / 4) : 0;

    const setVal = (id, z, sfn) => {
        const el  = document.getElementById(id);
        const sts = document.getElementById(id+'Status');
        el.textContent = (z>0?'+':'') + z.toFixed(2);
        el.style.color = z < -2 ? 'var(--red)' : (z > 2 ? 'var(--yellow)' : 'var(--green)');
        const [label, color] = sfn(z);
        sts.textContent = label;
        sts.className = 'badge bg-'+color;
    };

    setVal('prevBbu',  zBbu,  statusBBU);
    setVal('prevTbu',  zTbu,  statusTBU);
    setVal('prevBbtb', zBbtb, statusBBTB);

    document.getElementById('prevUmur').textContent = `Umur saat diukur: ${bulan} bulan`;
    document.getElementById('zsPreview').style.display = 'block';
}

['balitaSelect','tanggalUkur','beratBadan','tinggiBadan'].forEach(id => {
    document.getElementById(id).addEventListener('change', updatePreview);
    document.getElementById(id).addEventListener('input',  updatePreview);
});

// Trigger jika balita sudah diisi (redirect dari tabel balita)
window.addEventListener('DOMContentLoaded', () => updatePreview());
</script>
@endsection