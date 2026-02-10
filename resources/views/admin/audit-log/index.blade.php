@extends('layouts.app-sidebar')

@section('title','Audit Log Sistem')

@section('content')
<div class="space-y-6">
    {{-- HEADER SECTION --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-800 tracking-tight">Audit Log Aktivitas</h1>
            <p class="text-sm text-gray-500">Rekam jejak seluruh aktivitas pengguna dan perubahan data pajak dalam sistem.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            {{-- request()->query() akan menyisipkan parameter ?search=...&action=... ke dalam URL PDF --}}
            <a href="{{ route('admin.audit-log.pdf', request()->query()) }}"
                target="_blank"
                class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-xl font-bold text-xs hover:bg-red-700 transition-all shadow-md active:scale-95">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                CETAK LOG KEAMANAN
            </a>

            <div class="bg-white border border-gray-100 px-4 py-2 rounded-xl shadow-sm text-xs font-semibold text-gray-500 flex items-center">
                <span class="w-2 h-2 bg-indigo-500 rounded-full mr-2 animate-pulse"></span>
                Monitoring Aktif
            </div>
        </div>
    </div>

    {{-- SEARCH & FILTER SECTION --}}
    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
        <form action="{{ route('admin.audit-log') }}" method="GET" class="flex flex-col md:flex-row gap-4">
            {{-- Pencarian Nama/Deskripsi --}}
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="block w-full pl-10 pr-3 py-2 border border-gray-200 rounded-xl leading-5 bg-gray-50 placeholder-gray-400 focus:outline-none focus:bg-white focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition-all"
                    placeholder="Cari Nama Petugas atau Aktivitas...">
            </div>

            <button type="submit" class="inline-flex items-center justify-center px-6 py-2 border border-transparent text-sm font-bold rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all">
                Cari Log
            </button>

            @if(request('search') || request('action'))
            <a href="{{ route('admin.audit-log') }}" class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-gray-500 hover:text-red-600 transition-colors">
                Reset
            </a>
            @endif
        </form>
    </div>

    {{-- TABLE SECTION --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        {{-- ... Kode Tabel Tetap Sama ... --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/30 text-gray-500 text-[10px] uppercase font-bold tracking-widest">
                    <tr>
                        <th class="px-6 py-4 border-b">Waktu & User</th>
                        <th class="px-6 py-4 border-b text-center">Aksi & Modul</th>
                        <th class="px-6 py-4 border-b">Keterangan Aktivitas</th>
                        <th class="px-6 py-4 border-b text-center">Alamat IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($logs as $log)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="h-9 w-9 rounded-full bg-indigo-600 flex items-center justify-center text-xs font-bold text-white border border-white shadow-sm mr-3">
                                    {{ strtoupper(substr($log->user?->name ?? 'S', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="font-bold text-gray-900 leading-none mb-1">
                                        {{ $log->user?->name ?? 'Sistem' }}
                                        <span class="ml-1 px-1.5 py-0.5 rounded text-[9px] font-black uppercase tracking-tighter 
                                            {{ $log->user?->role === 'admin' ? 'bg-purple-100 text-purple-700' : 
                                               ($log->user?->role === 'petugas' ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-700') }}">
                                            {{ $log->user?->role ?? 'system' }}
                                        </span>
                                    </div>
                                    <div class="text-[10px] text-gray-400 font-medium tracking-tight">
                                        {{ $log->created_at->translatedFormat('d M Y • H:i:s') }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-block px-2 py-1 rounded-md bg-gray-900 text-white text-[10px] font-bold uppercase tracking-widest mb-1 shadow-sm">
                                {{ $log->action }}
                            </span>
                            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">
                                {{ $log->table_name }} <span class="text-indigo-400">#{{ $log->record_id }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-xs text-gray-600 leading-relaxed max-w-sm">
                                {{ $log->description }}
                            </p>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="font-mono text-[10px] text-gray-400 bg-gray-50 px-2 py-1 rounded border border-gray-100">
                                {{ $log->ip_address ?? '127.0.0.1' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <svg class="w-16 h-16 text-gray-100 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="text-gray-400 font-medium text-base italic">Belum ada rekaman aktivitas dalam log sistem.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- PAGINATION --}}
    @if($logs->hasPages())
    <div class="flex justify-center md:justify-end">
        <div class="bg-white px-4 py-2 rounded-xl shadow-sm border border-gray-100">
            {{ $logs->appends(request()->query())->links() }}
        </div>
    </div>
    @endif
</div>
@endsection