<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KendaraanController extends Controller
{
    public function index()
    {
        $kendaraans = Kendaraan::where('user_id', Auth::id())->get();
        return view('kendaraan.index', compact('kendaraans'));
    }

    public function create()
    {
        return view('kendaraan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_polisi' => 'required|unique:kendaraans',
            'jenis_kendaraan' => 'required',
            'merk' => 'required',
            'model' => 'required',
            'tahun' => 'required|digits:4',
            'warna' => 'required',
        ]);

        Kendaraan::create([
            'user_id' => Auth::id(),
            ...$request->only([
                'no_polisi',
                'jenis_kendaraan',
                'merk',
                'model',
                'tahun',
                'warna'
            ])
        ]);

        return redirect()->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil ditambahkan');
    }

    public function edit(Kendaraan $kendaraan)
    {
        // keamanan: hanya pemilik yang boleh edit
        if ($kendaraan->user_id !== auth()->id()) {
            abort(403);
        }

        return view('kendaraan.edit', compact('kendaraan'));
    }

    public function update(Request $request, Kendaraan $kendaraan)
    {
        if ($kendaraan->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'no_polisi' => 'required|unique:kendaraans,no_polisi,' . $kendaraan->id,
            'jenis_kendaraan' => 'required',
            'merk' => 'required',
            'model' => 'required',
            'tahun' => 'required|digits:4',
            'warna' => 'required',
        ]);

        $kendaraan->update($request->only([
            'no_polisi',
            'jenis_kendaraan',
            'merk',
            'model',
            'tahun',
            'warna',
        ]));

        return redirect()->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil diperbarui');
    }

    public function destroy(Kendaraan $kendaraan)
    {
        if ($kendaraan->user_id !== auth()->id()) {
            abort(403);
        }

        $kendaraan->delete();

        return redirect()->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil dihapus');
    }
}
