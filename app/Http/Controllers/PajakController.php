<?php

namespace App\Http\Controllers;

use App\Models\Pajak;
use App\Models\Kendaraan;
use Illuminate\Http\Request;

class PajakController extends Controller
{
    public function index()
    {
        $pajaks = Pajak::with('kendaraan')
            ->whereHas('kendaraan', fn($q) => $q->where('user_id', auth()->id()))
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
            'denda' => 'nullable|numeric',
            'tanggal_jatuh_tempo' => 'required|date',
        ]);

        Pajak::create([
            ...$request->all(),
            'status' => 'BELUM',
        ]);

        return redirect()->route('pajak.index')->with('success', 'Pajak berhasil ditambahkan');
    }

    public function edit(Pajak $pajak)
    {
        abort_if($pajak->kendaraan->user_id !== auth()->id(), 403);
        $kendaraans = Kendaraan::where('user_id', auth()->id())->get();
        return view('pajak.edit', compact('pajak', 'kendaraans'));
    }

    public function update(Request $request, Pajak $pajak)
    {
        abort_if($pajak->kendaraan->user_id !== auth()->id(), 403);

        $request->validate([
            'kendaraan_id' => 'required',
            'tahun_pajak' => 'required',
            'nominal' => 'required|numeric',
            'denda' => 'nullable|numeric',
            'tanggal_jatuh_tempo' => 'required|date',
            'status' => 'required',
        ]);

        $pajak->update($request->all());

        return redirect()->route('pajak.index')->with('success', 'Pajak diperbarui');
    }

    public function destroy(Pajak $pajak)
    {
        abort_if($pajak->kendaraan->user_id !== auth()->id(), 403);
        $pajak->delete();

        return back()->with('success', 'Pajak dihapus');
    }

    public function bayar(Pajak $pajak)
    {
        // keamanan: hanya pemilik kendaraan
        abort_if($pajak->kendaraan->user_id !== auth()->id(), 403);

        // cegah bayar ulang
        if ($pajak->status === 'LUNAS') {
            return back()->with('error', 'Pajak sudah lunas');
        }

        $pajak->update([
            'status' => 'LUNAS',
            'tanggal_bayar' => now(),
        ]);

        return redirect()->route('pajak.index')
            ->with('success', 'Pajak berhasil dibayar');
    }

    public function riwayat()
    {
        $pajaks = Pajak::with('kendaraan')
            ->where('status', 'LUNAS')
            ->whereHas('kendaraan', function ($q) {
                $q->where('user_id', auth()->id());
            })
            ->orderBy('tanggal_bayar', 'desc')
            ->get();

        return view('pembayaran.index', compact('pajaks'));
    }
}
