@extends('layouts.app-sidebar')
@section('title','Dashboard Petugas')

@section('content')

{{-- Header --}}
<div class="mb-6">
    <h2 class="text-xl font-semibold">Dashboard Petugas</h2>
    <p class="text-gray-500 text-sm">
        Monitoring & verifikasi pembayaran pajak kendaraan
    </p>
</div>

{{-- STAT CARD --}}
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

    <div class="bg-yellow-100 border-l-4 border-yellow-500 p-4 rounded-lg">
        <h3 class="text-sm font-semibold text-yellow-800">
            Menunggu Verifikasi
        </h3>
        <p class="text-2xl font-bold text-yellow-900">
            {{ $menunggu }}
        </p>
    </div>

    <div class="bg-green-100 border-l-4 border-green-600 p-4 rounded-lg">
        <h3 class="text-sm font-semibold text-green-800">
            Lunas Hari Ini
        </h3>
        <p class="text-2xl font-bold text-green-900">
            {{ $lunasHariIni }}
        </p>
    </div>

    <div class="bg-blue-100 border-l-4 border-blue-600 p-4 rounded-lg">
        <h3 class="text-sm font-semibold text-blue-800">
            Total Lunas
        </h3>
        <p class="text-2xl font-bold text-blue-900">
            {{ $totalLunas }}
        </p>
    </div>

    <div class="bg-red-100 border-l-4 border-red-600 p-4 rounded-lg">
        <h3 class="text-sm font-semibold text-red-800">
            Ditolak
        </h3>
        <p class="text-2xl font-bold text-red-900">
            {{ $totalDitolak }}
        </p>
    </div>

</div>

{{-- QUICK ACTION --}}
<div class="bg-white rounded-xl shadow p-6 mb-8">
    <h3 class="font-semibold text-lg mb-4">
        Aksi Cepat
    </h3>

    <div class="flex flex-wrap gap-4">
        <a href="{{ route('petugas.pembayaran.index') }}"
            class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
            🔍 Verifikasi Pembayaran
        </a>
    </div>
</div>

{{-- INFO --}}
<div class="bg-gray-50 border p-4 rounded-lg text-sm text-gray-600">
    <p>
        💡 <strong>Catatan:</strong><br>
        Pastikan data kendaraan dan identitas wajib pajak sesuai sebelum melakukan verifikasi.
        Semua tindakan petugas akan tercatat dalam sistem audit.
    </p>
</div>

@endsection