@extends('layouts.app-sidebar')
@section('title','Dashboard Wajib Pajak')

@section('content')

{{-- RINGKASAN --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

    <div class="bg-white p-5 rounded-xl shadow">
        <p class="text-sm text-gray-500">Total Kendaraan</p>
        <p class="text-2xl font-bold">{{ $totalKendaraan }}</p>
    </div>

    <div class="bg-yellow-100 p-5 rounded-xl shadow">
        <p class="text-sm text-gray-700">Menunggu Verifikasi</p>
        <p class="text-2xl font-bold">{{ $pajakMenunggu }}</p>
    </div>

    <div class="bg-green-100 p-5 rounded-xl shadow">
        <p class="text-sm text-gray-700">Pajak Lunas</p>
        <p class="text-2xl font-bold">{{ $pajakLunas }}</p>
    </div>

</div>

{{-- PESAN RESMI --}}
<div class="bg-blue-50 border border-blue-200 p-4 rounded mb-6 text-sm text-blue-800">
    Pembayaran pajak akan diproses setelah dilakukan verifikasi oleh petugas.
    Status pembayaran dapat dipantau melalui tabel di bawah ini.
</div>

{{-- TABEL PAJAK --}}
<div class="bg-white p-6 rounded-xl shadow">
    <h3 class="font-semibold mb-4">Status Pajak Kendaraan</h3>

    <table class="w-full border text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="border p-2">No Polisi</th>
                <th class="border p-2">Tahun</th>
                <th class="border p-2">Nominal</th>
                <th class="border p-2">Status</th>
                <th class="border p-2">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pajaks as $p)
            <tr>
                <td class="border p-2">{{ $p->kendaraan->no_polisi }}</td>
                <td class="border p-2">{{ $p->tahun_pajak }}</td>
                <td class="border p-2">
                    Rp {{ number_format($p->nominal,0,',','.') }}
                </td>
                <td class="border p-2">
                    <span class="px-2 py-1 rounded text-white text-xs
                        @if($p->status=='LUNAS') bg-green-600
                        @elseif($p->status=='MENUNGGU VERIFIKASI') bg-yellow-600
                        @elseif($p->status=='DITOLAK') bg-red-600
                        @else bg-gray-600 @endif">
                        {{ $p->status }}
                    </span>
                </td>
                <td class="border p-2 text-gray-600">
                    @if($p->status=='MENUNGGU VERIFIKASI')
                    Sedang menunggu proses verifikasi petugas
                    @elseif($p->status=='LUNAS')
                    Pembayaran telah diverifikasi
                    @elseif($p->status=='DITOLAK')
                    Pembayaran ditolak, silakan hubungi petugas
                    @else
                    Pajak belum dibayarkan
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center p-4 text-gray-500">
                    Data pajak belum tersedia
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection