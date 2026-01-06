@extends('layouts.app-sidebar')

@section('title', 'Edit Kendaraan')

@section('content')
<div class="bg-white p-6 rounded-xl shadow max-w-xl">

    <form method="POST" action="{{ route('kendaraan.update', $kendaraan) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <input name="no_polisi" class="w-full border p-2 rounded"
            value="{{ old('no_polisi', $kendaraan->no_polisi) }}">

        <input name="merk" class="w-full border p-2 rounded"
            value="{{ old('merk', $kendaraan->merk) }}">

        <input name="model" class="w-full border p-2 rounded"
            value="{{ old('model', $kendaraan->model) }}">

        <input name="tahun" class="w-full border p-2 rounded"
            value="{{ old('tahun', $kendaraan->tahun) }}">

        <input name="warna" class="w-full border p-2 rounded"
            value="{{ old('warna', $kendaraan->warna) }}">

        <select name="jenis_kendaraan" class="w-full border p-2 rounded">
            <option value="Motor" {{ $kendaraan->jenis_kendaraan == 'Motor' ? 'selected' : '' }}>Motor</option>
            <option value="Mobil" {{ $kendaraan->jenis_kendaraan == 'Mobil' ? 'selected' : '' }}>Mobil</option>
        </select>

        <div class="flex gap-2">
            <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Update
            </button>
            <a href="{{ route('kendaraan.index') }}"
                class="px-4 py-2 border rounded">
                Batal
            </a>
        </div>

    </form>
</div>
@endsection