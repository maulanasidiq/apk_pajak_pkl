<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class KinerjaPetugasController extends Controller
{
    public function index()
    {
        // Mengambil data petugas dan menghitung pajak yang mereka verifikasi
        $kinerja = User::where('role', 'petugas')
            ->withCount([
                'verifiedPajaks as total_setuju' => function ($query) {
                    $query->where('status', 'LUNAS');
                },
                'verifiedPajaks as total_tolak' => function ($query) {
                    $query->where('status', 'DITOLAK');
                }
            ])
            ->get();

        return view('admin.kinerja-petugas.index', compact('kinerja'));
    }
}
