@extends('layouts.app-sidebar')
@section('title', 'Kinerja Petugas')

@section('content')
<div class="space-y-6">
    {{-- HEADER --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Laporan Kinerja Petugas</h1>
        <p class="text-sm text-gray-500 font-medium">Pantau produktivitas verifikasi pembayaran oleh tim petugas lapangan.</p>
    </div>

    {{-- TABLE SECTION --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50 text-gray-500 text-[10px] uppercase font-black tracking-widest">
                    <tr>
                        <th class="px-6 py-4 border-b">Nama Petugas</th>
                        <th class="px-6 py-4 border-b text-center">Total Disetujui</th>
                        <th class="px-6 py-4 border-b text-center">Total Ditolak</th>
                        <th class="px-6 py-4 border-b text-center">Total Aksi</th>
                        <th class="px-6 py-4 border-b text-center">Persentase</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($kinerja as $k)
                    @php
                    $total_aksi = $k->total_setuju + $k->total_tolak;
                    // Hitung angka persen dan pastikan nilainya antara 0-100
                    $persenRaw = $total_aksi > 0 ? ($k->total_setuju / $total_aksi) * 100 : 0;
                    $persen = round($persenRaw);
                    @endphp
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-bold text-gray-800">
                            {{ $k->name }} <br>
                            <span class="text-[10px] text-gray-400 font-normal italic">{{ $k->email }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="bg-green-50 text-green-700 px-3 py-1 rounded-full font-bold border border-green-100">
                                {{ $k->total_setuju }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="bg-red-50 text-red-700 px-3 py-1 rounded-full font-bold border border-red-100">
                                {{ $k->total_tolak }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center font-black text-gray-700">
                            {{ $total_aksi }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col gap-1.5">
                                {{-- Progress Bar --}}
                                <div class="w-32 bg-gray-100 rounded-full h-2 overflow-hidden border border-gray-50">
                                    {{-- Trik Semicolon (;) di akhir style biasanya membantu meredam error VS Code --}}
                                    <div class="bg-blue-600 h-full rounded-full transition-all duration-700 ease-out shadow-[0_0_8px_rgba(37,99,235,0.3)]"
                                        style="width: {{ $persen }}%;">
                                    </div>
                                </div>
                                <span class="text-[10px] font-black text-blue-600 uppercase tracking-tighter">
                                    {{ $persen }}% Approval Rate
                                </span>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center text-gray-400 italic">
                            <div class="flex flex-col items-center gap-2">
                                <svg class="w-8 h-8 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Belum ada data verifikasi dari petugas.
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