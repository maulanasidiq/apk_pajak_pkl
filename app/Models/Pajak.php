<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pajak extends Model
{
    protected $fillable = [
        'kendaraan_id',
        'tahun_pajak',
        'nominal',
        'tanggal_jatuh_tempo',
        'status',
        'tanggal_bayar',
        'verified_by'
    ];

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
