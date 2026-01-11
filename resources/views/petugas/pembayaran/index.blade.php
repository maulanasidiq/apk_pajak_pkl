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
                    <th class="border p-2">Nama Wajib Pajak</th>
                    <th class="border p-2">Email</th>
                    <th class="border p-2">No Polisi</th>
                    <th class="border p-2">Merk / Model</th>
                    <th class="border p-2">Tahun Pajak</th>
                    <th class="border p-2">Nominal</th>
                    <th class="border p-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pajaks as $p)
                <tr>
                    <td class="border p-2">
                        {{ $p->kendaraan->user->name }}
                    </td>
                    <td class="border p-2">
                        {{ $p->kendaraan->user->email }}
                    </td>
                    <td class="border p-2">
                        {{ $p->kendaraan->no_polisi }}
                    </td>
                    <td class="border p-2">
                        {{ $p->kendaraan->merk }} {{ $p->kendaraan->model }}
                    </td>
                    <td class="border p-2">
                        {{ $p->tahun_pajak }}
                    </td>
                    <td class="border p-2">
                        Rp {{ number_format($p->nominal) }}
                    </td>
                    <td class="border p-2 text-center">
                        <div class="flex justify-center gap-2">

                            {{-- APPROVE --}}
                            <form method="POST"
                                action="{{ route('petugas.pembayaran.approve',$p) }}">
                                @csrf
                                <button
                                    class="bg-green-600 text-white px-3 py-1 rounded text-xs">
                                    Setujui
                                </button>
                            </form>

                            {{-- REJECT --}}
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
                    <td colspan="7" class="text-center p-4 text-gray-500">
                        Tidak ada pengajuan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection