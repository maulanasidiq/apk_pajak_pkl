@extends('layouts.app-sidebar')
@section('title', 'Statistik Jenis Kendaraan')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-800 tracking-tight">Statistik Jenis Kendaraan</h1>
            <p class="text-sm text-gray-500 font-medium">Monitoring populasi unit dan kontribusi pajak daerah.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.statistik-jenis.pdf') }}" class="inline-flex items-center px-4 py-2 bg-red-50 text-red-700 hover:bg-red-600 hover:text-white rounded-xl font-bold text-xs border border-red-100 transition-all shadow-sm">
                📄 Export PDF
            </a>
            <a href="{{ route('admin.statistik-jenis.excel') }}" class="inline-flex items-center px-4 py-2 bg-green-50 text-green-700 hover:bg-green-600 hover:text-white rounded-xl font-bold text-xs border border-green-100 transition-all shadow-sm">
                📊 Export Excel
            </a>
        </div>
    </div>

    {{-- Statistik Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($statistik as $s)
        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 relative overflow-hidden group">
            {{-- Background Icon Dekoratif --}}
            <div class="absolute -right-4 -bottom-4 opacity-5 group-hover:opacity-10 transition-opacity">
                <svg class="w-32 h-32 text-gray-900" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z" />
                </svg>
            </div>

            <p class="text-[10px] font-black text-blue-600 uppercase tracking-[0.2em] mb-2">{{ $s->jenis_kendaraan }}</p>
            <h3 class="text-4xl font-black text-gray-900 leading-none mb-4 tracking-tighter">
                {{ number_format($s->jumlah_unit) }}
                <span class="text-xs text-gray-400 uppercase tracking-widest font-medium">Unit</span>
            </h3>

            <div class="space-y-3 pt-4 border-t border-gray-50">
                <div class="flex justify-between items-center">
                    <span class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Pokok Pajak</span>
                    <span class="text-sm font-black text-gray-800 italic">Rp {{ number_format($s->total_nominal) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Total Denda</span>
                    <span class="text-sm font-black text-red-600 italic">Rp {{ number_format($s->total_denda) }}</span>
                </div>

                <div class="mt-6 pt-2">
                    {{-- Tombol Detail: Pastikan KendaraanController@index sudah menangani filter 'jenis' --}}
                    <a href="{{ route('kendaraan.index', ['jenis' => $s->jenis_kendaraan]) }}"
                        class="w-full inline-flex items-center justify-center px-4 py-3 bg-gray-900 text-white hover:bg-blue-600 rounded-xl font-bold text-[10px] transition-all duration-300 uppercase tracking-[0.15em] shadow-sm">
                        Detail Daftar {{ $s->jenis_kendaraan }}
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection