@extends('layouts.app-sidebar')
@section('title', 'Tambah Pajak Kendaraan')

@section('content')
<div class="max-w-2xl mx-auto">
    {{-- HEADER --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Input Pajak Baru</h1>
        <p class="text-sm text-gray-500">Daftarkan tagihan pajak baru untuk kendaraan yang telah terdata dalam sistem.</p>
    </div>

    {{-- CARD FORM --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-8">
            <form method="POST" action="{{ route('pajak.store') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 gap-6">
                    {{-- Kendaraan --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Kendaraan</label>
                        <div class="relative">
                            <select name="kendaraan_id"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none appearance-none bg-white text-gray-700"
                                required>
                                <option value="" disabled selected>-- Pilih Kendaraan --</option>
                                @foreach($kendaraans as $k)
                                <option value="{{ $k->id }}" {{ old('kendaraan_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->no_polisi }} — {{ $k->merk }} {{ $k->model }}
                                </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                        @error('kendaraan_id')
                        <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Tahun Pajak --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Tahun Pajak</label>
                            <input type="number"
                                name="tahun_pajak"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none"
                                placeholder="Contoh: 2025"
                                value="{{ old('tahun_pajak') }}"
                                required>
                            @error('tahun_pajak')
                            <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Nominal --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nominal Pajak (Rp)</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 font-semibold">
                                    Rp
                                </div>
                                <input type="number"
                                    name="nominal"
                                    class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none font-bold text-gray-800"
                                    placeholder="0"
                                    value="{{ old('nominal') }}"
                                    required>
                            </div>
                            @error('nominal')
                            <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Info Jatuh Tempo --}}
                <div class="bg-indigo-50 border-l-4 border-indigo-500 rounded-r-xl p-5 flex items-start space-x-4">
                    <div class="bg-indigo-100 p-2 rounded-lg text-indigo-600 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-indigo-900 mb-1">Jatuh Tempo Otomatis</p>
                        <p class="text-xs text-indigo-800 leading-relaxed">
                            Batas akhir pembayaran ditetapkan pada <b>31 Maret</b> di tahun pajak yang Anda tentukan. Sistem akan menghitung denda secara otomatis jika pembayaran melewati tanggal tersebut.
                        </p>
                    </div>
                </div>

                {{-- ACTIONS --}}
                <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100">
                    <a href="{{ route('pajak.index') }}"
                        class="px-6 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-100 rounded-xl transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-xl shadow-sm shadow-blue-200 transition-all transform active:scale-95 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Simpan Tagihan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection