@extends('layouts.app-sidebar')

@section('title', 'Tambah Kendaraan')

@section('content')
<div class="bg-white p-6 rounded-xl shadow max-w-xl">

    <form method="POST" action="{{ route('kendaraan.store') }}" class="space-y-4">
        @csrf

        {{-- No Polisi --}}
        <div>
            <input name="no_polisi"
                value="{{ old('no_polisi') }}"
                class="w-full border p-2 rounded"
                placeholder="No Polisi"
                required>
            @error('no_polisi')
            <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Jenis Kendaraan --}}
        <div>
            <select name="jenis_kendaraan" class="w-full border p-2 rounded" required>
                <option value="">-- Pilih Jenis Kendaraan --</option>
                <option value="Motor" {{ old('jenis_kendaraan')=='Motor'?'selected':'' }}>Motor</option>
                <option value="Mobil" {{ old('jenis_kendaraan')=='Mobil'?'selected':'' }}>Mobil</option>
                <option value="Truk" {{ old('jenis_kendaraan')=='Truk'?'selected':'' }}>Truk</option>
                <option value="Bus" {{ old('jenis_kendaraan')=='Bus'?'selected':'' }}>Bus</option>
            </select>
            @error('jenis_kendaraan')
            <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Merk --}}
        <div>
            <input name="merk"
                value="{{ old('merk') }}"
                class="w-full border p-2 rounded"
                placeholder="Merk"
                required>
        </div>

        {{-- Model --}}
        <div>
            <input name="model"
                value="{{ old('model') }}"
                class="w-full border p-2 rounded"
                placeholder="Model"
                required>
        </div>

        {{-- Tahun --}}
        <div>
            <input name="tahun"
                value="{{ old('tahun') }}"
                class="w-full border p-2 rounded"
                placeholder="Tahun Kendaraan (YYYY)"
                required>
        </div>

        {{-- Warna --}}
        <div>
            <input name="warna"
                value="{{ old('warna') }}"
                class="w-full border p-2 rounded"
                placeholder="Warna"
                required>
        </div>

        {{-- Button --}}
        <div class="flex gap-2 pt-4">
            <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Simpan
            </button>
            <a href="{{ route('kendaraan.index') }}"
                class="px-4 py-2 border rounded">
                Batal
            </a>
        </div>
    </form>

</div>
@endsection