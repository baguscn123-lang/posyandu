<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use Notifiable, HasRoles;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'address', 'status',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    // ── Relasi ─────────────────────────────────────────────────
    public function balita()
    {
        return $this->hasMany(Balita::class);
    }

    public function pengukuran()
    {
        return $this->hasMany(Pengukuran::class, 'kader_id');
    }

    // ── Helper ─────────────────────────────────────────────────
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isKader(): bool
    {
        return $this->hasRole('kader');
    }

    public function isOrtu(): bool
    {
        return $this->hasRole('ortu');
    }

    public function getDashboardRoute(): string
    {
        if ($this->isAdmin())  return route('admin.dashboard');
        if ($this->isKader())  return route('admin.dashboard');
        return route('user.dashboard');
    }
}