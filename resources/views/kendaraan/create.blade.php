@extends('layouts.app-sidebar')

@section('title', 'Tambah Kendaraan')

@section('content')
<div class="bg-white p-6 rounded-xl shadow max-w-xl">

    <form method="POST" action="{{ route('kendaraan.store') }}" class="space-y-4">
        @csrf

        <input name="no_polisi" class="w-full border p-2 rounded" placeholder="No Polisi">
        <input name="merk" class="w-full border p-2 rounded" placeholder="Merk">
        <input name="model" class="w-full border p-2 rounded" placeholder="Model">
        <input name="tahun" class="w-full border p-2 rounded" placeholder="Tahun">
        <input name="warna" class="w-full border p-2 rounded" placeholder="Warna">

        <select name="jenis_kendaraan" class="w-full border p-2 rounded">
            <option value="">Pilih Jenis</option>
            <option>Motor</option>
            <option>Mobil</option>
        </select>

        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Simpan
        </button>

    </form>
</div>
@endsection