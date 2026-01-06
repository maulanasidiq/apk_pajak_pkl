@extends('layouts.app-sidebar')

@section('title', 'Data Kendaraan')

@section('content')
<div class="bg-white p-6 rounded-xl shadow">

    <div class="flex justify-between items-center mb-4">
        <h3 class="font-semibold text-lg">Daftar Kendaraan</h3>
        <a href="{{ route('kendaraan.create') }}"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            + Tambah Kendaraan
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 border">No Polisi</th>
                    <th class="p-2 border">Jenis</th>
                    <th class="p-2 border">Merk</th>
                    <th class="p-2 border">Model</th>
                    <th class="p-2 border">Tahun</th>
                    <th class="p-2 border">Warna</th>
                    <th class="p-2 border text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kendaraans as $k)
                <tr class="hover:bg-gray-50">
                    <td class="p-2 border">{{ $k->no_polisi }}</td>
                    <td class="p-2 border">{{ $k->jenis_kendaraan }}</td>
                    <td class="p-2 border">{{ $k->merk }}</td>
                    <td class="p-2 border">{{ $k->model }}</td>
                    <td class="p-2 border">{{ $k->tahun }}</td>
                    <td class="p-2 border">{{ $k->warna }}</td>
                    <td class="p-2 border text-center">
                        <div class="flex justify-center gap-2">

                            {{-- Edit --}}
                            <a href="{{ route('kendaraan.edit', $k) }}"
                                class="text-blue-600 hover:underline">
                                Edit
                            </a>

                            {{-- Delete --}}
                            <form method="POST"
                                action="{{ route('kendaraan.destroy', $k) }}"
                                onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?')">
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
                    <td colspan="7" class="text-center p-4 text-gray-500">
                        Belum ada data kendaraan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection