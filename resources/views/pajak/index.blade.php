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
                    <th class="border p-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pajaks as $p)
                <tr class="hover:bg-gray-50">
                    <td class="border p-2">{{ $p->kendaraan->no_polisi }}</td>
                    <td class="border p-2">{{ $p->tahun_pajak }}</td>
                    <td class="border p-2">
                        Rp {{ number_format($p->nominal) }}
                    </td>
                    <td class="border p-2">
                        <span class="px-2 py-1 rounded text-white text-xs
                            {{ $p->status == 'LUNAS' ? 'bg-green-600' : 'bg-red-600' }}">
                            {{ $p->status }}
                        </span>
                    </td>
                    <td class="border p-2 text-center">
                        <div class="flex justify-center gap-2">

                            {{-- Edit --}}
                            <a href="{{ route('pajak.edit',$p) }}"
                                class="text-blue-600 hover:underline">
                                Edit
                            </a>

                            {{-- Bayar --}}
                            @if($p->status === 'BELUM')
                            <form method="POST"
                                action="{{ route('pajak.bayar', $p) }}"
                                onsubmit="return confirm('Bayar pajak ini sekarang?')">
                                @csrf
                                <button class="text-green-600 hover:underline">
                                    Bayar
                                </button>
                            </form>
                            @endif

                            {{-- Hapus --}}
                            <form method="POST"
                                action="{{ route('pajak.destroy',$p) }}"
                                onsubmit="return confirm('Hapus data pajak ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:underline">
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center p-4 text-gray-500">
                        Belum ada data pajak kendaraan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection