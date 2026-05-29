<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Balita;
use App\Models\JadwalPosyandu;
use App\Models\Posyandu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class OrtuController extends Controller
{
    // ── Middleware: pastikan hanya ortu ──────────────────────────
    public function __construct()
    {
        $this->middleware(['auth', 'role:ortu']);
    }

    // ─────────────────────────────────────────────────────────────
    //  Dashboard — semua anak + jadwal mendatang
    // ─────────────────────────────────────────────────────────────
    public function dashboard()
    {
        $user = Auth::user();

        // Semua balita milik ortu ini (aktif), eager-load relasi
        $balitaList = $user->balitaOrtu()
            ->where('status', 'active')
            ->with(['posyandu', 'pengukuranTerakhir', 'pengukuran' => function ($q) {
                $q->orderBy('tanggal_ukur', 'desc')->take(6);
            }])
            ->get();

        // Total pengukuran semua anak
        $totalPengukuran = $balitaList->sum(fn($b) => $b->pengukuran->count());

        // Cek apakah ada anak yang perlu perhatian (gizi buruk/kurang/pendek)
        $adaPerhatian = $balitaList->contains(function ($b) {
            $ukur = $b->pengukuranTerakhir;
            if (! $ukur) return false;
            $buruk = ['buruk', 'kurang', 'pendek', 'kurus', 'sangat'];
            foreach ($buruk as $kata) {
                if (
                    str_contains(strtolower($ukur->status_bbu  ?? ''), $kata) ||
                    str_contains(strtolower($ukur->status_tbu  ?? ''), $kata) ||
                    str_contains(strtolower($ukur->status_bbtb ?? ''), $kata)
                ) return true;
            }
            return false;
        });

        // Posyandu yang relevan untuk ortu (dari data balita)
        $posyanduIds = $balitaList->pluck('posyandu_id')->unique()->filter();

        // Jadwal mendatang dari posyandu anak-anaknya
        $jadwalBerikutnya = JadwalPosyandu::with('posyandu')
            ->whereIn('posyandu_id', $posyanduIds)
            ->whereIn('status', ['scheduled', 'ongoing'])
            ->where('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal')
            ->take(3)
            ->get();

        return view('ortu.dashboard', compact(
            'balitaList',
            'totalPengukuran',
            'adaPerhatian',
            'jadwalBerikutnya'
        ));
    }

    // ─────────────────────────────────────────────────────────────
    //  Riwayat pengukuran per anak
    // ─────────────────────────────────────────────────────────────
    public function showBalita(Balita $balita)
    {
        // Pastikan balita ini memang milik user yang login
        $this->authorizeBalita($balita);

        // Semua riwayat diurutkan terbaru dulu
        $riwayat = $balita->pengukuran()
            ->orderBy('tanggal_ukur', 'desc')
            ->get();

        $pengukuranTerakhir = $riwayat->first();

        // Data chart (dibalik: kronologis untuk tampilan)
        $cronologis = $riwayat->take(12)->reverse()->values();

        $chartData = [
            'labels'       => $cronologis->map(fn($p) => \Carbon\Carbon::parse($p->tanggal_ukur)->format('M Y')),
            'berat_badan'  => $cronologis->pluck('berat_badan'),
            'tinggi_badan' => $cronologis->pluck('tinggi_badan'),
            'zscore_bbu'   => $cronologis->pluck('zscore_bbu'),
            'zscore_tbu'   => $cronologis->pluck('zscore_tbu'),
        ];

        // Semua balita ortu ini (untuk navigasi antar anak)
        $semuaBalita = Auth::user()->balitaOrtu()->where('status', 'active')->get();

        return view('ortu.riwayat', compact(
            'balita',
            'riwayat',
            'pengukuranTerakhir',
            'chartData',
            'semuaBalita'
        ));
    }

    // ─────────────────────────────────────────────────────────────
    //  Jadwal Posyandu (read-only)
    // ─────────────────────────────────────────────────────────────
    public function jadwal(Request $request)
    {
        $bulan  = $request->get('bulan', now()->month);
        $tahun  = $request->get('tahun', now()->year);

        // Posyandu yang diikuti anak-anak ortu ini
        $posyanduIds = Auth::user()
            ->balitaOrtu()
            ->where('status', 'active')
            ->pluck('posyandu_id')
            ->unique()
            ->filter();

        // Jika ortu filter per posyandu
        if ($request->posyandu_id) {
            $posyanduIds = $posyanduIds->filter(fn($id) => $id == $request->posyandu_id);
        }

        // Posyandu untuk dropdown filter
        $posyanduOrtu = Posyandu::whereIn('id', Auth::user()
            ->balitaOrtu()->where('status','active')->pluck('posyandu_id')->unique()->filter())
            ->get();

        // Jadwal bulan ini
        $semuaJadwal = JadwalPosyandu::with('posyandu')
            ->whereIn('posyandu_id', $posyanduIds->isEmpty() ? [0] : $posyanduIds)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal')
            ->get();

        // Pisah mendatang vs lampau
        $today          = now()->toDateString();
        $jadwalMendatang = $semuaJadwal->filter(fn($j) => $j->tanggal->toDateString() >= $today)->values();
        $jadwalLampau    = $semuaJadwal->filter(fn($j) => $j->tanggal->toDateString() <  $today)->values();

        return view('ortu.jadwal', compact(
            'jadwalMendatang',
            'jadwalLampau',
            'posyanduOrtu',
            'bulan',
            'tahun'
        ));
    }

    // ─────────────────────────────────────────────────────────────
    //  Profil ortu — lihat & update
    // ─────────────────────────────────────────────────────────────
    public function profile()
    {
        $user       = Auth::user();
        $balitaList = $user->balitaOrtu()->where('status', 'active')->with('posyandu')->get();

        return view('ortu.profile', compact('user', 'balitaList'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'phone'   => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $user->update([
            'name'    => $request->name,
            'phone'   => $request->phone,
            'address' => $request->address,
        ]);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password'      => ['required'],
            'password'              => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::min(8)],
        ], [
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min'       => 'Password minimal 8 karakter.',
        ]);

        if (! Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai.']);
        }

        Auth::user()->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password berhasil diperbarui.');
    }

    // ─────────────────────────────────────────────────────────────
    //  Helper: pastikan balita milik user yang login
    // ─────────────────────────────────────────────────────────────
    private function authorizeBalita(Balita $balita): void
    {
        if ($balita->ortu_user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke data ini.');
        }
    }

    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
 
        $user = Auth::user();
 
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }
 
        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar' => $path]);
 
        return back()->with('success', 'Foto profil berhasil diperbarui.');
    }
}