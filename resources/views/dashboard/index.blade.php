@extends('layouts.app-sidebar')
@section('title','Dashboard Wajib Pajak')

@section('content')

<div class="space-y-8">
    {{-- HEADER SECTION --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Ringkasan Pajak</h1>
            <p class="text-sm text-gray-500">Pantau status pajak kendaraan Anda dalam satu tempat.</p>
        </div>
    </div>

    {{-- STATS CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
            <div class="p-3 bg-blue-50 rounded-lg">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Total Kendaraan</p>
                <p class="text-3xl font-bold text-gray-900">{{ $totalKendaraan }}</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
            <div class="p-3 bg-yellow-50 rounded-lg">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Menunggu Verifikasi</p>
                <p class="text-3xl font-bold text-gray-900">{{ $pajakMenunggu }}</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
            <div class="p-3 bg-green-50 rounded-lg">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Pajak Lunas</p>
                <p class="text-3xl font-bold text-gray-900">{{ $pajakLunas }}</p>
            </div>
        </div>
    </div>

    {{-- ALERT MESSAGE --}}
    <div class="flex items-start p-4 bg-indigo-50 border-l-4 border-indigo-500 rounded-r-lg shadow-sm">
        <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
        </div>
        <div class="ml-3">
            <p class="text-sm text-indigo-800 leading-relaxed">
                <span class="font-bold">Informasi:</span> Pembayaran pajak akan diproses setelah dilakukan verifikasi oleh petugas. Silakan pantau status Anda pada tabel di bawah secara berkala.
            </p>
        </div>
    </div>

    {{-- TABLE SECTION --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-bold text-gray-800">Status Pajak Kendaraan</h3>
            <span class="bg-gray-100 text-gray-600 text-xs font-semibold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Terbaru</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50/50 text-gray-500 text-xs uppercase font-semibold tracking-wider">
                    <tr>
                        <th class="px-6 py-4">No Polisi</th>
                        <th class="px-6 py-4">Tahun Pajak</th>
                        <th class="px-6 py-4">Nominal</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($pajaks as $p)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $p->kendaraan->no_polisi }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $p->tahun_pajak }}</td>
                        <td class="px-6 py-4 font-semibold text-gray-900">
                            Rp {{ number_format($p->nominal,0,',','.') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase
                                @if($p->status=='LUNAS') bg-green-100 text-green-700
                                @elseif($p->status=='MENUNGGU VERIFIKASI') bg-yellow-100 text-yellow-700
                                @elseif($p->status=='DITOLAK') bg-red-100 text-red-700
                                @else bg-gray-100 text-gray-700 @endif">
                                {{ $p->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-500 italic">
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
                        <td colspan="5" class="px-6 py-10 text-center text-gray-400">
                            <svg class="mx-auto h-12 w-12 text-gray-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <p>Data pajak belum tersedia</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection