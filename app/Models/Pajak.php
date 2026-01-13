<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Services\PajakService;

class Pajak extends Model
{
    protected $fillable = [
        'kendaraan_id',
        'tahun_pajak',
        'nominal',
        'denda',
        'tanggal_jatuh_tempo',
        'tanggal_bayar',
        'status',
        'ntpd',
        'verified_by',
        'bukti_pembayaran',
    ];

    protected $casts = [
        'tanggal_jatuh_tempo' => 'date',
        'tanggal_bayar' => 'date',
    ];

    // ===============================
    // ACCESSOR DENDA (REALTIME)
    // ===============================
    public function getDendaHitungAttribute(): float
    {
        return PajakService::hitungDenda($this);
    }

    // ===============================
    // RELATION
    // ===============================
    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
