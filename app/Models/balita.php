<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Balita extends Model
{
    protected $table = 'balita';

    protected $fillable = [
        'nik', 'nama', 'jenis_kelamin', 'tanggal_lahir', 'tempat_lahir',
        'nama_ayah', 'nama_ibu', 'alamat', 'telepon_ortu',
        'posyandu_id', 'ortu_user_id', 'status',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    // ── Relasi ──────────────────────────────────────────────────

    public function posyandu()
    {
        return $this->belongsTo(Posyandu::class);
    }

    /**
     * Akun orang tua yang memiliki balita ini.
     * Pakai ortu_user_id agar semantik jelas.
     */
    public function ortu()
    {
        return $this->belongsTo(User::class, 'ortu_user_id');
    }

    /**
     * @deprecated Gunakan ortu()
     */
    public function user()
    {
        return $this->ortu();
    }

    public function pengukuran()
    {
        return $this->hasMany(Pengukuran::class)->orderBy('tanggal_ukur', 'desc');
    }

    public function pengukuranTerakhir()
    {
        return $this->hasOne(Pengukuran::class)->latestOfMany('tanggal_ukur');
    }

    // ── Accessor ────────────────────────────────────────────────

    public function getUmurBulanAttribute(): int
    {
        return Carbon::parse($this->tanggal_lahir)->diffInMonths(now());
    }

    public function getUmurTextAttribute(): string
    {
        $bulan = $this->umur_bulan;
        $tahun = intdiv($bulan, 12);
        $sisa  = $bulan % 12;

        if ($tahun > 0 && $sisa > 0) return "{$tahun} tahun {$sisa} bulan";
        if ($tahun > 0)               return "{$tahun} tahun";
        return "{$bulan} bulan";
    }

    public function getJenisKelaminTextAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }
}