<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StatistikJenisExport;
use Barryvdh\DomPDF\Facade\Pdf;

class StatistikJenisController extends Controller
{
    private function getStatistikData()
    {
        return DB::table('pajaks')
            ->join('kendaraans', 'pajaks.kendaraan_id', '=', 'kendaraans.id')
            ->select(
                'kendaraans.jenis_kendaraan',
                DB::raw('count(*) as jumlah_unit'),
                DB::raw('sum(nominal) as total_nominal'),
                DB::raw('sum(denda) as total_denda')
            )
            ->groupBy('kendaraans.jenis_kendaraan')
            ->get();
    }

    public function index()
    {
        $statistik = $this->getStatistikData();
        return view('admin.statistik-jenis.index', compact('statistik'));
    }

    public function exportExcel()
    {
        return Excel::download(new StatistikJenisExport($this->getStatistikData()), 'statistik-kendaraan-bjm.xlsx');
    }

    public function exportPdf()
    {
        $statistik = DB::table('pajaks')
            ->join('kendaraans', 'pajaks.kendaraan_id', '=', 'kendaraans.id')
            ->select(
                'kendaraans.jenis_kendaraan',
                DB::raw('count(*) as jumlah_unit'),
                DB::raw('sum(nominal) as total_nominal'),
                DB::raw('sum(denda) as total_denda')
            )
            ->groupBy('kendaraans.jenis_kendaraan')
            ->get();

        // Mengatur ukuran kertas A4 potrait
        $pdf = Pdf::loadView('admin.statistik-jenis.pdf', compact('statistik'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Laporan_Statistik_Kendaraan_Diskominfotik.pdf');
    }
}
