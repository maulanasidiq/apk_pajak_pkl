@extends('layouts.app-sidebar')

@section('title','Dashboard Admin')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h2 class="text-2xl font-bold text-gray-800">
            Dashboard Admin
        </h2>
        <p class="text-gray-500 text-sm">
            Ringkasan sistem SI-PKB
        </p>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

        <div class="bg-white p-5 rounded-xl shadow">
            <p class="text-sm text-gray-500">Total User</p>
            <h3 class="text-3xl font-bold text-blue-600">
                {{ $totalUser }}
            </h3>
        </div>

        <div class="bg-white p-5 rounded-xl shadow">
            <p class="text-sm text-gray-500">Petugas</p>
            <h3 class="text-3xl font-bold text-indigo-600">
                {{ $totalPetugas }}
            </h3>
        </div>

        <div class="bg-white p-5 rounded-xl shadow">
            <p class="text-sm text-gray-500">Kendaraan Terdaftar</p>
            <h3 class="text-3xl font-bold text-green-600">
                {{ $totalKendaraan }}
            </h3>
        </div>

        <div class="bg-white p-5 rounded-xl shadow">
            <p class="text-sm text-gray-500">Pajak Menunggu Verifikasi</p>
            <h3 class="text-3xl font-bold text-red-600">
                {{ $pajakMenunggu }}
            </h3>
        </div>

    </div>

    {{-- Quick Action --}}
    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="font-semibold mb-4">Aksi Cepat</h3>

        <div class="flex flex-wrap gap-4">
            <a href="{{ route('admin.users.index') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                👥 Manajemen User
            </a>

            <a href="{{ route('admin.audit-log') }}"
                class="px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-800">
                📜 Audit Log
            </a>
        </div>
    </div>

    {{-- Audit Log Terbaru --}}
    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="font-semibold mb-4">
            Aktivitas Terakhir
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-sm border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border p-2">Waktu</th>
                        <th class="border p-2">User</th>
                        <th class="border p-2">Role</th>
                        <th class="border p-2">Aksi</th>
                        <th class="border p-2">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($auditLogs as $log)
                    <tr>
                        <td class="border p-2">
                            {{ $log->created_at->format('d-m-Y H:i') }}
                        </td>
                        <td class="border p-2">
                            {{ $log->user?->name ?? '-' }}
                        </td>
                        <td class="border p-2">
                            {{ $log->role }}
                        </td>
                        <td class="border p-2 font-semibold">
                            {{ $log->action }}
                        </td>
                        <td class="border p-2">
                            {{ $log->description }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center p-4 text-gray-500">
                            Belum ada aktivitas
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection