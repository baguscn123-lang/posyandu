<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Posyandu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /**
     * Step 1 — Tampilkan halaman pilih role.
     */
    public function showStep1()
    {
        return view('auth.register', ['step' => 1]);
    }

    /**
     * Step 2 — Tampilkan form data diri setelah pilih role.
     */
    public function showStep2(Request $request)
    {
        $request->validate([
            'role' => ['required', 'in:ortu,kader'],
        ]);

        $posyandus = Posyandu::where('status', 'active')->orderBy('nama')->get();

        return view('auth.register', [
            'step'      => 2,
            'role'      => $request->role,
            'posyandus' => $posyandus,
        ]);
    }

    /**
     * Step 3 — Proses pendaftaran.
     */
    public function store(Request $request)
    {
        $request->validate([
            'role'         => ['required', 'in:ortu,kader'],
            'name'         => ['required', 'string', 'max:255'],
            'email'        => ['required', 'email', 'unique:users,email'],
            'phone'        => ['nullable', 'string', 'max:20'],
            'address'      => ['nullable', 'string', 'max:500'],
            'password'     => ['required', 'confirmed', Password::min(8)],
            'posyandu_id'  => ['required_if:role,kader', 'nullable', 'exists:posyandu,id'],
        ], [
            'email.unique'             => 'Email ini sudah terdaftar.',
            'posyandu_id.required_if'  => 'Kader wajib memilih posyandu.',
            'password.confirmed'       => 'Konfirmasi password tidak cocok.',
            'password.min'             => 'Password minimal 8 karakter.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'address'  => $request->address,
            'password' => Hash::make($request->password),
            'status'   => 'active',
        ]);

        // Assign role
        $user->assignRole($request->role);

        // Jika kader, hubungkan ke posyandu
        if ($request->role === 'kader' && $request->posyandu_id) {
            $user->kaderPosyandus()->attach($request->posyandu_id, [
                'status'    => 'active',
                'joined_at' => now(),
            ]);
        }

        // Auto login setelah daftar
        Auth::login($user);

        return redirect($user->getDashboardRoute())
            ->with('success', 'Akun berhasil dibuat. Selamat datang, ' . $user->name . '!');
    }
}