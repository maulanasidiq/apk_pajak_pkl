@extends('layouts.app-sidebar')
@section('title','Tambah User')

@section('content')
<div class="bg-white p-6 rounded-xl shadow max-w-xl">

    <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
        @csrf

        <input class="w-full border p-2 rounded" name="name" placeholder="Nama" required>
        <input class="w-full border p-2 rounded" name="email" placeholder="Email" required>

        <input type="password" class="w-full border p-2 rounded"
            name="password" placeholder="Password" required>

        <select name="role" class="w-full border p-2 rounded">
            <option value="user">User</option>
            <option value="petugas">Petugas</option>
            <option value="admin">Admin</option>
        </select>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Simpan
        </button>

    </form>
</div>
@endsection