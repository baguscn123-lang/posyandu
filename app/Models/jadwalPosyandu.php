<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalPosyandu extends Model
{
    protected $table = 'jadwal_posyandu';

    protected $fillable = [
        'posyandu_id', 'tanggal', 'jam_mulai', 'jam_selesai',
        'tema', 'keterangan', 'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function posyandu()
    {
        return $this->belongsTo(Posyandu::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'scheduled' => '<span class="badge bg-info">Terjadwal</span>',
            'ongoing'   => '<span class="badge bg-warning">Berlangsung</span>',
            'done'      => '<span class="badge bg-success">Selesai</span>',
            'cancelled' => '<span class="badge bg-danger">Dibatalkan</span>',
            default     => '<span class="badge bg-secondary">-</span>',
        };
    }
}