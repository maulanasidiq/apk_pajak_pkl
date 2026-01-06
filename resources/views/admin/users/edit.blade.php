@extends('layouts.app-sidebar')
@section('title','Edit User')

@section('content')
<div class="bg-white p-6 rounded-xl shadow max-w-xl">

    <form method="POST" action="{{ route('admin.users.update',$user) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <input class="w-full border p-2 rounded" name="name"
            value="{{ $user->name }}" required>

        <input class="w-full border p-2 rounded" name="email"
            value="{{ $user->email }}" required>

        <select name="role" class="w-full border p-2 rounded">
            <option value="user" {{ $user->role=='user'?'selected':'' }}>User</option>
            <option value="petugas" {{ $user->role=='petugas'?'selected':'' }}>Petugas</option>
            <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
        </select>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Update
        </button>

    </form>
</div>
@endsection