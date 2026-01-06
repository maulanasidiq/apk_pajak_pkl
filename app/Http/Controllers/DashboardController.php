<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Pajak;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $totalKendaraan = Kendaraan::where('user_id', $userId)->count();

        $totalPajak = Pajak::whereHas(
            'kendaraan',
            fn($q) =>
            $q->where('user_id', $userId)
        )->count();

        $pajakLunas = Pajak::where('status', 'LUNAS')
            ->whereHas(
                'kendaraan',
                fn($q) =>
                $q->where('user_id', $userId)
            )->count();

        $pajakBelum = Pajak::where('status', 'BELUM')
            ->whereHas(
                'kendaraan',
                fn($q) =>
                $q->where('user_id', $userId)
            )->count();

        // Chart Pajak per Tahun
        $pajakPerTahun = Pajak::selectRaw('tahun_pajak, COUNT(*) as total')
            ->whereHas(
                'kendaraan',
                fn($q) =>
                $q->where('user_id', $userId)
            )
            ->groupBy('tahun_pajak')
            ->orderBy('tahun_pajak')
            ->get();

        return view('dashboard.index', compact(
            'totalKendaraan',
            'totalPajak',
            'pajakLunas',
            'pajakBelum',
            'pajakPerTahun'
        ));
    }
}
