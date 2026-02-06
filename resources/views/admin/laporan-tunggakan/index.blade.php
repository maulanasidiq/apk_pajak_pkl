@extends('layouts.app-sidebar')
@section('title','Laporan Tunggakan Pajak')

@section('content')
<div class="space-y-8">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Laporan Tunggakan Pajak</h1>
            <p class="text-sm text-gray-500 font-medium">Monitoring kendaraan yang telah melewati masa jatuh tempo pembayaran.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.laporan-tunggakan.pdf', request()->query()) }}"
                class="inline-flex items-center px-4 py-2 bg-red-50 text-red-700 hover:bg-red-600 hover:text-white rounded-xl font-bold text-xs transition-all duration-200 border border-red-100 shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                </svg>
                Export PDF
            </a>

            <a href="{{ route('admin.laporan-tunggakan.excel', request()->query()) }}"
                class="inline-flex items-center px-4 py-2 bg-green-50 text-green-700 hover:bg-green-600 hover:text-white rounded-xl font-bold text-xs transition-all duration-200 border border-green-100 shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Export Excel
            </a>
        </div>
    </div>

    {{-- FILTER BOX --}}
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Tahun Pajak</label>
                <input type="number" name="tahun" value="{{ request('tahun') }}" placeholder="Contoh: 2025"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50 transition-all outline-none text-sm">
            </div>

            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Kategori Unit</label>
                <select name="jenis_kendaraan" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50 bg-white text-sm outline-none">
                    <option value="">Semua Jenis</option>
                    <option value="Motor" {{ request('jenis_kendaraan')=='Motor'?'selected':'' }}>Motor</option>
                    <option value="Mobil" {{ request('jenis_kendaraan')=='Mobil'?'selected':'' }}>Mobil</option>
                    <option value="Truk" {{ request('jenis_kendaraan')=='Truk'?'selected':'' }}>Truk</option>
                    <option value="Bus" {{ request('jenis_kendaraan')=='Bus'?'selected':'' }}>Bus</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <button class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl shadow-lg shadow-blue-100 transition-all transform active:scale-[0.98]">
                    Terapkan Filter Data
                </button>
            </div>
        </form>
    </div>

    {{-- TABLE --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50 text-gray-500 text-[10px] uppercase font-black tracking-widest">
                    <tr>
                        <th class="px-6 py-4 border-b">Informasi Wajib Pajak</th>
                        <th class="px-6 py-4 border-b text-center">No Polisi</th>
                        <th class="px-6 py-4 border-b text-center">Periode</th>
                        <th class="px-6 py-4 border-b text-center">Jatuh Tempo</th>
                        <th class="px-6 py-4 border-b">Pajak Pokok</th>
                        <th class="px-6 py-4 border-b">Estimasi Denda</th>
                        <th class="px-6 py-4 border-b">Total Tagihan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($pajaks as $p)
                    @php $denda = \App\Services\PajakService::hitungDenda($p); @endphp
                    <tr class="hover:bg-gray-50/50 transition-colors italic">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-900 not-italic">{{ $p->kendaraan->user->name }}</div>
                            <div class="text-[10px] text-gray-400 font-medium italic leading-none">{{ $p->kendaraan->user->email }}</div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="font-mono font-bold text-gray-700 bg-gray-100 px-2 py-1 rounded border border-gray-200 not-italic">
                                {{ $p->kendaraan->no_polisi }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center font-bold text-gray-600 not-italic">{{ $p->tahun_pajak }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center text-red-600 font-bold bg-red-50 px-2 py-1 rounded text-[11px] border border-red-100 not-italic">
                                {{ \Carbon\Carbon::parse($p->tanggal_jatuh_tempo)->format('d/m/Y') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-600">Rp {{ number_format($p->nominal) }}</td>
                        <td class="px-6 py-4 font-bold text-red-600">Rp {{ number_format($denda) }}</td>
                        <td class="px-6 py-4 font-black text-blue-700 text-base not-italic">Rp {{ number_format($p->nominal + $denda) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center text-gray-400 font-medium italic">
                            Tidak ditemukan data tunggakan untuk kriteria filter ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- REKAP CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Unit</p>
            <p class="text-3xl font-black text-gray-900">{{ $rekap['total_unit'] }}</p>
            <div class="mt-2 h-1.5 w-full bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full bg-gray-400 w-full"></div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Akumulasi Pokok</p>
            <p class="text-2xl font-black text-blue-700">Rp {{ number_format($rekap['total_pajak']) }}</p>
            <div class="mt-2 h-1.5 w-full bg-blue-50 rounded-full overflow-hidden">
                <div class="h-full bg-blue-600 w-2/3"></div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Denda</p>
            <p class="text-2xl font-black text-red-600">Rp {{ number_format($rekap['total_denda']) }}</p>
            <div class="mt-2 h-1.5 w-full bg-red-50 rounded-full overflow-hidden">
                <div class="h-full bg-red-600 w-1/3"></div>
            </div>
        </div>

        <div class="bg-indigo-600 p-6 rounded-2xl shadow-xl shadow-indigo-100 relative overflow-hidden">
            <div class="relative z-10">
                <p class="text-[10px] font-black text-indigo-200 uppercase tracking-widest mb-1">Total Piutang</p>
                <p class="text-2xl font-black text-white italic">Rp {{ number_format($rekap['total_piutang']) }}</p>
            </div>
            <div class="absolute -right-4 -bottom-4 opacity-20">
                <svg class="w-24 h-24 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 1v22M5 5h14M5 19h14"></path>
                </svg>
            </div>
        </div>
    </div>

</div>
@endsection