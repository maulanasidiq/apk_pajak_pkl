<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    public function index()
    {
        $kendaraans = Kendaraan::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('kendaraan.index', compact('kendaraans'));
    }

    public function create()
    {
        return view('kendaraan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_polisi' => 'required|unique:kendaraans,no_polisi',
            'jenis_kendaraan' => 'required|in:Motor,Mobil,Truk,Bus',
            'merk' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'tahun' => 'required|digits:4',
            'warna' => 'required|string|max:50',
        ]);

        Kendaraan::create([
            'user_id' => auth()->id(),
            'no_polisi' => strtoupper($request->no_polisi),
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'merk' => $request->merk,
            'model' => $request->model,
            'tahun' => $request->tahun,
            'warna' => $request->warna,
        ]);

        return redirect()
            ->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil ditambahkan');
    }

    public function edit(Kendaraan $kendaraan)
    {
        abort_if($kendaraan->user_id !== auth()->id(), 403);

        return view('kendaraan.edit', compact('kendaraan'));
    }

    public function update(Request $request, Kendaraan $kendaraan)
    {
        abort_if($kendaraan->user_id !== auth()->id(), 403);

        $request->validate([
            'no_polisi' => 'required|unique:kendaraans,no_polisi,' . $kendaraan->id,
            'jenis_kendaraan' => 'required|in:Motor,Mobil,Truk,Bus',
            'merk' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'tahun' => 'required|digits:4',
            'warna' => 'required|string|max:50',
        ]);

        $kendaraan->update([
            'no_polisi' => strtoupper($request->no_polisi),
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'merk' => $request->merk,
            'model' => $request->model,
            'tahun' => $request->tahun,
            'warna' => $request->warna,
        ]);

        return redirect()
            ->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil diperbarui');
    }

    public function destroy(Kendaraan $kendaraan)
    {
        abort_if($kendaraan->user_id !== auth()->id(), 403);

        $kendaraan->delete();

        return redirect()
            ->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil dihapus');
    }
}
