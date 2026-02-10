<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user');

        // Filter Pencarian (Nama/Deskripsi)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter Aksi - Gunakan UPPER untuk keamanan data
        if ($request->filled('action')) {
            // Ini memastikan 'create' atau 'CREATE' tetap terbaca jika di database hurufnya berbeda
            $query->whereRaw('UPPER(action) = ?', [strtoupper($request->action)]);
        }

        $logs = $query->latest()->paginate(20);

        // Sangat Penting: Agar filter tidak hilang saat klik pagination halaman 2, 3, dst
        $logs->appends($request->all());

        return view('admin.audit-log.index', compact('logs'));
    }

    public function exportPdf(Request $request) // Tambahkan parameter Request $request
    {
        $query = AuditLog::with('user');

        // 1. Tangkap filter yang sama dengan fungsi index
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // 2. Ambil data hasil filter
        $logs = $query->orderBy('created_at', 'desc')->get();

        // 3. Render ke PDF
        $pdf = Pdf::loadView('admin.audit-log.pdf', compact('logs'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('Laporan_Audit_Log_' . date('Y-m-d') . '.pdf');
    }
}
