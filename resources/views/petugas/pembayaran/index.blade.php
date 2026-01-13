@extends('layouts.app-sidebar')
@section('title','Verifikasi Pembayaran Pajak')

@section('content')
<div class="bg-white p-6 rounded-xl shadow">

    <h3 class="font-semibold text-lg mb-4">
        Daftar Pengajuan Pembayaran Pajak
    </h3>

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
                    <th class="border p-2">Bukti</th>
                    <th class="border p-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pajaks as $p)
                @php
                $denda = \App\Services\PajakService::hitungDenda($p);
                $total = $p->nominal + $denda;
                @endphp
                <tr>
                    <td class="border p-2">
                        {{ $p->kendaraan->user->name }}<br>
                        <span class="text-xs text-gray-500">
                            {{ $p->kendaraan->user->email }}
                        </span>
                    </td>
                    <td class="border p-2">{{ $p->kendaraan->no_polisi }}</td>
                    <td class="border p-2">{{ $p->tahun_pajak }}</td>
                    <td class="border p-2">
                        Rp {{ number_format($p->nominal,0,',','.') }}
                    </td>
                    <td class="border p-2 text-red-600">
                        Rp {{ number_format($denda,0,',','.') }}
                    </td>
                    <td class="border p-2 font-semibold">
                        Rp {{ number_format($total,0,',','.') }}
                    </td>

                    {{-- BUKTI --}}
                    <td class="border p-2 text-center">
                        @if($p->bukti_pembayaran)
                        <a href="{{ asset('storage/'.$p->bukti_pembayaran) }}"
                            target="_blank"
                            class="text-blue-600 underline text-xs">
                            Lihat Bukti
                        </a>
                        @else
                        <span class="text-gray-400 text-xs">Tidak ada</span>
                        @endif
                    </td>

                    {{-- AKSI --}}
                    <td class="border p-2 text-center">
                        <div class="flex justify-center gap-2">
                            <form method="POST"
                                action="{{ route('petugas.pembayaran.approve',$p) }}">
                                @csrf
                                <button
                                    class="bg-green-600 text-white px-3 py-1 rounded text-xs">
                                    Setujui
                                </button>
                            </form>

                            <form method="POST"
                                action="{{ route('petugas.pembayaran.reject',$p) }}">
                                @csrf
                                <button
                                    class="bg-red-600 text-white px-3 py-1 rounded text-xs">
                                    Tolak
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center p-4 text-gray-500">
                        Tidak ada pengajuan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection