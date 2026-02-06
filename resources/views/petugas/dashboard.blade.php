@extends('layouts.app-sidebar')
@section('title','Dashboard Petugas')

@section('content')
<div class="space-y-8">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Dashboard Petugas</h1>
            <p class="text-sm text-gray-500">Monitoring & verifikasi pembayaran pajak kendaraan secara real-time.</p>
        </div>
        <div class="flex items-center gap-2 text-sm font-medium text-gray-500 bg-white px-4 py-2 rounded-lg shadow-sm border border-gray-100">
            <span class="relative flex h-3 w-3">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
            </span>
            Sistem Aktif
        </div>
    </div>

    {{-- STAT CARD --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-3 opacity-10 group-hover:opacity-20 transition-opacity">
                <svg class="w-16 h-16 text-yellow-600" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <p class="text-sm font-semibold text-yellow-600 uppercase tracking-wider">Perlu Verifikasi</p>
            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $menunggu }}</p>
            <div class="mt-4 flex items-center text-xs font-medium text-yellow-700 bg-yellow-50 px-2 py-1 rounded w-max">
                Segera Proses
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-3 opacity-10 group-hover:opacity-20 transition-opacity">
                <svg class="w-16 h-16 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <p class="text-sm font-semibold text-green-600 uppercase tracking-wider">Lunas Hari Ini</p>
            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $lunasHariIni }}</p>
            <div class="mt-4 flex items-center text-xs font-medium text-green-700 bg-green-50 px-2 py-1 rounded w-max">
                Terverifikasi
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-3 opacity-10 group-hover:opacity-20 transition-opacity">
                <svg class="w-16 h-16 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
            <p class="text-sm font-semibold text-blue-600 uppercase tracking-wider">Total Lunas</p>
            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalLunas }}</p>
            <div class="mt-4 flex items-center text-xs font-medium text-blue-700 bg-blue-50 px-2 py-1 rounded w-max">
                Akumulasi Sistem
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-3 opacity-10 group-hover:opacity-20 transition-opacity">
                <svg class="w-16 h-16 text-red-600" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <p class="text-sm font-semibold text-red-600 uppercase tracking-wider">Total Ditolak</p>
            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalDitolak }}</p>
            <div class="mt-4 flex items-center text-xs font-medium text-red-700 bg-red-50 px-2 py-1 rounded w-max">
                Data Bermasalah
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- QUICK ACTION --}}
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-8 flex flex-col justify-center items-center text-center space-y-4">
            <div class="bg-blue-50 p-4 rounded-full">
                <svg class="w-12 h-12 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
            </div>
            <div class="max-w-xs">
                <h3 class="font-bold text-xl text-gray-800">Verifikasi Pembayaran</h3>
                <p class="text-sm text-gray-500 mt-2">Periksa bukti pembayaran wajib pajak dan berikan status verifikasi dengan cepat.</p>
            </div>
            <a href="{{ route('petugas.pembayaran.index') }}"
                class="inline-flex items-center px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-200 transition-all transform active:scale-95 group">
                Mulai Verifikasi Sekarang
                <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                </svg>
            </a>
        </div>

        {{-- INFO / NOTES --}}
        <div class="bg-indigo-600 rounded-2xl shadow-xl p-8 text-white relative overflow-hidden">
            <div class="relative z-10">
                <div class="flex items-center gap-2 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h3 class="font-bold text-lg">Catatan Penting</h3>
                </div>
                <ul class="space-y-4 text-indigo-100 text-sm leading-relaxed">
                    <li class="flex items-start gap-3">
                        <span class="bg-indigo-500 rounded-full p-1 mt-0.5 font-bold text-[10px]">01</span>
                        <span>Pastikan data kendaraan dan identitas wajib pajak sesuai sebelum verifikasi.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="bg-indigo-500 rounded-full p-1 mt-0.5 font-bold text-[10px]">02</span>
                        <span>Gunakan fitur <b>Cek Audit</b> jika terdapat ketidaksesuaian data transaksi.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="bg-indigo-500 rounded-full p-1 mt-0.5 font-bold text-[10px]">03</span>
                        <span>Semua tindakan petugas akan tercatat otomatis dalam <b>Sistem Audit Log</b>.</span>
                    </li>
                </ul>
            </div>
            <div class="absolute -bottom-12 -right-12 w-48 h-48 bg-indigo-500 rounded-full opacity-20"></div>
        </div>
    </div>
</div>
@endsection