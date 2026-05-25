<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengukuran extends Model
{
    protected $table = 'pengukuran';

    protected $fillable = [
        'balita_id', 'posyandu_id', 'kader_id', 'tanggal_ukur',
        'umur_bulan', 'berat_badan', 'tinggi_badan', 'lingkar_kepala',
        'zscore_bbu', 'zscore_tbu', 'zscore_bbtb',
        'status_bbu', 'status_tbu', 'status_bbtb',
        'catatan',
    ];

    protected $casts = [
        'tanggal_ukur' => 'date',
        'berat_badan'  => 'decimal:2',
        'tinggi_badan' => 'decimal:2',
    ];

    // ── Relasi ──────────────────────────────────────────────────
    public function balita()
    {
        return $this->belongsTo(Balita::class);
    }

    public function posyandu()
    {
        return $this->belongsTo(Posyandu::class);
    }

    public function kader()
    {
        return $this->belongsTo(User::class, 'kader_id');
    }

    // ── Accessor ────────────────────────────────────────────────
    public function getStatusGiziColorAttribute(): string
    {
        return match($this->status_bbu) {
            'Gizi Buruk'  => 'danger',
            'Gizi Kurang' => 'warning',
            'Normal'      => 'success',
            'Gizi Lebih'  => 'info',
            default       => 'secondary',
        };
    }

    public function getStatusTbuColorAttribute(): string
    {
        return match($this->status_tbu) {
            'Sangat Pendek' => 'danger',
            'Pendek'        => 'warning',
            'Normal'        => 'success',
            'Tinggi'        => 'info',
            default         => 'secondary',
        };
    }

    public function isBerisiko(): bool
    {
        return in_array($this->status_bbu, ['Gizi Buruk', 'Gizi Kurang'])
            || in_array($this->status_tbu, ['Sangat Pendek', 'Pendek'])
            || in_array($this->status_bbtb, ['Sangat Kurus', 'Kurus']);
    }
}