<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Posyandu extends Model
{
    protected $table = 'posyandu';

    protected $fillable = [
        'nama', 'kode', 'alamat', 'kelurahan', 'kecamatan',
        'kota', 'penanggung_jawab', 'telepon', 'status',
    ];

    public function balita()
    {
        return $this->hasMany(Balita::class);
    }

    public function pengukuran()
    {
        return $this->hasMany(Pengukuran::class);
    }

    public function jadwal()
    {
        return $this->hasMany(JadwalPosyandu::class);
    }

    public function jadwalBerikutnya()
    {
        return $this->hasOne(JadwalPosyandu::class)
            ->where('tanggal', '>=', now()->toDateString())
            ->where('status', 'scheduled')
            ->orderBy('tanggal');
    }
}