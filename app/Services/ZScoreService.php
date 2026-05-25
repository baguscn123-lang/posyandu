<?php

namespace App\Services;

/**
 * ZScoreService
 * Menghitung Z-Score berdasarkan standar WHO 2006
 *
 * Referensi: WHO Child Growth Standards
 * https://www.who.int/tools/child-growth-standards
 */
class ZScoreService
{
    /**
     * Tabel referensi BB/U (Berat Badan per Umur)
     * Format: [bulan => [L, M, S]] untuk laki-laki dan perempuan
     * L=lambda (skewness), M=median, S=koefisien variasi
     */
    private static array $bbuBoys = [
        0  => [0.3487, 3.3464, 0.14602],
        1  => [0.2297, 4.4709, 0.13395],
        2  => [0.1970, 5.5675, 0.12385],
        3  => [0.2986, 6.3762, 0.11727],
        4  => [0.3214, 7.0023, 0.11316],
        5  => [0.2648, 7.5105, 0.10979],
        6  => [0.1920, 7.9340, 0.10736],
        7  => [0.0888, 8.2970, 0.10596],
        8  => [0.0784, 8.6151, 0.10496],
        9  => [0.0976, 8.9014, 0.10431],
        10 => [0.0875, 9.1649, 0.10417],
        11 => [0.0653, 9.4122, 0.10404],
        12 => [0.2304, 9.6479, 0.10268],
        18 => [0.1943, 11.0231, 0.10192],
        24 => [0.1579, 12.3573, 0.10127],
        36 => [0.0813, 14.3441, 0.10227],
        48 => [0.1268, 16.3017, 0.10293],
        60 => [0.1454, 18.3452, 0.10414],
    ];

    private static array $bbuGirls = [
        0  => [0.3809, 3.2322, 0.14171],
        1  => [0.1714, 4.1873, 0.13724],
        2  => [0.1714, 5.1282, 0.13000],
        3  => [0.2651, 5.8458, 0.12619],
        4  => [0.3451, 6.4237, 0.12214],
        5  => [0.3451, 6.8985, 0.11816],
        6  => [0.3374, 7.2970, 0.11479],
        7  => [0.2375, 7.6422, 0.11302],
        8  => [0.2200, 7.9487, 0.11090],
        9  => [0.2132, 8.2254, 0.10962],
        10 => [0.2200, 8.4800, 0.10873],
        11 => [0.2197, 8.7192, 0.10797],
        12 => [0.2449, 8.9481, 0.10718],
        18 => [0.2432, 10.2336, 0.10465],
        24 => [0.2484, 11.5023, 0.10317],
        36 => [0.2337, 13.9302, 0.10091],
        48 => [0.2337, 16.1182, 0.10118],
        60 => [0.2337, 18.2568, 0.10179],
    ];

    /**
     * Tabel referensi TB/U (Tinggi Badan per Umur)
     * Format sederhana: [median, -3SD, -2SD, -1SD, +1SD, +2SD, +3SD]
     */
    private static array $tbuBoys = [
        0  => [49.9, 44.2, 46.1, 48.0, 51.8, 53.7, 55.6],
        3  => [61.4, 55.3, 57.3, 59.4, 63.5, 65.5, 67.6],
        6  => [67.6, 61.2, 63.3, 65.5, 69.8, 71.9, 74.0],
        9  => [72.0, 65.2, 67.5, 69.7, 74.3, 76.5, 78.8],
        12 => [75.7, 68.6, 71.0, 73.4, 78.1, 80.5, 82.9],
        18 => [82.3, 74.6, 77.2, 79.8, 84.9, 87.5, 90.1],
        24 => [87.8, 79.7, 82.5, 85.1, 90.4, 93.1, 95.7],
        36 => [96.1, 87.4, 90.4, 93.4, 99.0, 102.0, 104.9],
        48 => [103.3, 94.0, 97.2, 100.3, 106.5, 109.6, 112.8],
        60 => [110.0, 100.3, 103.7, 107.0, 113.3, 116.7, 120.1],
    ];

    private static array $tbuGirls = [
        0  => [49.1, 43.6, 45.4, 47.3, 51.0, 52.9, 54.7],
        3  => [59.8, 53.5, 55.6, 57.7, 61.9, 64.0, 66.1],
        6  => [65.7, 59.0, 61.2, 63.5, 68.0, 70.3, 72.5],
        9  => [70.1, 63.0, 65.3, 67.7, 72.6, 74.9, 77.3],
        12 => [74.0, 66.3, 68.9, 71.4, 76.6, 79.1, 81.7],
        18 => [80.7, 72.3, 75.0, 77.8, 83.6, 86.4, 89.2],
        24 => [86.4, 77.3, 80.3, 83.2, 89.5, 92.4, 95.3],
        36 => [95.1, 85.4, 88.7, 91.9, 98.3, 101.5, 104.7],
        48 => [102.7, 92.5, 95.9, 99.3, 106.0, 109.4, 112.8],
        60 => [109.4, 98.7, 102.3, 105.9, 112.9, 116.5, 120.1],
    ];

    /**
     * Hitung semua Z-Score dan kembalikan hasilnya
     */
    public static function calculate(float $bb, float $tb, int $umurBulan, string $jenisKelamin): array
    {
        $isBoy = strtoupper($jenisKelamin) === 'L';

        $zBbu  = self::hitungBBU($bb, $umurBulan, $isBoy);
        $zTbu  = self::hitungTBU($tb, $umurBulan, $isBoy);
        $zBbtb = self::hitungBBTB($bb, $tb, $jenisKelamin);

        return [
            'zscore_bbu'  => round($zBbu, 2),
            'zscore_tbu'  => round($zTbu, 2),
            'zscore_bbtb' => round($zBbtb, 2),
            'status_bbu'  => self::statusBBU($zBbu),
            'status_tbu'  => self::statusTBU($zTbu),
            'status_bbtb' => self::statusBBTB($zBbtb),
        ];
    }

    /**
     * Hitung Z-Score BB/U menggunakan LMS method WHO
     */
    private static function hitungBBU(float $bb, int $umurBulan, bool $isBoy): float
    {
        $table  = $isBoy ? self::$bbuBoys : self::$bbuGirls;
        $params = self::interpolate($table, $umurBulan);

        [$L, $M, $S] = $params;

        if (abs($L) < 0.01) {
            return log($bb / $M) / $S;
        }

        return (pow($bb / $M, $L) - 1) / ($L * $S);
    }

    /**
     * Hitung Z-Score TB/U menggunakan interpolasi tabel
     */
    private static function hitungTBU(float $tb, int $umurBulan, bool $isBoy): float
    {
        $table = $isBoy ? self::$tbuBoys : self::$tbuGirls;
        $ref   = self::interpolateSimple($table, $umurBulan);

        // ref = [median, -3SD, -2SD, -1SD, +1SD, +2SD, +3SD]
        $median = $ref[0];
        $sd     = ($tb >= $median)
            ? ($ref[5] - $median) / 2  // SD di atas median
            : ($median - $ref[2]) / 2; // SD di bawah median

        return $sd != 0 ? ($tb - $median) / $sd : 0;
    }

    /**
     * Hitung Z-Score BB/TB (estimasi sederhana)
     */
    private static function hitungBBTB(float $bb, float $tb, string $jk): float
    {
        // Estimasi menggunakan rasio terhadap median BB/TB WHO
        // Rumus disederhanakan untuk performa (nilai aktual memerlukan tabel lengkap)
        $bbIdeal = self::estimasiBBIdeal($tb, $jk);

        if ($bbIdeal <= 0) return 0;

        $sd = $bbIdeal * 0.12; // ±12% sebagai estimasi 1 SD
        return ($bb - $bbIdeal) / $sd;
    }

    private static function estimasiBBIdeal(float $tb, string $jk): float
    {
        // Estimasi BB ideal berdasarkan tinggi badan (Brocca modifikasi)
        $base = $tb - 100;
        return $jk === 'L' ? $base * 0.9 : $base * 0.85;
    }

    // ── Status Klasifikasi ─────────────────────────────────────

    private static function statusBBU(float $z): string
    {
        if ($z < -3)      return 'Gizi Buruk';
        if ($z < -2)      return 'Gizi Kurang';
        if ($z <= 2)      return 'Normal';
        return 'Gizi Lebih';
    }

    private static function statusTBU(float $z): string
    {
        if ($z < -3)      return 'Sangat Pendek';
        if ($z < -2)      return 'Pendek';
        if ($z <= 2)      return 'Normal';
        return 'Tinggi';
    }

    private static function statusBBTB(float $z): string
    {
        if ($z < -3)      return 'Sangat Kurus';
        if ($z < -2)      return 'Kurus';
        if ($z <= 1)      return 'Normal';
        if ($z <= 2)      return 'Berisiko Gemuk';
        return 'Gemuk';
    }

    // ── Helpers Interpolasi ────────────────────────────────────

    private static function interpolate(array $table, int $bulan): array
    {
        $keys = array_keys($table);
        sort($keys);

        if ($bulan <= $keys[0])              return $table[$keys[0]];
        if ($bulan >= $keys[count($keys)-1]) return $table[$keys[count($keys)-1]];

        for ($i = 0; $i < count($keys)-1; $i++) {
            $k1 = $keys[$i];
            $k2 = $keys[$i+1];
            if ($bulan >= $k1 && $bulan <= $k2) {
                $ratio = ($bulan - $k1) / ($k2 - $k1);
                return [
                    $table[$k1][0] + $ratio * ($table[$k2][0] - $table[$k1][0]),
                    $table[$k1][1] + $ratio * ($table[$k2][1] - $table[$k1][1]),
                    $table[$k1][2] + $ratio * ($table[$k2][2] - $table[$k1][2]),
                ];
            }
        }

        return $table[$keys[0]];
    }

    private static function interpolateSimple(array $table, int $bulan): array
    {
        $keys = array_keys($table);
        sort($keys);

        if ($bulan <= $keys[0])              return $table[$keys[0]];
        if ($bulan >= $keys[count($keys)-1]) return $table[$keys[count($keys)-1]];

        for ($i = 0; $i < count($keys)-1; $i++) {
            $k1 = $keys[$i];
            $k2 = $keys[$i+1];
            if ($bulan >= $k1 && $bulan <= $k2) {
                $ratio = ($bulan - $k1) / ($k2 - $k1);
                $result = [];
                foreach ($table[$k1] as $idx => $val) {
                    $result[] = $val + $ratio * ($table[$k2][$idx] - $val);
                }
                return $result;
            }
        }

        return $table[$keys[0]];
    }
}