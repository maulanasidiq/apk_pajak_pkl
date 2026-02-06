@extends('layouts.app-sidebar')
@section('title','Rekap Pajak Kendaraan')

@section('content')
<div class="space-y-6">
    {{-- HEADER SECTION --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Laporan Rekapitulasi Pajak</h1>
            <p class="text-sm text-gray-500">Analisis data transaksi pembayaran pajak kendaraan berdasarkan filter tertentu.</p>
        </div>

        {{-- EXPORT BUTTONS --}}
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.rekap-pajak.export.pdf', request()->query()) }}"
                class="inline-flex items-center px-4 py-2 bg-red-50 text-red-700 hover:bg-red-600 hover:text-white rounded-xl font-bold text-xs transition-all duration-200 border border-red-100 shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                </svg>
                Export PDF
            </a>

            <a href="{{ route('admin.rekap-pajak.export.excel', request()->query()) }}"
                class="inline-flex items-center px-4 py-2 bg-green-50 text-green-700 hover:bg-green-600 hover:text-white rounded-xl font-bold text-xs transition-all duration-200 border border-green-100 shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Export Excel
            </a>
        </div>
    </div>

    {{-- FILTER SECTION --}}
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end text-sm">
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2 tracking-widest">Tahun Pajak</label>
                <input type="number" name="tahun" placeholder="Contoh: 2025" value="{{ request('tahun') }}"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2 tracking-widest">Bulan Bayar</label>
                <select name="bulan" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all outline-none bg-white appearance-none">
                    <option value="">Semua Bulan</option>
                    @for($i=1;$i<=12;$i++)
                        <option value="{{ $i }}" {{ request('bulan') == $i ? 'selected' : '' }}>
                        {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                        </option>
                        @endfor
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2 tracking-widest">Jenis Kendaraan</label>
                <select name="jenis_kendaraan"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 bg-white">

                    <option value="">Semua Jenis Kendaraan</option>

                    @foreach($jenisList as $jenis)
                    <option value="{{ $jenis }}"
                        {{ request('jenis_kendaraan') == $jenis ? 'selected' : '' }}>
                        {{ $jenis }}
                    </option>
                    @endforeach
                </select>

            </div>

            <button class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-100 transition-all transform active:scale-95">
                Terapkan Filter
            </button>
        </form>
    </div>

    {{-- TABLE SECTION --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50 text-gray-500 text-[10px] uppercase font-bold tracking-widest">
                    <tr>
                        <th class="px-6 py-4 border-b">Wajib Pajak</th>
                        <th class="px-6 py-4 border-b text-center">No Polisi</th>
                        <th class="px-6 py-4 border-b text-center">Tahun</th>
                        <th class="px-6 py-4 border-b">Pajak Pokok</th>
                        <th class="px-6 py-4 border-b">Denda</th>
                        <th class="px-6 py-4 border-b text-right">Total Bayar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm italic">
                    @forelse($pajaks as $p)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-900 not-italic">{{ $p->kendaraan->user->name }}</div>
                            <div class="text-[10px] text-gray-400">{{ $p->kendaraan->user->email }}</div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="font-mono font-bold text-gray-700 bg-gray-100 px-2 py-1 rounded not-italic">
                                {{ $p->kendaraan->no_polisi }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center text-gray-500 font-medium">
                            {{ $p->tahun_pajak }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            Rp {{ number_format($p->nominal) }}
                        </td>
                        <td class="px-6 py-4 text-red-500 font-medium">
                            Rp {{ number_format($p->denda) }}
                        </td>
                        <td class="px-6 py-4 text-right font-black text-blue-700 not-italic">
                            Rp {{ number_format($p->nominal + $p->denda) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center text-gray-400">
                            Belum ada data transaksi untuk filter ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- REKAP SECTION --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Total Transaksi</p>
            <p class="text-2xl font-black text-gray-900">{{ $rekap['total_transaksi'] }}</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Total Pajak</p>
            <p class="text-2xl font-black text-gray-900">Rp {{ number_format($rekap['total_pajak']) }}</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Total Denda</p>
            <p class="text-2xl font-black text-red-600">Rp {{ number_format($rekap['total_denda']) }}</p>
        </div>
        <div class="bg-indigo-600 p-6 rounded-2xl shadow-xl shadow-indigo-100">
            <p class="text-[10px] font-bold text-indigo-200 uppercase tracking-widest mb-1">Total Pendapatan</p>
            <p class="text-2xl font-black text-white">Rp {{ number_format($rekap['total_bayar']) }}</p>
        </div>
    </div>
</div>
@endsection