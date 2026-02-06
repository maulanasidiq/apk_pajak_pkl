@extends('layouts.app-sidebar')
@section('title', 'Riwayat Pembayaran')

@section('content')
<div class="space-y-6">
    {{-- HEADER SECTION --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Riwayat Pembayaran</h1>
            <p class="text-sm text-gray-500">Daftar transaksi pembayaran pajak yang telah berhasil diverifikasi oleh sistem.</p>
        </div>
    </div>

    {{-- TABLE SECTION --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex items-center">
            <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h3 class="font-bold text-gray-800">Riwayat Pembayaran Pajak</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/30 text-gray-500 text-xs uppercase font-semibold tracking-wider">
                    <tr>
                        <th class="px-6 py-4 border-b">No Polisi</th>
                        <th class="px-6 py-4 border-b text-center">Tahun</th>
                        <th class="px-6 py-4 border-b">Nominal Pokok</th>
                        <th class="px-6 py-4 border-b">Denda</th>
                        <th class="px-6 py-4 border-b">Total Bayar</th>
                        <th class="px-6 py-4 border-b text-center">Tanggal Bayar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($pajaks as $p)
                    <tr class="hover:bg-green-50/30 transition-colors">
                        <td class="px-6 py-4">
                            <span class="font-mono font-bold text-gray-700 bg-gray-100 px-2 py-1 rounded border border-gray-200">
                                {{ $p->kendaraan->no_polisi }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center text-gray-600 font-medium">
                            {{ $p->tahun_pajak }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            Rp {{ number_format($p->nominal, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-red-500">
                            Rp {{ number_format($p->denda, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-green-700">
                                Rp {{ number_format($p->nominal + $p->denda, 0, ',', '.') }}
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="inline-flex items-center text-gray-500">
                                <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                {{ $p->tanggal_bayar?->format('d M Y') }}
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 text-gray-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="text-base font-medium">Belum ada riwayat pembayaran</p>
                                <p class="text-xs">Transaksi yang lunas akan muncul di sini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection