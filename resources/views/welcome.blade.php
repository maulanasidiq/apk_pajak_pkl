<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SI-PKB | Sistem Informasi Pajak Kendaraan Bermotor</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col">

    {{-- HEADER --}}
    <header class="bg-blue-800 text-white">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">
            <div class="flex items-center gap-3">
                <div class="bg-white text-blue-800 font-bold rounded-lg px-3 py-1">
                    SI-PKB
                </div>
                <div class="text-sm leading-tight">
                    <div class="font-semibold">Sistem Informasi Pajak Kendaraan Bermotor</div>
                    <div class="text-blue-200 text-xs">
                        Pemerintah Kota
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                @auth
                <a href="{{ route('dashboard') }}"
                    class="bg-white text-blue-800 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-100">
                    Dashboard
                </a>
                @else
                <a href="{{ route('login') }}"
                    class="text-sm hover:underline">
                    Login
                </a>

                @if (Route::has('register'))
                <a href="{{ route('register') }}"
                    class="bg-white text-blue-800 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-100">
                    Daftar
                </a>
                @endif
                @endauth
            </div>
        </div>
    </header>

    {{-- HERO --}}
    <main class="flex-1">
        <section class="bg-white">
            <div class="max-w-7xl mx-auto px-6 py-20 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">

                <div>
                    <h1 class="text-3xl md:text-4xl font-bold leading-tight text-gray-800">
                        Sistem Informasi Pajak<br>
                        Kendaraan Bermotor
                    </h1>

                    <p class="mt-4 text-gray-600 leading-relaxed">
                        Aplikasi resmi Pemerintah Kota untuk pengelolaan data kendaraan bermotor,
                        pajak tahunan, serta proses pembayaran dan verifikasi secara terintegrasi,
                        transparan, dan akuntabel.
                    </p>

                    <div class="mt-6 flex gap-4">
                        <a href="{{ route('login') }}"
                            class="bg-blue-800 text-white px-6 py-3 rounded-lg text-sm font-semibold hover:bg-blue-900">
                            Masuk Aplikasi
                        </a>

                        <a href="#fitur"
                            class="border border-blue-800 text-blue-800 px-6 py-3 rounded-lg text-sm font-semibold hover:bg-blue-50">
                            Informasi Layanan
                        </a>
                    </div>
                </div>

                {{-- Ilustrasi sederhana --}}
                <div class="hidden md:flex justify-center">
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-8 w-full max-w-sm">
                        <ul class="space-y-4 text-sm">
                            <li class="flex gap-3">
                                <span class="text-blue-800 font-bold">✓</span>
                                Pengelolaan data kendaraan
                            </li>
                            <li class="flex gap-3">
                                <span class="text-blue-800 font-bold">✓</span>
                                Informasi pajak tahunan
                            </li>
                            <li class="flex gap-3">
                                <span class="text-blue-800 font-bold">✓</span>
                                Verifikasi pembayaran oleh petugas
                            </li>
                            <li class="flex gap-3">
                                <span class="text-blue-800 font-bold">✓</span>
                                Audit log & transparansi data
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </section>

        {{-- FITUR --}}
        <section id="fitur" class="bg-gray-50 py-16">
            <div class="max-w-7xl mx-auto px-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-10">
                    Layanan Utama Sistem
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <div class="bg-white border rounded-lg p-6">
                        <h3 class="font-semibold mb-2">Data Kendaraan</h3>
                        <p class="text-sm text-gray-600">
                            Pengelolaan data kendaraan bermotor milik wajib pajak secara terstruktur
                            dan terdokumentasi.
                        </p>
                    </div>

                    <div class="bg-white border rounded-lg p-6">
                        <h3 class="font-semibold mb-2">Pajak Kendaraan</h3>
                        <p class="text-sm text-gray-600">
                            Informasi pajak tahunan, status pembayaran, serta proses pengajuan
                            pembayaran secara resmi.
                        </p>
                    </div>

                    <div class="bg-white border rounded-lg p-6">
                        <h3 class="font-semibold mb-2">Riwayat & Verifikasi</h3>
                        <p class="text-sm text-gray-600">
                            Riwayat pembayaran, verifikasi oleh petugas, dan pencatatan audit log
                            untuk transparansi.
                        </p>
                    </div>

                </div>
            </div>
        </section>
    </main>

    {{-- FOOTER --}}
    <footer class="bg-blue-900 text-blue-200 text-sm">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between">
            <span>
                © {{ date('Y') }} Pemerintah Kota
            </span>
            <span>
                Sistem Informasi Pajak Kendaraan Bermotor
            </span>
        </div>
    </footer>

</body>

</html>