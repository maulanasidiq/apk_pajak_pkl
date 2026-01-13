@extends('layouts.app-sidebar')
@section('title', 'Edit Pajak Kendaraan')

@section('content')
<div class="bg-white p-6 rounded-xl shadow max-w-xl">

    <h2 class="text-lg font-semibold mb-4">
        Edit Pajak Kendaraan
    </h2>

    <form method="POST" action="{{ route('pajak.update', $pajak) }}" class="space-y-4">
        @csrf
        @method('PUT')

        {{-- Kendaraan --}}
        <div>
            <label class="block text-sm font-medium mb-1">Kendaraan</label>
            <select name="kendaraan_id" class="w-full border rounded-lg p-2" required>
                @foreach($kendaraans as $k)
                <option value="{{ $k->id }}"
                    {{ $pajak->kendaraan_id == $k->id ? 'selected' : '' }}>
                    {{ $k->no_polisi }} - {{ $k->merk }} {{ $k->model }}
                </option>
                @endforeach
            </select>
        </div>

        {{-- Tahun Pajak --}}
        <div>
            <label class="block text-sm font-medium mb-1">Tahun Pajak</label>
            <input type="number"
                name="tahun_pajak"
                class="w-full border rounded-lg p-2"
                value="{{ $pajak->tahun_pajak }}"
                required>
        </div>

        {{-- Nominal --}}
        <div>
            <label class="block text-sm font-medium mb-1">Nominal Pajak</label>
            <input type="number"
                name="nominal"
                class="w-full border rounded-lg p-2"
                value="{{ $pajak->nominal }}"
                required>
        </div>

        {{-- Jatuh Tempo (READ ONLY) --}}
        <div>
            <label class="block text-sm font-medium mb-1">Tanggal Jatuh Tempo</label>
            <input type="text"
                class="w-full border rounded-lg p-2 bg-gray-100"
                value="{{ \Carbon\Carbon::parse($pajak->tanggal_jatuh_tempo)->format('d M Y') }}"
                readonly>
            <p class="text-xs text-gray-500 mt-1">
                Ditentukan otomatis oleh sistem
            </p>
        </div>

        {{-- Status --}}
        <div>
            <label class="block text-sm font-medium mb-1">Status Pajak</label>
            <input type="text"
                class="w-full border rounded-lg p-2 bg-gray-100"
                value="{{ $pajak->status }}"
                readonly>
        </div>

        {{-- Button --}}
        <div class="flex gap-2 pt-4">
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Update
            </button>
            <a href="{{ route('pajak.index') }}"
                class="px-4 py-2 border rounded-lg">
                Batal
            </a>
        </div>

    </form>
</div>
@endsection