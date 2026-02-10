<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class KendaraanController extends Controller
{
    /**
     * Menampilkan daftar kendaraan. 
     * Admin bisa melihat semua, User hanya miliknya.
     */
    public function index(Request $request)
    {
        $query = Kendaraan::with('user');

        // Filter data: Jika bukan admin, hanya ambil milik sendiri
        if (auth()->user()->role !== 'admin') {
            $query->where('user_id', auth()->id());
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_polisi', 'like', "%{$search}%")
                    ->orWhere('merk', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%")
                    // Pencarian ke tabel relasi User
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $kendaraans = $query->latest()->paginate(20);
        $kendaraans->appends($request->all());

        // PERBAIKAN DI SINI: Pisahkan View berdasarkan Role
        if (auth()->user()->role === 'admin') {
            return view('admin.kendaraan.index', compact('kendaraans')); // Halaman Inventaris Admin
        } else {
            return view('kendaraan.index', compact('kendaraans')); // Halaman Manajemen Kendaraan User
        }
    }
    /**
     * Detail Kendaraan: 403 diperbaiki di sini
     */
    public function show(Kendaraan $kendaraan)
    {
        // PERBAIKAN: Jika dia Admin, izinkan langsung. Jika bukan, baru cek kepemilikan.
        if (auth()->user()->role !== 'admin' && $kendaraan->user_id !== auth()->id()) {
            abort(403, 'Akses Ditolak');
        }

        return view('kendaraan.show', compact('kendaraan'));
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

        return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil ditambahkan');
    }

    public function edit(Kendaraan $kendaraan)
    {
        // PERBAIKAN: Admin bebas edit data manapun
        if (auth()->user()->role !== 'admin' && $kendaraan->user_id !== auth()->id()) {
            abort(403);
        }

        return view('kendaraan.edit', compact('kendaraan'));
    }

    public function update(Request $request, Kendaraan $kendaraan)
    {
        // PERBAIKAN: Admin bebas update data manapun
        if (auth()->user()->role !== 'admin' && $kendaraan->user_id !== auth()->id()) {
            abort(403);
        }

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

        return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil diperbarui');
    }

    public function destroy(Kendaraan $kendaraan)
    {
        // PERBAIKAN: Admin bebas hapus data manapun
        if (auth()->user()->role !== 'admin' && $kendaraan->user_id !== auth()->id()) {
            abort(403);
        }

        $kendaraan->delete();
        return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil dihapus');
    }

    public function exportPdf(Request $request)
    {
        $query = Kendaraan::with('user');

        // PERBAIKAN: Jika bukan admin, hanya ambil kendaraan milik user yang login
        // Ini agar user tidak bisa melihat/mencetak data milik orang lain
        if (auth()->user()->role !== 'admin') {
            $query->where('user_id', auth()->id());
        }

        // Filter pencarian tetap dipertahankan
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_polisi', 'like', "%{$search}%")
                    ->orWhere('merk', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%");
            });
        }

        $kendaraans = $query->orderBy('created_at', 'desc')->get();

        // Pilih view yang sesuai: 
        // Jika Admin cetak laporan inventaris besar, jika User cetak daftar aset pribadinya
        $view = auth()->user()->role === 'admin'
            ? 'admin.kendaraan.pdf-inventaris'
            : 'kendaraan.pdf-pribadi';

        $pdf = Pdf::loadView($view, compact('kendaraans'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('Laporan_Kendaraan_' . date('Y-m-d') . '.pdf');
    }
}
