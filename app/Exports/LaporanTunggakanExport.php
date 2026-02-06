<?php

namespace App\Exports;

use App\Models\Pajak;
use App\Services\PajakService;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class LaporanTunggakanExport implements FromView
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function view(): View
    {
        $query = Pajak::with(['kendaraan.user'])
            ->whereIn('status', ['BELUM LUNAS', 'DITOLAK'])
            ->whereDate('tanggal_jatuh_tempo', '<', now());

        if ($this->request->filled('tahun')) {
            $query->where('tahun_pajak', $this->request->tahun);
        }

        if ($this->request->filled('jenis_kendaraan')) {
            $query->whereHas('kendaraan', function ($q) {
                $q->where('jenis_kendaraan', request('jenis_kendaraan'));
            });
        }

        $pajaks = $query->get();

        // ✅ WAJIB ADA REKAP
        $rekap = [
            'total_pajak' => $pajaks->sum('nominal'),
            'total_denda' => $pajaks->sum(
                fn($p) => PajakService::hitungDenda($p)
            ),
            'total_piutang' => $pajaks->sum(
                fn($p) => $p->nominal + PajakService::hitungDenda($p)
            ),
        ];

        return view('admin.laporan-tunggakan.excel', [
            'pajaks' => $pajaks,
            'rekap'  => $rekap, // ✅ INI YANG TADI KURANG
        ]);
    }
}
