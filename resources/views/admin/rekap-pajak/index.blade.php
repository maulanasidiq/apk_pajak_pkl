@extends('layouts.app-sidebar')
@section('title','Rekap Pajak Kendaraan')

@section('content')
<div class="bg-white p-6 rounded-xl shadow">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-semibold text-lg">Rekap Pajak Kendaraan</h3>

        {{-- EXPORT BUTTON --}}
        <div class="flex gap-2">
            <a href="{{ route('admin.rekap-pajak.export.pdf', request()->query()) }}"
                class="bg-red-600 text-white px-3 py-2 rounded text-sm hover:bg-red-700">
                📄 Export PDF
            </a>

            <a href="{{ route('admin.rekap-pajak.export.excel', request()->query()) }}"
                class="bg-green-600 text-white px-3 py-2 rounded text-sm hover:bg-green-700">
                📊 Export Excel
            </a>
        </div>
    </div>

    {{-- FILTER --}}
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
        <input type="number"
            name="tahun"
            placeholder="Tahun"
            value="{{ request('tahun') }}"
            class="border rounded p-2">

        <select name="bulan" class="border rounded p-2">
            <option value="">Semua Bulan</option>
            @for($i=1;$i<=12;$i++)
                <option value="{{ $i }}"
                {{ request('bulan') == $i ? 'selected' : '' }}>
                {{ $i }}
                </option>
                @endfor
        </select>

        <select name="jenis_kendaraan" class="border rounded p-2">
            <option value="">Semua Jenis</option>
            <option value="Motor" {{ request('jenis_kendaraan')=='Motor'?'selected':'' }}>Motor</option>
            <option value="Mobil" {{ request('jenis_kendaraan')=='Mobil'?'selected':'' }}>Mobil</option>
        </select>

        <button class="bg-blue-600 text-white rounded px-4">
            Filter
        </button>
    </form>

    {{-- TABEL --}}
    <div class="overflow-x-auto">
        <table class="w-full border text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border p-2">Wajib Pajak</th>
                    <th class="border p-2">No Polisi</th>
                    <th class="border p-2">Tahun</th>
                    <th class="border p-2">Nominal</th>
                    <th class="border p-2">Denda</th>
                    <th class="border p-2">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pajaks as $p)
                <tr>
                    <td class="border p-2">{{ $p->kendaraan->user->name }}</td>
                    <td class="border p-2">{{ $p->kendaraan->no_polisi }}</td>
                    <td class="border p-2">{{ $p->tahun_pajak }}</td>
                    <td class="border p-2">Rp {{ number_format($p->nominal) }}</td>
                    <td class="border p-2">Rp {{ number_format($p->denda) }}</td>
                    <td class="border p-2 font-semibold">
                        Rp {{ number_format($p->nominal + $p->denda) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- REKAP --}}
    <div class="mt-4 grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
        <div class="bg-gray-100 p-3 rounded">
            Total Transaksi: <b>{{ $rekap['total_transaksi'] }}</b>
        </div>
        <div class="bg-gray-100 p-3 rounded">
            Total Pajak: <b>Rp {{ number_format($rekap['total_pajak']) }}</b>
        </div>
        <div class="bg-gray-100 p-3 rounded">
            Total Denda: <b>Rp {{ number_format($rekap['total_denda']) }}</b>
        </div>
        <div class="bg-gray-100 p-3 rounded">
            Total Bayar: <b>Rp {{ number_format($rekap['total_bayar']) }}</b>
        </div>
    </div>

</div>
@endsection