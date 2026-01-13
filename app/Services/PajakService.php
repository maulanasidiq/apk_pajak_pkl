<?php

namespace App\Services;

use App\Models\Pajak;
use Carbon\Carbon;

class PajakService
{
    /**
     * Hitung denda 2% per bulan, max 24 bulan
     */
    public static function hitungDenda(Pajak $pajak): float
    {
        if (!$pajak->tanggal_jatuh_tempo) {
            return 0;
        }

        if (now()->lte($pajak->tanggal_jatuh_tempo)) {
            return 0;
        }

        $bulanTerlambat = Carbon::parse($pajak->tanggal_jatuh_tempo)
            ->diffInMonths(now());

        $bulanTerlambat = min($bulanTerlambat, 24);

        return round($pajak->nominal * 0.02 * $bulanTerlambat, 2);
    }
}
