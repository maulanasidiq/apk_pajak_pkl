@extends('layouts.app-sidebar')

@section('title','Audit Log Sistem')

@section('content')
<div class="bg-white p-6 rounded-xl shadow">

    <h2 class="font-semibold text-lg mb-4">Audit Log Aktivitas</h2>

    <div class="overflow-x-auto">
        <table class="w-full text-sm border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border p-2">Waktu</th>
                    <th class="border p-2">User</th>
                    <th class="border p-2">Role</th>
                    <th class="border p-2">Aksi</th>
                    <th class="border p-2">Objek</th>
                    <th class="border p-2">Keterangan</th>
                    <th class="border p-2">IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td class="border p-2">{{ $log->created_at }}</td>
                    <td class="border p-2">{{ $log->user?->name ?? '-' }}</td>
                    <td class="border p-2">{{ $log->role }}</td>
                    <td class="border p-2 font-semibold">{{ $log->action }}</td>
                    <td class="border p-2">
                        {{ $log->model }} #{{ $log->model_id }}
                    </td>
                    <td class="border p-2">{{ $log->description }}</td>
                    <td class="border p-2">{{ $log->ip_address }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center p-4 text-gray-500">
                        Belum ada aktivitas
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $logs->links() }}
    </div>
</div>
@endsection