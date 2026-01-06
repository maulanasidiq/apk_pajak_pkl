@extends('layouts.app-sidebar')

@section('title', 'Riwayat Pembayaran')

@section('content')
<div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">

    <h3 class="font-semibold text-lg mb-4">
        Riwayat Pembayaran Pajak
    </h3>

    <div class="overflow-x-auto">
        <table class="w-full border text-sm">
            <thead class="bg-gray-100 dark:bg-gray-700">
                <tr>
                    <th class="border p-2">No Polisi</th>
                    <th class="border p-2">Tahun Pajak</th>
                    <th class="border p-2">Nominal</th>
                    <th class="border p-2">Denda</th>
                    <th class="border p-2">Total</th>
                    <th class="border p-2">Tanggal Bayar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pajaks as $p)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                    <td class="border p-2">{{ $p->kendaraan->no_polisi }}</td>
                    <td class="border p-2">{{ $p->tahun_pajak }}</td>
                    <td class="border p-2">
                        Rp {{ number_format($p->nominal) }}
                    </td>
                    <td class="border p-2">
                        Rp {{ number_format($p->denda) }}
                    </td>
                    <td class="border p-2 font-semibold">
                        Rp {{ number_format($p->nominal + $p->denda) }}
                    </td>
                    <td class="border p-2">
                        {{ $p->tanggal_bayar?->format('d-m-Y') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center p-4 text-gray-500">
                        Belum ada riwayat pembayaran
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection