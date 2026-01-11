<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Pajak;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $totalKendaraan = Kendaraan::where('user_id', $userId)->count();

        $pajakMenunggu = Pajak::whereHas('kendaraan', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->where('status', 'MENUNGGU VERIFIKASI')->count();

        $pajakLunas = Pajak::whereHas('kendaraan', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->where('status', 'LUNAS')->count();

        $pajaks = Pajak::with('kendaraan')
            ->whereHas('kendaraan', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->orderBy('tahun_pajak', 'desc')
            ->get();

        return view('dashboard.index', compact(
            'totalKendaraan',
            'pajakMenunggu',
            'pajakLunas',
            'pajaks'
        ));
    }
}
