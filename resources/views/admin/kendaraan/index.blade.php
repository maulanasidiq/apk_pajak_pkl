@extends('layouts.app-sidebar')

@section('title', 'Inventaris Kendaraan')

@section('content')
<div class="space-y-6">
    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-800 tracking-tight">Inventaris Kendaraan</h1>
            <p class="text-sm text-gray-500">Daftar aset kendaraan yang terdaftar dalam sistem monitoring.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.kendaraan.pdf', request()->query()) }}" target="_blank"
                class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-xl font-bold text-xs hover:bg-red-700 shadow-md">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                CETAK INVENTARIS
            </a>
            <a href="{{ route('admin.kendaraan.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-xl font-bold text-xs hover:bg-indigo-700 shadow-md">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                TAMBAH DATA
            </a>
        </div>
    </div>

    {{-- SEARCH --}}
    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
        <form action="{{ route('admin.kendaraan.index') }}" method="GET" class="flex gap-4">
            <input type="text" name="search" value="{{ request('search') }}" class="flex-1 border-gray-200 rounded-xl text-sm" placeholder="Cari No. Polisi, Merk, atau Pemilik...">
            <button type="submit" class="px-6 py-2 bg-gray-800 text-white rounded-xl font-bold text-sm hover:bg-black">Cari</button>
            @if(request('search')) <a href="{{ route('admin.kendaraan.index') }}" class="py-2 text-gray-400 text-sm underline">Reset</a> @endif
        </form>
    </div>

    {{-- TABLE --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50/50 text-gray-500 text-[10px] uppercase font-bold tracking-widest">
                <tr>
                    <th class="px-6 py-4 border-b">Pemilik</th>
                    <th class="px-6 py-4 border-b">Data Kendaraan</th>
                    <th class="px-6 py-4 border-b text-center">Jenis</th>
                    <th class="px-6 py-4 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse($kendaraans as $k)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-900">{{ $k->user->name ?? 'N/A' }}</div>
                        <div class="text-[10px] text-gray-400">ID: #{{ $k->user_id }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-mono font-bold text-indigo-600 uppercase">{{ $k->no_polisi }}</div>
                        <div class="text-xs text-gray-600">{{ $k->merk }} - {{ $k->nama_kendaraan }}</div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-2 py-1 rounded-md bg-gray-100 text-gray-600 text-[10px] font-bold uppercase">{{ $k->jenis_kendaraan }}</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('admin.kendaraan.edit', $k->id) }}" class="text-blue-600 hover:underline font-bold text-xs">Edit</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-gray-400 italic">Data tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $kendaraans->links() }}</div>
</div>
@endsection