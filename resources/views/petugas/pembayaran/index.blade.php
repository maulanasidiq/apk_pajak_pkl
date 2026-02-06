@extends('layouts.app-sidebar')
@section('title','Verifikasi Pembayaran Pajak')

@section('content')
<div class="space-y-6">
    {{-- HEADER SECTION --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Verifikasi Pembayaran</h1>
            <p class="text-sm text-gray-500">Tinjau bukti transfer dan validasi pengajuan pembayaran wajib pajak.</p>
        </div>
        <div class="bg-blue-50 text-blue-700 px-4 py-2 rounded-xl border border-blue-100 text-sm font-medium">
            Total Pengajuan: {{ $pajaks->count() }}
        </div>
    </div>

    {{-- TABLE SECTION --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
            <h3 class="font-bold text-gray-800">Daftar Pengajuan Pembayaran Pajak</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/30 text-gray-500 text-[10px] uppercase font-bold tracking-widest">
                    <tr>
                        <th class="px-6 py-4 border-b">Wajib Pajak</th>
                        <th class="px-6 py-4 border-b text-center">No Polisi / Tahun</th>
                        <th class="px-6 py-4 border-b">Rincian Nominal</th>
                        <th class="px-6 py-4 border-b text-center">Total Tagihan</th>
                        <th class="px-6 py-4 border-b text-center">Bukti Bayar</th>
                        <th class="px-6 py-4 border-b text-center">Konfirmasi Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($pajaks as $p)
                    @php
                    $denda = \App\Services\PajakService::hitungDenda($p);
                    $total = $p->nominal + $denda;
                    @endphp
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        {{-- WAJIB PAJAK --}}
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-900">{{ $p->kendaraan->user->name }}</div>
                            <div class="text-xs text-gray-500 italic">{{ $p->kendaraan->user->email }}</div>
                        </td>

                        {{-- KENDARAAN --}}
                        <td class="px-6 py-4 text-center">
                            <span class="font-mono font-bold text-gray-700 bg-gray-100 px-2 py-1 rounded block mb-1">
                                {{ $p->kendaraan->no_polisi }}
                            </span>
                            <span class="text-xs font-semibold text-gray-400">Tahun {{ $p->tahun_pajak }}</span>
                        </td>

                        {{-- NOMINAL & DENDA --}}
                        <td class="px-6 py-4">
                            <div class="flex flex-col gap-1 text-xs">
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Pokok:</span>
                                    <span class="font-medium text-gray-700">Rp {{ number_format($p->nominal,0,',','.') }}</span>
                                </div>
                                <div class="flex justify-between border-t border-gray-50 pt-1">
                                    <span class="text-gray-400">Denda:</span>
                                    <span class="font-bold text-red-500">+ Rp {{ number_format($denda,0,',','.') }}</span>
                                </div>
                            </div>
                        </td>

                        {{-- TOTAL --}}
                        <td class="px-6 py-4 text-center">
                            <div class="text-lg font-black text-blue-700">
                                Rp {{ number_format($total,0,',','.') }}
                            </div>
                        </td>

                        {{-- BUKTI --}}
                        <td class="px-6 py-4 text-center">
                            @if($p->bukti_pembayaran)
                            <a href="{{ asset('storage/'.$p->bukti_pembayaran) }}" target="_blank"
                                class="inline-flex items-center justify-center p-2 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-100 transition-colors tooltip" title="Klik untuk memperbesar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002-2z"></path>
                                </svg>
                            </a>
                            @else
                            <span class="text-[10px] font-bold text-gray-300 uppercase italic">Kosong</span>
                            @endif
                        </td>

                        {{-- AKSI --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                {{-- SETUJUI --}}
                                <form method="POST" action="{{ route('petugas.pembayaran.approve',$p) }}" onsubmit="return confirm('Setujui pembayaran ini?')">
                                    @csrf
                                    <button class="flex items-center px-3 py-1.5 bg-green-50 text-green-700 hover:bg-green-600 hover:text-white rounded-lg font-bold text-xs transition-all duration-200">
                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Setujui
                                    </button>
                                </form>

                                {{-- TOLAK --}}
                                <form method="POST" action="{{ route('petugas.pembayaran.reject',$p) }}" onsubmit="return confirm('Tolak pengajuan ini?')">
                                    @csrf
                                    <button class="flex items-center px-3 py-1.5 bg-red-50 text-red-700 hover:bg-red-600 hover:text-white rounded-lg font-bold text-xs transition-all duration-200">
                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center">
                                <svg class="w-16 h-16 text-gray-100 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <p class="text-gray-400 font-medium italic">Tidak ada pengajuan pembayaran yang perlu diverifikasi.</p>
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