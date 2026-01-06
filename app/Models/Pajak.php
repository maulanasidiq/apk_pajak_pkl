<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pajak extends Model
{
    use HasFactory;

    protected $fillable = [
        'kendaraan_id',
        'tahun_pajak',
        'nominal',
        'denda',
        'tanggal_jatuh_tempo',
        'tanggal_bayar',
        'status',
    ];

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class);
    }

    protected $casts = [
        'tanggal_bayar' => 'date',
        'tanggal_jatuh_tempo' => 'date',
    ];
}
