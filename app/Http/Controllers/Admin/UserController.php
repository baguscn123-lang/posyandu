<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Posyandu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['roles', 'kaderPosyandus']);

        // Filter role
        if ($request->filled('role')) {
            $query->whereHas('roles', fn($q) => $q->where('name', $request->role));
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            });
        }

        $users = $query->orderBy('name')->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $posyandus = Posyandu::where('status', 'active')->orderBy('nama')->get();
        return view('admin.users.form', compact('posyandus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'unique:users,email'],
            'phone'      => ['nullable', 'string', 'max:20'],
            'address'    => ['nullable', 'string', 'max:500'],
            'status'     => ['required', 'in:active,inactive'],
            'role'       => ['required', 'in:admin,kader,ortu'],
            'posyandu_id'=> ['required_if:role,kader', 'nullable', 'exists:posyandu,id'],
            'password'   => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'address'  => $request->address,
            'status'   => $request->status,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole($request->role);

        if ($request->role === 'kader' && $request->posyandu_id) {
            $user->kaderPosyandus()->attach($request->posyandu_id, [
                'status'    => 'active',
                'joined_at' => now(),
            ]);
        }

        return redirect()->route('admin.users.index')
                         ->with('success', "User {$user->name} berhasil ditambahkan.");
    }

    public function edit(User $user)
    {
        $posyandus = Posyandu::where('status', 'active')->orderBy('nama')->get();
        $user->load('roles', 'kaderPosyandus');
        return view('admin.users.form', compact('user', 'posyandus'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', "unique:users,email,{$user->id}"],
            'phone'      => ['nullable', 'string', 'max:20'],
            'address'    => ['nullable', 'string', 'max:500'],
            'status'     => ['required', 'in:active,inactive'],
            'role'       => ['required', 'in:admin,kader,ortu'],
            'posyandu_id'=> ['required_if:role,kader', 'nullable', 'exists:posyandu,id'],
            'password'   => ['nullable', 'confirmed', Password::min(8)],
        ]);

        $data = $request->only('name', 'email', 'phone', 'address', 'status');
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        // Sync role
        $user->syncRoles([$request->role]);

        // Sync posyandu (kader)
        if ($request->role === 'kader' && $request->posyandu_id) {
            $user->kaderPosyandus()->sync([
                $request->posyandu_id => ['status' => 'active', 'joined_at' => now()],
            ]);
        } else {
            $user->kaderPosyandus()->detach();
        }

        return redirect()->route('admin.users.index')
                         ->with('success', "User {$user->name} berhasil diperbarui.");
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
                         ->with('success', "User {$name} berhasil dihapus.");
    }
}