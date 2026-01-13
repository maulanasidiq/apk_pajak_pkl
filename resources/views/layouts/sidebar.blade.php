@php
$menu = 'flex items-center gap-3 px-4 py-3 rounded-lg transition-all';
$active = 'bg-blue-600 text-white shadow';
$inactive = 'text-blue-100 hover:bg-blue-700 hover:text-white';
@endphp

<aside
    x-data="{ open: true }"
    :class="open ? 'w-64' : 'w-20'"
    class="min-h-screen bg-blue-800 flex flex-col transition-all duration-300">

    {{-- Brand --}}
    <div class="px-4 py-5 border-b border-blue-700 flex items-center justify-between">
        <div x-show="open" class="text-white">
            <h1 class="text-lg font-bold tracking-wide">SI-PKB</h1>
            <p class="text-xs text-blue-200">Sistem Pajak Kendaraan</p>
        </div>

        <button @click="open = !open"
            class="text-white hover:bg-blue-700 p-2 rounded-lg">
            ☰
        </button>
    </div>

    @auth
    <nav class="flex-1 px-2 py-4 space-y-1">

        {{-- ADMIN --}}
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}"
            class="{{ $menu }} {{ request()->routeIs('admin.dashboard') ? $active : $inactive }}">
            <span class="text-lg">🛠️</span>
            <span x-show="open">Dashboard Admin</span>
        </a>

        <a href="{{ route('admin.users.index') }}"
            class="{{ $menu }} {{ request()->routeIs('admin.users.*') ? $active : $inactive }}">
            <span class="text-lg">👥</span>
            <span x-show="open">Manajemen User</span>
        </a>

        <a href="{{ route('admin.audit-log') }}"
            class="{{ $menu }} {{ request()->routeIs('admin.audit-log') ? $active : $inactive }}">
            <span class="text-lg">📜</span>
            <span x-show="open">Audit Log</span>
        </a>

        <a href="{{ route('admin.rekap-pajak') }}"
            class="{{ $menu }} {{ request()->routeIs('admin.rekap-pajak') ? $active : $inactive }}">
            📊 <span x-show="open">Rekap Pajak</span>
        </a>

        @endif


        {{-- PETUGAS --}}
        @if(auth()->user()->role === 'petugas')
        <a href="{{ route('petugas.dashboard') }}"
            class="{{ $menu }} {{ request()->routeIs('petugas.dashboard') ? $active : $inactive }}">
            📋 <span x-show="open">Dashboard Petugas</span>
        </a>

        <a href="{{ route('petugas.pembayaran.index') }}"
            class="{{ $menu }} {{ request()->routeIs('petugas.pembayaran.*') ? $active : $inactive }}">
            💳 <span x-show="open">Verifikasi Pembayaran</span>
        </a>
        @endif


        {{-- USER --}}
        @if(auth()->user()->role === 'user')
        <a href="{{ route('dashboard') }}"
            class="{{ $menu }} {{ request()->routeIs('dashboard') ? $active : $inactive }}">
            <span class="text-lg">🏠</span>
            <span x-show="open">Dashboard</span>
        </a>

        <a href="{{ route('kendaraan.index') }}"
            class="{{ $menu }} {{ request()->routeIs('kendaraan.*') ? $active : $inactive }}">
            <span class="text-lg">🚗</span>
            <span x-show="open">Data Kendaraan</span>
        </a>

        <a href="{{ route('pajak.index') }}"
            class="{{ $menu }} {{ request()->routeIs('pajak.*') ? $active : $inactive }}">
            <span class="text-lg">💰</span>
            <span x-show="open">Pajak Kendaraan</span>
        </a>

        <a href="{{ route('pembayaran.index') }}"
            class="{{ $menu }} {{ request()->routeIs('pembayaran.*') ? $active : $inactive }}">
            <span class="text-lg">💳</span>
            <span x-show="open">Riwayat Pembayaran</span>
        </a>
        @endif

        {{-- UMUM --}}
        <a href="{{ route('profile.edit') }}"
            class="{{ $menu }} {{ request()->routeIs('profile.*') ? $active : $inactive }}">
            <span class="text-lg">👤</span>
            <span x-show="open">Profil</span>
        </a>

    </nav>
    @endauth

    {{-- Logout --}}
    <div class="px-2 py-4 border-t border-blue-700">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                class="w-full flex items-center gap-3 px-4 py-2 text-sm text-blue-100 hover:text-red-300">
                <span>🚪</span>
                <span x-show="open">Logout</span>
            </button>
        </form>
    </div>

</aside>