@extends('layouts.app-sidebar')
@section('title','Pajak Kendaraan')

@section('content')
<div class="bg-white p-6 rounded-xl shadow">

    <div class="flex justify-between items-center mb-4">
        <h3 class="font-semibold text-lg">Data Pajak Kendaraan</h3>
        <a href="{{ route('pajak.create') }}"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Tambah Pajak
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border p-2">No Polisi</th>
                    <th class="border p-2">Tahun</th>
                    <th class="border p-2">Nominal</th>
                    <th class="border p-2">Status</th>
                    <th class="border p-2">Bukti</th>
                    <th class="border p-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pajaks as $p)
                <tr class="hover:bg-gray-50">
                    <td class="border p-2">{{ $p->kendaraan->no_polisi }}</td>
                    <td class="border p-2">{{ $p->tahun_pajak }}</td>
                    <td class="border p-2">
                        Rp {{ number_format($p->nominal,0,',','.') }}
                    </td>

                    {{-- STATUS --}}
                    <td class="border p-2">
                        <span class="px-2 py-1 rounded text-white text-xs
                            @if($p->status === 'LUNAS') bg-green-600
                            @elseif($p->status === 'MENUNGGU VERIFIKASI') bg-yellow-500
                            @elseif($p->status === 'DITOLAK') bg-gray-600
                            @else bg-red-600
                            @endif">
                            {{ $p->status }}
                        </span>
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
                        <span class="text-gray-400 text-xs">Belum ada</span>
                        @endif
                    </td>

                    {{-- AKSI --}}
                    <td class="border p-2 text-center">
                        <div class="flex flex-col items-center gap-2">

                            {{-- EDIT --}}
                            @if($p->status === 'BELUM LUNAS')
                            <a href="{{ route('pajak.edit',$p) }}"
                                class="text-blue-600 text-xs hover:underline">
                                Edit
                            </a>
                            @endif

                            {{-- UPLOAD BUKTI --}}
                            @if($p->status === 'BELUM LUNAS')
                            <form method="POST"
                                action="{{ route('pajak.upload-bukti',$p) }}"
                                enctype="multipart/form-data"
                                class="flex items-center gap-1">
                                @csrf
                                <input type="file"
                                    name="bukti_pembayaran"
                                    accept="image/*"
                                    required
                                    class="text-xs">
                                <button
                                    class="bg-indigo-600 text-white px-2 py-1 rounded text-xs">
                                    Upload
                                </button>
                            </form>
                            @endif

                            {{-- INFO --}}
                            @if($p->status === 'MENUNGGU VERIFIKASI')
                            <span class="text-gray-500 text-xs italic">
                                Menunggu verifikasi
                            </span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center p-4 text-gray-500">
                        Belum ada data pajak kendaraan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection