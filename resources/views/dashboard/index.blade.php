@extends('layouts.app-sidebar')
@section('title', 'Dashboard')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-4 gap-6">

    <div class="bg-blue-600 text-white p-6 rounded-xl shadow">
        <p class="text-sm">Total Kendaraan</p>
        <h2 class="text-3xl font-bold">{{ $totalKendaraan }}</h2>
    </div>

    <div class="bg-indigo-600 text-white p-6 rounded-xl shadow">
        <p class="text-sm">Total Pajak</p>
        <h2 class="text-3xl font-bold">{{ $totalPajak }}</h2>
    </div>

    <div class="bg-green-600 text-white p-6 rounded-xl shadow">
        <p class="text-sm">Pajak Lunas</p>
        <h2 class="text-3xl font-bold">{{ $pajakLunas }}</h2>
    </div>

    <div class="bg-red-600 text-white p-6 rounded-xl shadow">
        <p class="text-sm">Pajak Belum</p>
        <h2 class="text-3xl font-bold">{{ $pajakBelum }}</h2>
    </div>

</div>

{{-- Info --}}
<div class="mt-6 bg-white p-6 rounded-xl shadow">
    <h3 class="font-semibold mb-2">Informasi</h3>
    <ul class="list-disc ml-5 text-sm text-gray-600">
        <li>Pastikan pajak kendaraan dibayar sebelum jatuh tempo</li>
        <li>Data pajak diambil dari kendaraan yang Anda miliki</li>
        <li>Status pajak akan berubah setelah pembayaran</li>
    </ul>
</div>

@endsection