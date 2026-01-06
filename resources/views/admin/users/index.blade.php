@extends('layouts.app-sidebar')
@section('title','Manajemen User')

@section('content')
<div class="bg-white p-6 rounded-xl shadow">

    <div class="flex justify-between mb-4">
        <h3 class="font-semibold text-lg">Data User</h3>
        <a href="{{ route('admin.users.create') }}"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Tambah User
        </a>
    </div>

    <table class="w-full border text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="border p-2">Nama</th>
                <th class="border p-2">Email</th>
                <th class="border p-2">Role</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $u)
            <tr>
                <td class="border p-2">{{ $u->name }}</td>
                <td class="border p-2">{{ $u->email }}</td>
                <td class="border p-2">
                    <span class="px-2 py-1 rounded text-white text-xs
                        {{ $u->role=='admin' ? 'bg-purple-600' :
                           ($u->role=='petugas' ? 'bg-indigo-600' : 'bg-gray-600') }}">
                        {{ strtoupper($u->role) }}
                    </span>
                </td>
                <td class="border p-2">
                    <a href="{{ route('admin.users.edit',$u) }}"
                        class="text-blue-600">Edit</a>

                    @if($u->id !== auth()->id())
                    <form method="POST"
                        action="{{ route('admin.users.destroy',$u) }}"
                        class="inline"
                        onsubmit="return confirm('Hapus user ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 ml-2">Hapus</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection