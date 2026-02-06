@extends('layouts.app-sidebar')

@section('title', 'Edit Kendaraan')

@section('content')
<div class="max-w-2xl mx-auto">
    {{-- HEADER --}}
    <div class="mb-6 text-left">
        <h1 class="text-2xl font-bold text-gray-800">Edit Data Kendaraan</h1>
        <p class="text-sm text-gray-500">Perbarui informasi kendaraan dengan nomor polisi <span class="font-mono font-bold text-blue-600 uppercase">{{ $kendaraan->no_polisi }}</span>.</p>
    </div>

    {{-- CARD FORM --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-8">
            <form method="POST" action="{{ route('kendaraan.update', $kendaraan) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    {{-- No Polisi --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor Polisi</label>
                        <input name="no_polisi"
                            value="{{ old('no_polisi', $kendaraan->no_polisi) }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none font-mono uppercase placeholder:font-sans"
                            placeholder="Contoh: B 1234 ABC"
                            required>
                        @error('no_polisi')
                        <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jenis Kendaraan --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Jenis Kendaraan</label>
                        <div class="relative">
                            <select name="jenis_kendaraan"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none appearance-none bg-white"
                                required>
                                <option value="Motor" {{ old('jenis_kendaraan', $kendaraan->jenis_kendaraan) == 'Motor' ? 'selected' : '' }}>Motor</option>
                                <option value="Mobil" {{ old('jenis_kendaraan', $kendaraan->jenis_kendaraan) == 'Mobil' ? 'selected' : '' }}>Mobil</option>
                                <option value="Truk" {{ old('jenis_kendaraan', $kendaraan->jenis_kendaraan) == 'Truk' ? 'selected' : '' }}>Truk</option>
                                <option value="Bus" {{ old('jenis_kendaraan', $kendaraan->jenis_kendaraan) == 'Bus' ? 'selected' : '' }}>Bus</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- Tahun --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tahun Kendaraan</label>
                        <input name="tahun"
                            type="number"
                            value="{{ old('tahun', $kendaraan->tahun) }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none"
                            placeholder="YYYY"
                            required>
                    </div>

                    {{-- Merk --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Merk</label>
                        <input name="merk"
                            value="{{ old('merk', $kendaraan->merk) }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none"
                            placeholder="Contoh: Toyota / Honda"
                            required>
                    </div>

                    {{-- Model --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Model</label>
                        <input name="model"
                            value="{{ old('model', $kendaraan->model) }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none"
                            placeholder="Contoh: Avanza / Vario"
                            required>
                    </div>

                    {{-- Warna --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Warna</label>
                        <input name="warna"
                            value="{{ old('warna', $kendaraan->warna) }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none"
                            placeholder="Contoh: Hitam Metalik"
                            required>
                    </div>
                </div>

                {{-- ACTION BUTTONS --}}
                <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100">
                    <a href="{{ route('kendaraan.index') }}"
                        class="px-6 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-100 rounded-xl transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-xl shadow-sm shadow-blue-200 transition-all transform active:scale-95 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection