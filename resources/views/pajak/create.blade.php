@extends('layouts.app-sidebar')
@section('title', 'Tambah Pajak Kendaraan')

@section('content')
<div class="bg-white p-6 rounded-xl shadow max-w-xl">

    <h2 class="text-lg font-semibold mb-4">
        Tambah Pajak Kendaraan
    </h2>

    <form method="POST" action="{{ route('pajak.store') }}" class="space-y-4">
        @csrf

        {{-- Kendaraan --}}
        <div>
            <label class="block text-sm font-medium mb-1">Kendaraan</label>
            <select name="kendaraan_id" class="w-full border rounded-lg p-2" required>
                <option value="">-- Pilih Kendaraan --</option>
                @foreach($kendaraans as $k)
                <option value="{{ $k->id }}" {{ old('kendaraan_id') == $k->id ? 'selected' : '' }}>
                    {{ $k->no_polisi }} - {{ $k->merk }} {{ $k->model }}
                </option>
                @endforeach
            </select>
            @error('kendaraan_id')
            <p class="text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tahun Pajak --}}
        <div>
            <label class="block text-sm font-medium mb-1">Tahun Pajak</label>
            <input type="number"
                name="tahun_pajak"
                class="w-full border rounded-lg p-2"
                placeholder="Contoh: 2025"
                value="{{ old('tahun_pajak') }}"
                required>
            @error('tahun_pajak')
            <p class="text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Nominal --}}
        <div>
            <label class="block text-sm font-medium mb-1">Nominal Pajak</label>
            <input type="number"
                name="nominal"
                class="w-full border rounded-lg p-2"
                placeholder="Contoh: 1500000"
                value="{{ old('nominal') }}"
                required>
            @error('nominal')
            <p class="text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Info Jatuh Tempo --}}
        <div class="bg-gray-50 border rounded-lg p-3">
            <p class="text-sm font-medium text-gray-700">
                Jatuh Tempo Otomatis
            </p>
            <p class="text-sm text-gray-600">
                📅 <b>31 Maret</b> pada tahun pajak yang dipilih
            </p>
            <p class="text-xs text-gray-500 mt-1">
                Ditentukan otomatis oleh sistem sesuai aturan pajak daerah
            </p>
        </div>

        {{-- Button --}}
        <div class="flex gap-2 pt-4">
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Simpan
            </button>
            <a href="{{ route('pajak.index') }}"
                class="px-4 py-2 border rounded-lg">
                Batal
            </a>
        </div>

    </form>
</div>
@endsection