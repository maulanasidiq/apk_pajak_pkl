@extends('layouts.app-sidebar')

@section('title', 'Tambah Pajak Kendaraan')

@section('content')
<div class="bg-white p-6 rounded-xl shadow max-w-xl">

    <form method="POST" action="{{ route('pajak.store') }}" class="space-y-4">
        @csrf

        {{-- Kendaraan --}}
        <div>
            <label class="block text-sm font-medium mb-1">Kendaraan</label>
            <select name="kendaraan_id" class="w-full border rounded-lg p-2">
                <option value="">-- Pilih Kendaraan --</option>
                @foreach($kendaraans as $k)
                <option value="{{ $k->id }}">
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
            <input type="number" name="tahun_pajak"
                class="w-full border rounded-lg p-2"
                placeholder="Contoh: 2025">
            @error('tahun_pajak')
            <p class="text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Nominal --}}
        <div>
            <label class="block text-sm font-medium mb-1">Nominal Pajak</label>
            <input type="number" name="nominal"
                class="w-full border rounded-lg p-2"
                placeholder="Contoh: 1500000">
            @error('nominal')
            <p class="text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Denda --}}
        <div>
            <label class="block text-sm font-medium mb-1">Denda (Opsional)</label>
            <input type="number" name="denda"
                class="w-full border rounded-lg p-2"
                value="0">
        </div>

        {{-- Jatuh Tempo --}}
        <div>
            <label class="block text-sm font-medium mb-1">Tanggal Jatuh Tempo</label>
            <input type="date" name="tanggal_jatuh_tempo"
                class="w-full border rounded-lg p-2">
            @error('tanggal_jatuh_tempo')
            <p class="text-sm text-red-500">{{ $message }}</p>
            @enderror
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