<?php

namespace App\Exports;

use App\Models\Pajak;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromView;

class RekapPajakExport implements FromView
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function view(): View
    {
        $query = Pajak::with(['kendaraan.user'])
            ->where('status', 'LUNAS');

        // ================= FILTER =================
        if ($this->request->filled('tahun')) {
            $query->where('tahun_pajak', $this->request->tahun);
        }

        if ($this->request->filled('bulan')) {
            $query->whereMonth('tanggal_bayar', $this->request->bulan);
        }

        if ($this->request->filled('jenis_kendaraan')) {
            $query->whereHas('kendaraan', function ($q) {
                $q->where('jenis_kendaraan', $this->request->jenis_kendaraan);
            });
        }

        $pajaks = $query->orderBy('tanggal_bayar')->get();

        // ================= REKAP =================
        $rekap = [
            'total_transaksi' => $pajaks->count(),
            'total_pajak'     => $pajaks->sum('nominal'),
            'total_denda'     => $pajaks->sum('denda'),
            'total_bayar'     => $pajaks->sum(fn($p) => $p->nominal + $p->denda),
        ];

        return view('admin.rekap-pajak.excel', [
            'pajaks' => $pajaks,
            'rekap'  => $rekap,
        ]);
    }
}
