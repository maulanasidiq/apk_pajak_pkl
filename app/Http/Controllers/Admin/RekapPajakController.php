<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pajak;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RekapPajakExport;

class RekapPajakController extends Controller
{
    /* ===============================
     * HALAMAN REKAP PAJAK
     * =============================== */
    public function index(Request $request)
    {
        $pajaks = $this->baseQuery($request)
            ->orderByDesc('tanggal_bayar')
            ->get();

        $rekap = $this->buildRekap($pajaks);

        // AMBIL SEMUA JENIS KENDARAAN (BIAR FILTER STABIL)
        $jenisList = Pajak::with('kendaraan')
            ->where('status', 'LUNAS')
            ->get()
            ->pluck('kendaraan.jenis_kendaraan')
            ->unique()
            ->values();

        return view('admin.rekap-pajak.index', compact(
            'pajaks',
            'rekap',
            'jenisList'
        ));
    }

    /* ===============================
     * EXPORT PDF
     * =============================== */
    public function exportPdf(Request $request)
    {
        $data = $this->getFilteredData($request);

        $pdf = Pdf::loadView('admin.rekap-pajak.pdf', $data)
            ->setPaper('A4', 'landscape');

        return $pdf->download(
            'Laporan_Pajak_PEMKO_' . now()->format('Ymd_His') . '.pdf'
        );
    }

    /* ===============================
     * EXPORT EXCEL
     * =============================== */
    public function exportExcel(Request $request)
    {
        return Excel::download(
            new RekapPajakExport($request),
            'Laporan_Pajak_PEMKO_' . now()->format('Ymd_His') . '.xlsx'
        );
    }

    /* ===============================
     * QUERY DASAR + FILTER
     * =============================== */
    private function baseQuery(Request $request)
    {
        $query = Pajak::with(['kendaraan.user'])
            ->where('status', 'LUNAS');

        if ($request->filled('tahun')) {
            $query->where('tahun_pajak', $request->tahun);
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_bayar', $request->bulan);
        }

        if ($request->filled('jenis_kendaraan')) {
            $query->whereHas('kendaraan', function ($q) use ($request) {
                $q->where('jenis_kendaraan', $request->jenis_kendaraan);
            });
        }

        return $query;
    }

    /* ===============================
     * DATA UNTUK PDF
     * =============================== */
    private function getFilteredData(Request $request): array
    {
        $pajaks = $this->baseQuery($request)->get();

        return [
            'pajaks' => $pajaks,
            'rekap'  => $this->buildRekap($pajaks),
            'filter' => $request->only(['tahun', 'bulan', 'jenis_kendaraan']),
        ];
    }

    /* ===============================
     * HITUNG REKAP
     * =============================== */
    private function buildRekap($pajaks): array
    {
        return [
            'total_transaksi' => $pajaks->count(),
            'total_pajak'     => $pajaks->sum('nominal'),
            'total_denda'     => $pajaks->sum('denda'),
            'total_bayar'     => $pajaks->sum(
                fn($p) => $p->nominal + $p->denda
            ),
        ];
    }
}
