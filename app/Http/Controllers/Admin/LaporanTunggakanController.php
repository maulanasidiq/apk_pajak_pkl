<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pajak;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\PajakService;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanTunggakanExport;

class LaporanTunggakanController extends Controller
{
    /* ===============================
     * HALAMAN LAPORAN
     * =============================== */
    public function index(Request $request)
    {
        $pajaks = $this->queryTunggakan($request)->get();

        $rekap = $this->buildRekap($pajaks);

        return view('admin.laporan-tunggakan.index', compact('pajaks', 'rekap'));
    }

    /* ===============================
     * EXPORT PDF PEMKO
     * =============================== */
    public function exportPdf(Request $request)
    {
        $pajaks = $this->queryTunggakan($request)->get();

        // PERBAIKAN: Hitung denda untuk setiap baris agar muncul di PDF
        foreach ($pajaks as $p) {
            $p->denda = \App\Services\PajakService::hitungDenda($p);
        }

        $rekap = $this->buildRekap($pajaks);

        $pdf = Pdf::loadView(
            'admin.laporan-tunggakan.pdf',
            compact('pajaks', 'rekap')
        )->setPaper('A4', 'landscape');

        return $pdf->download('Laporan_Tunggakan_Pajak_PEMKO.pdf');
    }

    /* ===============================
     * EXPORT EXCEL PEMKO
     * =============================== */
    public function exportExcel(Request $request)
    {
        return Excel::download(
            new LaporanTunggakanExport($request),
            'Laporan_Tunggakan_Pajak_PEMKO.xlsx'
        );
    }

    /* ===============================
     * QUERY DATA TUNGGAKAN
     * =============================== */
    private function queryTunggakan(Request $request)
    {
        return Pajak::with(['kendaraan.user'])
            ->whereIn('status', ['BELUM LUNAS', 'DITOLAK'])
            ->whereDate('tanggal_jatuh_tempo', '<', now())

            ->when(
                $request->tahun,
                fn($q) => $q->where('tahun_pajak', $request->tahun)
            )

            ->when(
                $request->jenis_kendaraan,
                fn($q) => $q->whereHas(
                    'kendaraan',
                    fn($k) => $k->where('jenis_kendaraan', $request->jenis_kendaraan)
                )
            );
    }

    /* ===============================
     * REKAP RESMI PEMERINTAH
     * =============================== */
    private function buildRekap($pajaks): array
    {
        $totalPajak = $pajaks->sum('nominal');

        $totalDenda = $pajaks->sum(
            fn($p) => PajakService::hitungDenda($p)
        );

        return [
            'total_unit'    => $pajaks->count(),      // ← FIX ERROR UTAMA
            'total_pajak'   => $totalPajak,
            'total_denda'   => $totalDenda,
            'total_piutang' => $totalPajak + $totalDenda,
        ];
    }
}
