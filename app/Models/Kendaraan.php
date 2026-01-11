<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    protected $fillable = [
        'user_id',
        'no_polisi',
        'merk',
        'model',
        'tahun',
        'warna'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pajaks()
    {
        return $this->hasMany(Pajak::class);
    }
}
