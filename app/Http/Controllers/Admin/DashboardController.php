<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Kendaraan;
use App\Models\Pajak;
use App\Models\AuditLog;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalUser'      => User::where('role', 'user')->count(),
            'totalPetugas'   => User::where('role', 'petugas')->count(),
            'totalKendaraan' => Kendaraan::count(),
            'pajakMenunggu'  => Pajak::where('status', 'MENUNGGU VERIFIKASI')->count(),
            'auditLogs'      => AuditLog::latest()->limit(10)->get(),
        ]);
    }
}
