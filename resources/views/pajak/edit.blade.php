@extends('layouts.app-sidebar')

@section('title', 'Edit Pajak Kendaraan')

@section('content')
<div class="bg-white p-6 rounded-xl shadow max-w-xl">

    <form method="POST" action="{{ route('pajak.update', $pajak) }}" class="space-y-4">
        @csrf
        @method('PUT')

        {{-- Kendaraan --}}
        <div>
            <label class="block text-sm font-medium mb-1">Kendaraan</label>
            <select name="kendaraan_id" class="w-full border rounded-lg p-2">
                @foreach($kendaraans as $k)
                <option value="{{ $k->id }}"
                    {{ $pajak->kendaraan_id == $k->id ? 'selected' : '' }}>
                    {{ $k->no_polisi }} - {{ $k->merk }} {{ $k->model }}
                </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Tahun Pajak</label>
            <input type="number" name="tahun_pajak"
                class="w-full border rounded-lg p-2"
                value="{{ $pajak->tahun_pajak }}">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Nominal Pajak</label>
            <input type="number" name="nominal"
                class="w-full border rounded-lg p-2"
                value="{{ $pajak->nominal }}">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Denda</label>
            <input type="number" name="denda"
                class="w-full border rounded-lg p-2"
                value="{{ $pajak->denda }}">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Tanggal Jatuh Tempo</label>
            <input type="date" name="tanggal_jatuh_tempo"
                class="w-full border rounded-lg p-2"
                value="{{ $pajak->tanggal_jatuh_tempo }}">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Status</label>
            <select name="status" class="w-full border rounded-lg p-2">
                <option value="BELUM" {{ $pajak->status == 'BELUM' ? 'selected' : '' }}>
                    BELUM
                </option>
                <option value="LUNAS" {{ $pajak->status == 'LUNAS' ? 'selected' : '' }}>
                    LUNAS
                </option>
            </select>
        </div>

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