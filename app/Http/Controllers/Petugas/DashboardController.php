<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Pajak;

class DashboardController extends Controller
{
    public function index()
    {
        return view('petugas.dashboard', [
            'menunggu' => Pajak::where('status', 'MENUNGGU VERIFIKASI')->count(),
            'lunasHariIni' => Pajak::where('status', 'LUNAS')
                ->whereDate('tanggal_bayar', now())
                ->count(),
            'totalLunas' => Pajak::where('status', 'LUNAS')->count(),
            'totalDitolak' => Pajak::where('status', 'DITOLAK')->count(),
        ]);
    }
}
