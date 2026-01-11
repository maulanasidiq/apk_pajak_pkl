@extends('layouts.app-sidebar')
@section('title','Audit Log Aktivitas')

@section('content')
<div class="bg-white p-6 rounded-xl shadow">

    <table class="w-full text-sm border">
        <thead class="bg-gray-100">
            <tr>
                <th class="border p-2">Waktu</th>
                <th class="border p-2">User</th>
                <th class="border p-2">Role</th>
                <th class="border p-2">Aksi</th>
                <th class="border p-2">Objek</th>
                <th class="border p-2">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
            <tr>
                <td class="border p-2">{{ $log->created_at }}</td>
                <td class="border p-2">{{ $log->user->name ?? '-' }}</td>
                <td class="border p-2">{{ $log->role }}</td>
                <td class="border p-2">{{ $log->aksi }}</td>
                <td class="border p-2">{{ $log->objek }} #{{ $log->objek_id }}</td>
                <td class="border p-2">{{ $log->keterangan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $logs->links() }}
    </div>

</div>
@endsection