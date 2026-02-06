@extends('layouts.app-sidebar')

@section('title','Audit Log Sistem')

@section('content')
<div class="space-y-6">
    {{-- HEADER SECTION --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Audit Log Aktivitas</h1>
            <p class="text-sm text-gray-500">Rekam jejak seluruh aktivitas pengguna dan perubahan data dalam sistem.</p>
        </div>
        <div class="bg-white border border-gray-100 px-4 py-2 rounded-xl shadow-sm text-xs font-semibold text-gray-500 flex items-center">
            <span class="w-2 h-2 bg-indigo-500 rounded-full mr-2 animate-pulse"></span>
            Real-time Monitoring
        </div>
    </div>

    {{-- TABLE SECTION --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
            <h3 class="font-bold text-gray-800">Log Aktivitas Sistem</h3>
            <span class="bg-indigo-50 text-indigo-700 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-widest border border-indigo-100">
                Sistem Audit Terenkripsi
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/30 text-gray-500 text-[10px] uppercase font-bold tracking-widest">
                    <tr>
                        <th class="px-6 py-4 border-b">Waktu & User</th>
                        <th class="px-6 py-4 border-b text-center">Aksi & Objek</th>
                        <th class="px-6 py-4 border-b">Keterangan Aktivitas</th>
                        <th class="px-6 py-4 border-b text-center">Alamat IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($logs as $log)
                    <tr class="hover:bg-gray-50/50 transition-colors italic">
                        {{-- WAKTU & USER --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="h-8 w-8 rounded-full bg-gray-100 flex items-center justify-center text-[10px] font-bold text-gray-400 border border-white shadow-sm mr-3">
                                    {{ strtoupper(substr($log->user?->name ?? '?', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="font-bold text-gray-900 leading-none mb-1">
                                        {{ $log->user?->name ?? 'Sistem' }}
                                        <span class="ml-1 px-1.5 py-0.5 rounded text-[9px] font-black uppercase tracking-tighter {{ $log->role === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-indigo-100 text-indigo-700' }}">
                                            {{ $log->role }}
                                        </span>
                                    </div>
                                    <div class="text-[10px] text-gray-400 font-medium">
                                        {{ $log->created_at->format('d/m/Y • H:i:s') }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        {{-- AKSI & OBJEK --}}
                        <td class="px-6 py-4 text-center">
                            <span class="inline-block px-2 py-1 rounded-md bg-gray-900 text-white text-[10px] font-bold uppercase tracking-widest mb-1 shadow-sm">
                                {{ $log->action }}
                            </span>
                            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">
                                {{ $log->model }} <span class="text-indigo-400">#{{ $log->model_id }}</span>
                            </div>
                        </td>

                        {{-- KETERANGAN --}}
                        <td class="px-6 py-4">
                            <p class="text-xs text-gray-600 leading-relaxed max-w-xs">
                                {{ $log->description }}
                            </p>
                        </td>

                        {{-- IP ADDRESS --}}
                        <td class="px-6 py-4 text-center">
                            <span class="font-mono text-[10px] text-gray-400 bg-gray-50 px-2 py-1 rounded border border-gray-100">
                                {{ $log->ip_address }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center">
                                <svg class="w-16 h-16 text-gray-100 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="text-gray-400 font-medium italic text-base">Belum ada rekaman aktivitas dalam log sistem.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- PAGINATION --}}
    <div class="flex justify-center md:justify-end">
        <div class="bg-white px-4 py-2 rounded-xl shadow-sm border border-gray-100">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection