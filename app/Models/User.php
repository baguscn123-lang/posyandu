<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use Notifiable, HasRoles;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'address', 'status', 'avatar',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    // ── Relasi ─────────────────────────────────────────────────

    public function balitaOrtu()
    {
        return $this->hasMany(Balita::class, 'ortu_user_id');
    }

    /** @deprecated Gunakan balitaOrtu() */
    public function balita()
    {
        return $this->balitaOrtu();
    }

    public function pengukuran()
    {
        return $this->hasMany(Pengukuran::class, 'kader_id');
    }

    public function kaderPosyandus()
    {
        return $this->belongsToMany(Posyandu::class, 'kader_posyandu', 'kader_id', 'posyandu_id')
                    ->withPivot('status', 'joined_at')
                    ->withTimestamps();
    }

    public function posyanduAktif()
    {
        return $this->kaderPosyandus()->wherePivot('status', 'active');
    }

    // ── Helper ─────────────────────────────────────────────────

    public function isAdmin(): bool  { return $this->hasRole('admin'); }
    public function isKader(): bool  { return $this->hasRole('kader'); }
    public function isOrtu(): bool   { return $this->hasRole('ortu');  }

    public function getDashboardRoute(): string
    {
        if ($this->isAdmin()) return route('admin.dashboard');
        if ($this->isKader()) return route('admin.dashboard');
        return route('user.dashboard');
    }

    public function getInitialsAttribute(): string
    {
        $words    = explode(' ', trim($this->name));
        $initials = '';
        foreach (array_slice($words, 0, 2) as $w) {
            $initials .= strtoupper($w[0]);
        }
        return $initials;
    }
}