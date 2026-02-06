@extends('layouts.app-sidebar')
@section('title','Pajak Kendaraan')

@section('content')
<div class="space-y-6">
    {{-- HEADER SECTION --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Riwayat Pajak</h1>
            <p class="text-sm text-gray-500">Kelola dan pantau status pembayaran pajak kendaraan Anda.</p>
        </div>
        <a href="{{ route('pajak.create') }}"
            class="inline-flex items-center justify-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-all duration-200">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Pajak
        </a>
    </div>

    {{-- TABLE SECTION --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
            <h3 class="font-bold text-gray-800">Data Pajak Kendaraan</h3>
            <span class="text-xs font-medium text-gray-500 bg-white border px-3 py-1 rounded-full shadow-sm">
                Total: {{ $pajaks->count() }} Data
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/30 text-gray-500 text-xs uppercase font-semibold tracking-wider">
                    <tr>
                        <th class="px-6 py-4 border-b">No Polisi</th>
                        <th class="px-6 py-4 border-b text-center">Tahun Pajak</th>
                        <th class="px-6 py-4 border-b">Nominal</th>
                        <th class="px-6 py-4 border-b text-center">Status</th>
                        <th class="px-6 py-4 border-b text-center">Bukti Bayar</th>
                        <th class="px-6 py-4 border-b text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($pajaks as $p)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <span class="font-mono font-bold text-gray-700 bg-gray-100 px-2 py-1 rounded">
                                {{ $p->kendaraan->no_polisi }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center font-medium text-gray-600">
                            {{ $p->tahun_pajak }}
                        </td>
                        <td class="px-6 py-4 font-bold text-gray-900">
                            Rp {{ number_format($p->nominal,0,',','.') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                                @if($p->status === 'LUNAS') bg-green-100 text-green-700
                                @elseif($p->status === 'MENUNGGU VERIFIKASI') bg-yellow-100 text-yellow-700
                                @elseif($p->status === 'DITOLAK') bg-gray-100 text-gray-700
                                @else bg-red-100 text-red-700 @endif">
                                {{ $p->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($p->bukti_pembayaran)
                            <a href="{{ asset('storage/'.$p->bukti_pembayaran) }}" target="_blank"
                                class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium transition-colors">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                Lihat Bukti
                            </a>
                            @else
                            <span class="text-gray-400 italic text-xs italic">Belum tersedia</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col items-center justify-center gap-2">
                                {{-- EDIT --}}
                                @if($p->status === 'BELUM LUNAS')
                                <a href="{{ route('pajak.edit',$p) }}"
                                    class="text-blue-600 hover:text-blue-800 font-semibold flex items-center transition-colors">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    Edit
                                </a>

                                {{-- UPLOAD FORM --}}
                                <form method="POST" action="{{ route('pajak.upload-bukti',$p) }}" enctype="multipart/form-data" class="flex items-center bg-gray-50 border p-1 rounded-lg">
                                    @csrf
                                    <input type="file" name="bukti_pembayaran" accept="image/*" required
                                        class="block w-32 text-[10px] text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-[10px] file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                                    <button class="bg-indigo-600 text-white px-2 py-1 rounded text-[10px] font-bold hover:bg-indigo-700 shadow-sm">
                                        Upload
                                    </button>
                                </form>
                                @endif

                                {{-- STATUS INFO --}}
                                @if($p->status === 'MENUNGGU VERIFIKASI')
                                <div class="flex items-center text-yellow-600">
                                    <svg class="w-4 h-4 mr-1 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span class="text-[10px] font-medium italic uppercase tracking-tighter">Proses Verifikasi</span>
                                </div>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 text-gray-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <p class="text-base font-medium">Belum ada riwayat pajak</p>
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