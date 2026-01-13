<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SI-PKB | Sistem Informasi Pajak Kendaraan Bermotor</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .font-inter {
            font-family: 'Inter', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col selection:bg-blue-100 selection:text-blue-900">

    {{-- HEADER --}}
    <header class="sticky top-0 z-50 glass">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">
            <div class="flex items-center gap-4">
                <div class="bg-gradient-to-br from-blue-700 to-blue-900 text-white font-extrabold rounded-xl px-4 py-2 shadow-lg shadow-blue-200 tracking-tighter transition-transform hover:scale-105">
                    SI-PKB
                </div>
                <div class="hidden sm:block leading-tight border-l border-slate-200 pl-4">
                    <div class="font-bold text-slate-800 text-sm uppercase tracking-wider">Sistem Informasi Pajak</div>
                    <div class="text-blue-600 text-xs font-semibold">Pemerintah Kota</div>
                </div>
            </div>

            <div class="flex items-center gap-2">
                @auth
                <a href="{{ route('dashboard') }}"
                    class="bg-slate-900 text-white px-5 py-2.5 rounded-full text-sm font-bold hover:bg-slate-800 hover:shadow-lg transition-all active:scale-95">
                    Dashboard
                </a>
                @else
                <a href="{{ route('login') }}"
                    class="text-slate-600 px-4 py-2 text-sm font-semibold hover:text-blue-700 transition-colors">
                    Masuk
                </a>

                @if (Route::has('register'))
                <a href="{{ route('register') }}"
                    class="bg-blue-700 text-white px-6 py-2.5 rounded-full text-sm font-bold hover:bg-blue-800 hover:shadow-lg shadow-blue-200 transition-all active:scale-95">
                    Daftar Baru
                </a>
                @endif
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        {{-- HERO SECTION --}}
        <section class="relative overflow-hidden pt-16 pb-24 md:pt-24 md:pb-32">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full -z-10 pointer-events-none">
                <div class="absolute top-[-10%] right-[-10%] w-[500px] h-[500px] bg-blue-100 rounded-full blur-[120px] opacity-60"></div>
                <div class="absolute bottom-[-10%] left-[-10%] w-[400px] h-[400px] bg-indigo-100 rounded-full blur-[100px] opacity-50"></div>
            </div>

            <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="space-y-8 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 bg-blue-50 border border-blue-100 text-blue-700 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-600"></span>
                        </span>
                        Layanan Digital Terpadu
                    </div>

                    <h1 class="text-4xl md:text-6xl font-extrabold leading-[1.1] text-slate-900 tracking-tight">
                        Bayar Pajak <span class="bg-gradient-to-r from-blue-700 to-indigo-600 bg-clip-text text-transparent">Lebih Mudah</span> & Cepat.
                    </h1>

                    <p class="text-lg text-slate-600 font-inter leading-relaxed max-w-xl mx-auto lg:mx-0">
                        Platform resmi Pemerintah Kota untuk transparansi data kendaraan,
                        estimasi pajak tahunan, dan verifikasi pembayaran dalam satu genggaman.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="{{ route('login') }}"
                            class="group relative bg-slate-900 text-white px-8 py-4 rounded-2xl font-bold shadow-2xl hover:bg-slate-800 transition-all flex items-center justify-center gap-2">
                            Mulai Sekarang
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </a>

                        <a href="#fitur"
                            class="bg-white text-slate-700 border border-slate-200 px-8 py-4 rounded-2xl font-bold hover:bg-slate-50 transition-all text-center">
                            Pelajari Layanan
                        </a>
                    </div>
                </div>

                {{-- FEATURE CARD ILLUSTRATION --}}
                <div class="relative group">
                    <div class="absolute -inset-4 bg-gradient-to-tr from-blue-500 to-indigo-500 rounded-[2rem] blur-2xl opacity-10 group-hover:opacity-20 transition-opacity"></div>
                    <div class="relative bg-white border border-slate-100 rounded-[2rem] p-8 shadow-2xl shadow-blue-900/5">
                        <div class="space-y-6">
                            <div class="flex items-center justify-between border-b border-slate-50 pb-4">
                                <span class="text-slate-900 font-bold">Ringkasan Layanan</span>
                                <span class="text-blue-600 text-xs font-bold bg-blue-50 px-3 py-1 rounded-full uppercase">Online 24/7</span>
                            </div>

                            @php
                            $features = [
                            ['icon' => '🚗', 'title' => 'Cek Data Kendaraan', 'desc' => 'Validasi data STNK real-time'],
                            ['icon' => '💰', 'title' => 'Estimasi Pajak', 'desc' => 'Hitung kewajiban tanpa denda'],
                            ['icon' => '🛡️', 'title' => 'Verifikasi Aman', 'desc' => 'Sistem audit log terenkripsi'],
                            ];
                            @endphp

                            @foreach($features as $f)
                            <div class="flex items-center gap-4 p-4 rounded-2xl hover:bg-slate-50 transition-colors border border-transparent hover:border-slate-100">
                                <div class="w-12 h-12 shrink-0 bg-white shadow-md rounded-xl flex items-center justify-center text-xl">
                                    {{ $f['icon'] }}
                                </div>
                                <div>
                                    <div class="font-bold text-slate-800 text-sm">{{ $f['title'] }}</div>
                                    <div class="text-slate-500 text-xs font-inter">{{ $f['desc'] }}</div>
                                </div>
                                <div class="ml-auto">
                                    <svg class="w-5 h-5 text-slate-300" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- FITUR / SERVICES --}}
        <section id="fitur" class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center max-w-2xl mx-auto mb-16">
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-4">Layanan Unggulan Kami</h2>
                    <p class="text-slate-500 font-inter">Dirancang untuk memudahkan administrasi perpajakan bagi warga dan efisiensi kerja bagi petugas pemerintah.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="group p-8 rounded-3xl bg-slate-50 border border-slate-100 hover:bg-white hover:shadow-xl hover:-translate-y-2 transition-all duration-300">
                        <div class="w-14 h-14 bg-blue-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-blue-200">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-3">Data Kendaraan</h3>
                        <p class="text-slate-600 font-inter text-sm leading-relaxed">
                            Database terpusat yang memudahkan pencarian data teknis kendaraan berdasarkan nomor plat secara cepat dan akurat.
                        </p>
                    </div>

                    <div class="group p-8 rounded-3xl bg-slate-50 border border-slate-100 hover:bg-white hover:shadow-xl hover:-translate-y-2 transition-all duration-300">
                        <div class="w-14 h-14 bg-indigo-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-indigo-200">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-3">Pajak Tahunan</h3>
                        <p class="text-slate-600 font-inter text-sm leading-relaxed">
                            Informasi tagihan pajak yang transparan, termasuk rincian biaya pokok dan denda yang dapat dipantau oleh wajib pajak.
                        </p>
                    </div>

                    <div class="group p-8 rounded-3xl bg-slate-50 border border-slate-100 hover:bg-white hover:shadow-xl hover:-translate-y-2 transition-all duration-300">
                        <div class="w-14 h-14 bg-emerald-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-emerald-200">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-3">Audit & Verifikasi</h3>
                        <p class="text-slate-600 font-inter text-sm leading-relaxed">
                            Setiap transaksi dan perubahan data terekam secara sistematis untuk menjamin akuntabilitas petugas lapangan.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- FOOTER --}}
    <footer class="bg-slate-950 text-slate-400 py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6 border-b border-slate-800 pb-8">
                <div class="flex items-center gap-3">
                    <div class="bg-blue-600 text-white font-black rounded-lg px-3 py-1 text-sm">SI-PKB</div>
                    <span class="text-white font-bold tracking-tight">Pemerintah Kota</span>
                </div>
                <div class="flex gap-6 text-sm font-medium">
                    <a href="#" class="hover:text-white transition-colors">Syarat & Ketentuan</a>
                    <a href="#" class="hover:text-white transition-colors">Kebijakan Privasi</a>
                    <a href="#" class="hover:text-white transition-colors">Bantuan</a>
                </div>
            </div>
            <div class="flex flex-col md:flex-row justify-between items-center mt-8 text-xs gap-4 text-center">
                <span>© {{ date('Y') }} Sistem Informasi Pajak Kendaraan Bermotor. All rights reserved.</span>
                <span class="font-inter">Dibangun dengan ❤️ untuk pelayanan publik yang lebih baik.</span>
            </div>
        </div>
    </footer>

</body>

</html>