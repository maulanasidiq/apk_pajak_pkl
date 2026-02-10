@php
$menu = 'flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group';
$active = 'bg-white/10 text-white shadow-sm ring-1 ring-white/20';
$inactive = 'text-blue-100 hover:bg-white/5 hover:text-white';
@endphp

<aside
    x-data="{ open: true }"
    :class="open ? 'w-72' : 'w-20'"
    class="min-h-screen bg-gradient-to-b from-blue-900 to-blue-800 flex flex-col transition-all duration-300 ease-in-out shadow-2xl border-r border-white/10">

    {{-- BRAND SECTION --}}
    <div class="px-6 py-8 flex items-center justify-between overflow-hidden">
        <div x-show="open"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-x-4"
            x-transition:enter-end="opacity-100 translate-x-0"
            class="flex items-center gap-3">
            <div class="p-2 bg-white rounded-lg shadow-inner">
                <svg class="w-6 h-6 text-blue-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-black text-white tracking-tighter leading-none">SI-PKB</h1>
                <p class="text-[10px] uppercase font-bold text-blue-300 tracking-widest mt-1 opacity-80">Dashboard Pusat</p>
            </div>
        </div>

        <button @click="open = !open"
            class="text-blue-200 hover:text-white hover:bg-white/10 p-2 rounded-xl transition-colors outline-none ring-offset-2 ring-offset-blue-800 focus:ring-2 focus:ring-white/20">
            <template x-if="open">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path>
                </svg>
            </template>
            <template x-if="!open">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </template>
        </button>
    </div>

    {{-- NAVIGATION --}}
    @auth
    <nav class="flex-1 px-4 py-2 space-y-2 overflow-y-auto scrollbar-hide">

        {{-- LABEL ROLE (Show only if open) --}}
        <p x-show="open" class="px-4 text-[10px] font-black text-blue-400 uppercase tracking-[0.2em] mb-2 opacity-60">Utama</p>

        {{-- ADMIN MENU --}}
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="{{ $menu }} {{ request()->routeIs('admin.dashboard') ? $active : $inactive }}">
            <span class="p-1 rounded bg-white/5 group-hover:scale-110 transition-transform">🛠️</span>
            <span x-show="open" class="font-bold text-sm tracking-tight">Dashboard Admin</span>
        </a>
        <a href="{{ route('admin.users.index') }}" class="{{ $menu }} {{ request()->routeIs('admin.users.*') ? $active : $inactive }}">
            <span class="p-1 rounded bg-white/5 group-hover:scale-110 transition-transform">👥</span>
            <span x-show="open" class="font-bold text-sm tracking-tight">Manajemen User</span>
        </a>
        <a href="{{ route('admin.audit-log') }}" class="{{ $menu }} {{ request()->routeIs('admin.audit-log') ? $active : $inactive }}">
            <span class="p-1 rounded bg-white/5 group-hover:scale-110 transition-transform">📜</span>
            <span x-show="open" class="font-bold text-sm tracking-tight">Audit Log</span>
        </a>
        <a href="{{ route('admin.rekap-pajak') }}" class="{{ $menu }} {{ request()->routeIs('admin.rekap-pajak') ? $active : $inactive }}">
            <span class="p-1 rounded bg-white/5 group-hover:scale-110 transition-transform">📊</span>
            <span x-show="open" class="font-bold text-sm tracking-tight">Rekap Pajak</span>
        </a>
        <a href="{{ route('admin.laporan-tunggakan') }}"
            class="{{ $menu }} {{ request()->routeIs('admin.laporan-tunggakan*') ? $active : $inactive }}">
            <span class="p-1 rounded bg-white/5 group-hover:scale-110 transition-transform">⚠️</span>
            <span x-show="open" class="font-bold text-sm tracking-tight">
                Tunggakan Pajak
            </span>
        </a>
        <a href="{{ route('admin.kinerja-petugas') }}"
            class="{{ $menu }} {{ request()->routeIs('admin.kinerja-petugas') ? $active : $inactive }}">
            <span class="p-1">📈</span>
            <span x-show="open" class="font-bold text-sm tracking-tight">Kinerja Petugas</span>
        </a>
        {{-- Tambahkan ini di bawah menu Rekap Pajak atau Audit Log --}}
        <a href="{{ route('admin.statistik-jenis') }}"
            class="{{ $menu }} {{ request()->routeIs('admin.statistik-jenis') ? $active : $inactive }}">
            <span class="p-1">📊</span>
            <span x-show="open" class="font-bold text-sm tracking-tight">Statistik Jenis</span>
        </a>

        {{-- Inventaris Kendaraan --}}
        <a href="{{ route('admin.kendaraan.index') }}" class="{{ $menu }} {{ Request::is('*kendaraan*') ? $active : $inactive }}">
            <span class="p-1 rounded bg-white/5 group-hover:scale-110 transition-transform">🚗</span>
            <span x-show="open" class="font-bold text-sm tracking-tight">Inventaris Kendaraan</span>
        </a>

        @endif

        {{-- PETUGAS MENU --}}
        @if(auth()->user()->role === 'petugas')
        <a href="{{ route('petugas.dashboard') }}" class="{{ $menu }} {{ request()->routeIs('petugas.dashboard') ? $active : $inactive }}">
            <span class="p-1 rounded bg-white/5 group-hover:scale-110 transition-transform">📋</span>
            <span x-show="open" class="font-bold text-sm tracking-tight">Dashboard Petugas</span>
        </a>
        <a href="{{ route('petugas.pembayaran.index') }}" class="{{ $menu }} {{ request()->routeIs('petugas.pembayaran.*') ? $active : $inactive }}">
            <span class="p-1 rounded bg-white/5 group-hover:scale-110 transition-transform">💳</span>
            <span x-show="open" class="font-bold text-sm tracking-tight">Verifikasi Pembayaran</span>
        </a>
        @endif

        {{-- USER MENU --}}
        @if(auth()->user()->role === 'user')
        <a href="{{ route('dashboard') }}" class="{{ $menu }} {{ request()->routeIs('dashboard') ? $active : $inactive }}">
            <span class="p-1 rounded bg-white/5 group-hover:scale-110 transition-transform">🏠</span>
            <span x-show="open" class="font-bold text-sm tracking-tight">Dashboard</span>
        </a>
        <a href="{{ route('kendaraan.index') }}" class="{{ $menu }} {{ request()->routeIs('kendaraan.*') ? $active : $inactive }}">
            <span class="p-1 rounded bg-white/5 group-hover:scale-110 transition-transform">🚗</span>
            <span x-show="open" class="font-bold text-sm tracking-tight">Data Kendaraan</span>
        </a>
        <a href="{{ route('pajak.index') }}" class="{{ $menu }} {{ request()->routeIs('pajak.*') ? $active : $inactive }}">
            <span class="p-1 rounded bg-white/5 group-hover:scale-110 transition-transform">💰</span>
            <span x-show="open" class="font-bold text-sm tracking-tight">Pajak Kendaraan</span>
        </a>
        <a href="{{ route('pembayaran.index') }}" class="{{ $menu }} {{ request()->routeIs('pembayaran.*') ? $active : $inactive }}">
            <span class="p-1 rounded bg-white/5 group-hover:scale-110 transition-transform">💳</span>
            <span x-show="open" class="font-bold text-sm tracking-tight">Riwayat Pembayaran</span>
        </a>
        @endif

        <div x-show="open" class="my-4 border-t border-white/5 mx-4"></div>

        {{-- UMUM --}}
        <a href="{{ route('profile.edit') }}" class="{{ $menu }} {{ request()->routeIs('profile.*') ? $active : $inactive }}">
            <span class="p-1 rounded bg-white/5 group-hover:scale-110 transition-transform">👤</span>
            <span x-show="open" class="font-bold text-sm tracking-tight">Profil Saya</span>
        </a>
    </nav>
    @endauth

    {{-- FOOTER / LOGOUT --}}
    <div class="p-4 bg-black/10">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="w-full flex items-center gap-3 px-4 py-3 text-sm font-bold text-red-200 hover:bg-red-500/20 hover:text-red-100 rounded-xl transition-all duration-200 group">
                <span class="group-hover:-translate-x-1 transition-transform">🚪</span>
                <span x-show="open">Keluar Sistem</span>
            </button>
        </form>
    </div>
</aside>