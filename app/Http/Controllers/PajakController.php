<?php

namespace App\Http\Controllers;

use App\Models\Pajak;
use App\Models\Kendaraan;
use Illuminate\Http\Request;

class PajakController extends Controller
{
    /* ================= USER ================= */

    public function index()
    {
        $pajaks = Pajak::with('kendaraan')
            ->whereHas(
                'kendaraan',
                fn($q) =>
                $q->where('user_id', auth()->id())
            )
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
            'kendaraan_id' => 'required',
            'tahun_pajak' => 'required',
            'nominal' => 'required|numeric',
            'tanggal_jatuh_tempo' => 'required|date',
        ]);

        $pajak = Pajak::create([
            ...$request->except('status'),
            'status' => 'BELUM LUNAS',
        ]);

        \audit(
            'CREATE PAJAK',
            'PAJAK',
            $pajak->id,
            'Menambahkan pajak tahun ' . $pajak->tahun_pajak
        );

        return redirect()->route('pajak.index')
            ->with('success', 'Pajak berhasil ditambahkan');
    }

    public function edit(Pajak $pajak)
    {
        abort_if($pajak->kendaraan->user_id !== auth()->id(), 403);

        if ($pajak->status !== 'BELUM LUNAS') {
            abort(403);
        }

        $kendaraans = Kendaraan::where('user_id', auth()->id())->get();
        return view('pajak.edit', compact('pajak', 'kendaraans'));
    }

    public function update(Request $request, Pajak $pajak)
    {
        abort_if($pajak->kendaraan->user_id !== auth()->id(), 403);

        if ($pajak->status !== 'BELUM LUNAS') {
            abort(403);
        }

        $request->validate([
            'kendaraan_id' => 'required',
            'tahun_pajak' => 'required',
            'nominal' => 'required|numeric',
            'tanggal_jatuh_tempo' => 'required|date',
        ]);

        $pajak->update($request->except('status'));

        \audit(
            'UPDATE PAJAK',
            'PAJAK',
            $pajak->id,
            'Memperbarui pajak tahun ' . $pajak->tahun_pajak
        );

        return redirect()->route('pajak.index')
            ->with('success', 'Pajak diperbarui');
    }

    public function destroy(Pajak $pajak)
    {
        abort_if($pajak->kendaraan->user_id !== auth()->id(), 403);

        if ($pajak->status !== 'BELUM LUNAS') {
            abort(403);
        }

        \audit(
            'DELETE PAJAK',
            'PAJAK',
            $pajak->id,
            'Menghapus pajak tahun ' . $pajak->tahun_pajak
        );

        $pajak->delete();

        return back()->with('success', 'Pajak dihapus');
    }

    public function ajukan(Pajak $pajak)
    {
        abort_if($pajak->kendaraan->user_id !== auth()->id(), 403);

        if ($pajak->status !== 'BELUM LUNAS') {
            return back()->with('error', 'Status pajak tidak valid');
        }

        $pajak->update([
            'status' => 'MENUNGGU VERIFIKASI'
        ]);

        \audit(
            'AJUKAN PEMBAYARAN',
            'PAJAK',
            $pajak->id,
            'User mengajukan pembayaran pajak tahun ' . $pajak->tahun_pajak
        );

        return back()->with('success', 'Pembayaran diajukan');
    }

    public function riwayat()
    {
        $pajaks = Pajak::with('kendaraan')
            ->where('status', 'LUNAS')
            ->whereHas(
                'kendaraan',
                fn($q) =>
                $q->where('user_id', auth()->id())
            )
            ->orderBy('tanggal_bayar', 'desc')
            ->get();

        return view('pembayaran.index', compact('pajaks'));
    }

    /* ================= PETUGAS ================= */

    public function verifikasiIndex()
    {
        $pajaks = Pajak::with(['kendaraan', 'kendaraan.user'])
            ->where('status', 'MENUNGGU VERIFIKASI')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('petugas.pembayaran.index', compact('pajaks'));
    }

    public function approve(Pajak $pajak)
    {
        if ($pajak->status !== 'MENUNGGU VERIFIKASI') {
            return back()->with('error', 'Status tidak valid');
        }

        $pajak->update([
            'status' => 'LUNAS',
            'tanggal_bayar' => now(),
            'verified_by' => auth()->id(),
        ]);

        \audit(
            'VERIFIKASI PEMBAYARAN',
            'PAJAK',
            $pajak->id,
            'Petugas menyetujui pajak kendaraan ' . $pajak->kendaraan->no_polisi
        );

        return back()->with('success', 'Pembayaran diverifikasi');
    }

    public function reject(Pajak $pajak)
    {
        if ($pajak->status !== 'MENUNGGU VERIFIKASI') {
            return back()->with('error', 'Status tidak valid');
        }

        $pajak->update([
            'status' => 'DITOLAK',
            'verified_by' => auth()->id(),
        ]);

        \audit(
            'TOLAK PEMBAYARAN',
            'PAJAK',
            $pajak->id,
            'Petugas menolak pajak kendaraan ' . $pajak->kendaraan->no_polisi
        );

        return back()->with('success', 'Pembayaran ditolak');
    }
}
