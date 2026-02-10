<?php

namespace App\Http\Controllers;

use App\Models\Pajak;
use App\Models\Kendaraan;
use App\Services\PajakService;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class PajakController extends Controller
{
    /* =====================================================
     | USER (WAJIB PAJAK)
     ===================================================== */

    public function index()
    {
        $pajaks = Pajak::with('kendaraan')
            ->whereHas(
                'kendaraan',
                fn($q) =>
                $q->where('user_id', auth()->id())
            )
            ->orderByDesc('tahun_pajak')
            ->get();

        return view('pajak.index', compact('pajaks'));
    }

    public function create()
    {
        $kendaraans = Kendaraan::where('user_id', auth()->id())->get();
        return view('pajak.create', compact('kendaraans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kendaraan_id' => 'required|exists:kendaraans,id',
            'tahun_pajak'  => 'required|digits:4|integer|min:2000|max:' . (now()->year + 1),
            'nominal'      => 'required|numeric|min:0',
        ]);

        // JATUH TEMPO OTOMATIS → 31 MARET TAHUN PAJAK
        $jatuhTempo = Carbon::createFromDate(
            $request->tahun_pajak,
            3,
            31
        );

        $pajak = Pajak::create([
            'kendaraan_id'        => $request->kendaraan_id,
            'tahun_pajak'         => $request->tahun_pajak,
            'nominal'             => $request->nominal,
            'tanggal_jatuh_tempo' => $jatuhTempo,
            'status'              => 'BELUM LUNAS',
            'denda'               => 0,
        ]);

        audit(
            'CREATE PAJAK',
            'PAJAK',
            $pajak->id,
            'Pajak tahun ' . $pajak->tahun_pajak . ' dibuat'
        );

        return redirect()
            ->route('pajak.index')
            ->with('success', 'Pajak berhasil ditambahkan');
    }

    public function edit(Pajak $pajak)
    {
        abort_if(
            $pajak->kendaraan->user_id !== auth()->id(),
            403,
            'Akses ditolak'
        );

        abort_if(
            $pajak->status !== 'BELUM LUNAS',
            403,
            'Pajak sudah diproses'
        );

        $kendaraans = Kendaraan::where('user_id', auth()->id())->get();

        return view('pajak.edit', compact('pajak', 'kendaraans'));
    }

    public function update(Request $request, Pajak $pajak)
    {
        abort_if(
            $pajak->kendaraan->user_id !== auth()->id(),
            403,
            'Akses ditolak'
        );

        abort_if(
            $pajak->status !== 'BELUM LUNAS',
            403,
            'Pajak sudah diproses'
        );

        $request->validate([
            'kendaraan_id' => 'required|exists:kendaraans,id',
            'tahun_pajak'  => 'required|digits:4|integer|min:2000|max:' . (now()->year + 1),
            'nominal'      => 'required|numeric|min:0',
        ]);

        $jatuhTempo = Carbon::createFromDate(
            $request->tahun_pajak,
            3,
            31
        );

        $pajak->update([
            'kendaraan_id'        => $request->kendaraan_id,
            'tahun_pajak'         => $request->tahun_pajak,
            'nominal'             => $request->nominal,
            'tanggal_jatuh_tempo' => $jatuhTempo,
        ]);

        audit(
            'UPDATE PAJAK',
            'PAJAK',
            $pajak->id,
            'Pajak tahun ' . $pajak->tahun_pajak . ' diperbarui'
        );

        return redirect()
            ->route('pajak.index')
            ->with('success', 'Pajak diperbarui');
    }

    public function destroy(Pajak $pajak)
    {
        abort_if(
            $pajak->kendaraan->user_id !== auth()->id(),
            403
        );

        abort_if(
            $pajak->status !== 'BELUM LUNAS',
            403
        );

        audit(
            'DELETE PAJAK',
            'PAJAK',
            $pajak->id,
            'Pajak tahun ' . $pajak->tahun_pajak . ' dihapus'
        );

        $pajak->delete();

        return back()->with('success', 'Pajak dihapus');
    }

    public function ajukan(Pajak $pajak)
    {
        abort_if(
            $pajak->kendaraan->user_id !== auth()->id(),
            403
        );

        abort_if(
            $pajak->status !== 'BELUM LUNAS',
            403
        );

        $pajak->update([
            'status' => 'MENUNGGU VERIFIKASI'
        ]);

        audit(
            'AJUKAN PEMBAYARAN',
            'PAJAK',
            $pajak->id,
            'User mengajukan pembayaran pajak'
        );

        return back()->with('success', 'Pembayaran diajukan');
    }

    public function uploadBukti(Request $request, Pajak $pajak)
    {
        abort_if($pajak->kendaraan->user_id !== auth()->id(), 403);
        abort_if($pajak->status !== 'BELUM LUNAS', 403);

        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $file = $request->file('bukti_pembayaran');
        $path = $file->store('bukti-pembayaran', 'public');

        $pajak->update([
            'bukti_pembayaran' => $path,
            'status' => 'MENUNGGU VERIFIKASI',
        ]);

        audit(
            'UPLOAD BUKTI PEMBAYARAN',
            'PAJAK',
            $pajak->id,
            'User mengupload bukti pembayaran'
        );

        return back()->with('success', 'Bukti pembayaran berhasil diupload');
    }

    /* =====================================================
    | PETUGAS
     ===================================================== */

    public function verifikasiIndex()
    {
        $pajaks = Pajak::with(['kendaraan', 'kendaraan.user'])
            ->where('status', 'MENUNGGU VERIFIKASI')
            ->orderByDesc('updated_at')
            ->get();

        return view('petugas.pembayaran.index', compact('pajaks'));
    }

    public function approve(Pajak $pajak)
    {
        abort_if(
            $pajak->status !== 'MENUNGGU VERIFIKASI',
            403
        );

        $denda = PajakService::hitungDenda($pajak);
        $ntpd  = $this->generateNtpd($pajak);

        $pajak->update([
            'status'        => 'LUNAS',
            'tanggal_bayar' => now(),
            'denda'         => $denda,
            'ntpd'          => $ntpd,
            'verified_by'   => auth()->id(),
        ]);

        audit(
            'VERIFIKASI PEMBAYARAN',
            'PAJAK',
            $pajak->id,
            'Pembayaran diverifikasi (NTPD: ' . $ntpd . ')'
        );

        return back()->with('success', 'Pembayaran diverifikasi');
    }

    public function reject(Pajak $pajak)
    {
        abort_if(
            $pajak->status !== 'MENUNGGU VERIFIKASI',
            403
        );

        $pajak->update([
            'status'      => 'DITOLAK',
            'verified_by' => auth()->id(),
        ]);

        audit(
            'TOLAK PEMBAYARAN',
            'PAJAK',
            $pajak->id,
            'Pembayaran ditolak petugas'
        );

        return back()->with('success', 'Pembayaran ditolak');
    }

    public function riwayat()
    {
        $pajaks = Pajak::with('kendaraan')
            ->where('status', 'LUNAS')
            ->whereHas('kendaraan', function ($q) {
                $q->where('user_id', auth()->id());
            })
            ->orderByDesc('tanggal_bayar')
            ->get();

        return view('pembayaran.index', compact('pajaks'));
    }


    /* =====================================================
     | HELPER
     ===================================================== */

    private function generateNtpd(Pajak $pajak): string
    {
        $tahun = $pajak->tahun_pajak;

        $last = Pajak::where('tahun_pajak', $tahun)
            ->whereNotNull('ntpd')
            ->orderByDesc('id')
            ->first();

        $lastNumber = 0;

        if ($last && preg_match('/PKB-\d{4}-(\d+)/', $last->ntpd, $match)) {
            $lastNumber = (int) $match[1];
        }

        return sprintf(
            'PKB-%s-%06d',
            $tahun,
            $lastNumber + 1
        );
    }

    // app/Http/Controllers/PajakController.php

    public function cetakSKLP($id)
    {
        // Cek Keamanan: Harus milik user yang login DAN statusnya LUNAS
        $pajak = Pajak::with(['kendaraan', 'kendaraan.user'])
            ->where('id', $id)
            ->where('status', 'LUNAS') // Sesuaikan dengan enum status di database Anda
            ->whereHas('kendaraan', function ($q) {
                $q->where('user_id', auth()->id());
            })
            ->firstOrFail();

        // Load PDF (Pastikan library PDF sudah terinstall)
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pajak.sklp_pdf', compact('pajak'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream("SKLP_{$pajak->kendaraan->no_polisi}.pdf");
    }
}
