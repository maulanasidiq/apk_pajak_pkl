@extends('layouts.app-sidebar')

@section('title','Dashboard Admin')

@section('content')
<div class="space-y-8">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Dashboard Admin</h1>
            <p class="text-sm text-gray-500">Ringkasan sistem manajemen pajak kendaraan SI-PKB.</p>
        </div>
        <div class="flex items-center space-x-2 text-xs font-medium text-gray-400 bg-white px-4 py-2 rounded-xl shadow-sm border border-gray-100">
            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
            <span>Sistem Online</span>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2 bg-blue-50 rounded-lg text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded">Total</span>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Total User</p>
                <h3 class="text-3xl font-bold text-gray-900 leading-none mt-1">{{ $totalUser }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2 bg-indigo-50 rounded-lg text-indigo-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-2 py-1 rounded">Role</span>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Petugas</p>
                <h3 class="text-3xl font-bold text-gray-900 leading-none mt-1">{{ $totalPetugas }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2 bg-green-50 rounded-lg text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded">Aset</span>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Kendaraan Terdaftar</p>
                <h3 class="text-3xl font-bold text-gray-900 leading-none mt-1">{{ $totalKendaraan }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2 bg-red-50 rounded-lg text-red-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <span class="text-xs font-bold text-red-600 bg-red-50 px-2 py-1 rounded">Antrean</span>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Menunggu Verifikasi</p>
                <h3 class="text-3xl font-bold text-gray-900 leading-none mt-1">{{ $pajakMenunggu }}</h3>
            </div>
        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Quick Action --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center text-center">
                <div class="p-4 bg-gray-50 rounded-full mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3 class="font-bold text-lg text-gray-800 mb-2">Aksi Cepat</h3>
                <p class="text-sm text-gray-400 mb-6">Kelola akses data dan pantau log audit sistem.</p>

                <div class="grid grid-cols-1 w-full gap-3">
                    <a href="{{ route('admin.users.index') }}"
                        class="flex items-center justify-center px-4 py-3 bg-blue-600 text-white rounded-xl font-bold text-sm hover:bg-blue-700 transition-all shadow-sm shadow-blue-200 group">
                        <span class="mr-2 italic">👥</span> Manajemen User
                    </a>

                    <a href="{{ route('admin.audit-log') }}"
                        class="flex items-center justify-center px-4 py-3 bg-gray-800 text-white rounded-xl font-bold text-sm hover:bg-gray-900 transition-all group">
                        <span class="mr-2 italic">📜</span> Audit Log
                    </a>
                </div>
            </div>
        </div>

        {{-- Audit Log Terbaru --}}
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between bg-gray-50/30">
                <h3 class="font-bold text-gray-800 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Aktivitas Terakhir
                </h3>
                <a href="{{ route('admin.audit-log') }}" class="text-xs font-bold text-blue-600 hover:underline italic">Lihat Semua →</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50/50 text-gray-500 text-[10px] uppercase font-bold tracking-widest">
                        <tr>
                            <th class="px-6 py-4 border-b">Waktu & User</th>
                            <th class="px-6 py-4 border-b text-center">Role</th>
                            <th class="px-6 py-4 border-b">Aksi</th>
                            <th class="px-6 py-4 border-b">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm italic">
                        @forelse($auditLogs as $log)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">{{ $log->user?->name ?? '-' }}</div>
                                <div class="text-[10px] text-gray-400">{{ $log->created_at->format('d M, H:i') }}</div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2 py-1 rounded-full text-[10px] font-bold uppercase tracking-tighter
                                    {{ $log->role === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $log->role }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-gray-700 uppercase text-xs">{{ $log->action }}</span>
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-xs">
                                {{ Str::limit($log->description, 40) }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-400 italic">
                                Belum ada aktivitas tercatat hari ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection