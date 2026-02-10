@extends('layouts.app-sidebar')
@section('title', 'Edit Pajak Kendaraan')

@section('content')
<div class="max-w-2xl mx-auto">
    {{-- Card Wrapper --}}
    <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden">

        {{-- Header dengan Visual yang lebih jelas --}}
        <div class="bg-slate-50 px-8 py-6 border-b border-slate-100 flex items-center gap-3">
            <div class="p-2 bg-blue-100 text-blue-600 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-slate-800">Edit Pajak Kendaraan</h2>
                <p class="text-sm text-slate-500">Perbarui informasi nominal dan data perpajakan.</p>
            </div>
        </div>

        <div class="p-8">
            <form method="POST" action="{{ route('pajak.update', $pajak) }}" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Kendaraan --}}
                <div class="space-y-1.5">
                    <label class="block text-sm font-bold text-slate-700">Kendaraan</label>
                    <div class="relative">
                        <select name="kendaraan_id" class="w-full border border-slate-300 rounded-xl px-4 py-3 text-slate-700 bg-white focus:outline-none focus:ring-4 focus:ring-blue-50 focus:border-blue-500 transition-all cursor-pointer appearance-none" required>
                            @foreach($kendaraans as $k)
                            <option value="{{ $k->id }}"
                                {{ $pajak->kendaraan_id == $k->id ? 'selected' : '' }}>
                                {{ $k->no_polisi }} - {{ $k->merk }} {{ $k->model }}
                            </option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Tahun Pajak --}}
                    <div class="space-y-1.5">
                        <label class="block text-sm font-bold text-slate-700">Tahun Pajak</label>
                        <input type="number"
                            name="tahun_pajak"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-4 focus:ring-blue-50 focus:border-blue-500 transition-all placeholder:text-slate-400"
                            value="{{ $pajak->tahun_pajak }}"
                            required>
                    </div>

                    {{-- Nominal --}}
                    <div class="space-y-1.5">
                        <label class="block text-sm font-bold text-slate-700">Nominal Pajak</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 font-semibold">Rp</span>
                            <input type="number"
                                name="nominal"
                                class="w-full border border-slate-300 rounded-xl pl-12 pr-4 py-3 focus:outline-none focus:ring-4 focus:ring-blue-50 focus:border-blue-500 transition-all font-medium"
                                value="{{ $pajak->nominal }}"
                                required>
                        </div>
                    </div>
                </div>

                {{-- Divider untuk memisahkan input user dan sistem --}}
                <div class="border-t border-slate-100 my-2"></div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-slate-50 p-4 rounded-xl border border-slate-200">
                    {{-- Jatuh Tempo (READ ONLY) --}}
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide">Tanggal Jatuh Tempo</label>
                        <div class="relative">
                            <input type="text"
                                class="w-full bg-transparent border-none p-0 text-slate-700 font-semibold focus:ring-0 cursor-default"
                                value="{{ \Carbon\Carbon::parse($pajak->tanggal_jatuh_tempo)->format('d M Y') }}"
                                readonly>
                            <p class="text-[10px] text-slate-400 mt-0.5 italic">
                                *Ditentukan otomatis oleh sistem
                            </p>
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide">Status Pajak</label>
                        <div class="flex items-center">
                            <span class="w-2 h-2 rounded-full mr-2 
                                {{ $pajak->status == 'Lunas' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                            <input type="text"
                                class="w-full bg-transparent border-none p-0 text-slate-700 font-semibold focus:ring-0 cursor-default"
                                value="{{ $pajak->status }}"
                                readonly>
                        </div>
                    </div>
                </div>

                {{-- Button --}}
                <div class="flex gap-4 pt-4">
                    <button class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-blue-200 hover:bg-blue-700 hover:shadow-blue-300 transition-all active:scale-[0.98]">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('pajak.index') }}"
                        class="px-6 py-3 border border-slate-200 text-slate-600 font-semibold rounded-xl hover:bg-slate-50 hover:text-slate-900 transition-colors">
                        Batal
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection