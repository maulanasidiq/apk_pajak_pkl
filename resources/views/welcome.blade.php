<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SI-PKB | Sistem Informasi Pajak Kendaraan Bermotor</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-blue-600 to-blue-800 min-h-screen text-white">

    {{-- Navbar --}}
    <nav class="flex justify-between items-center px-8 py-6">
        <h1 class="text-xl font-bold tracking-wide">
            SI-PKB
        </h1>

        <div class="space-x-4">
            @auth
            <a href="{{ route('dashboard') }}"
                class="bg-white text-blue-700 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 transition">
                Dashboard
            </a>
            @else
            <a href="{{ route('login') }}"
                class="font-semibold hover:underline">
                Login
            </a>

            @if (Route::has('register'))
            <a href="{{ route('register') }}"
                class="bg-white text-blue-700 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 transition">
                Register
            </a>
            @endif
            @endauth
        </div>
    </nav>

    {{-- Hero --}}
    <section class="flex flex-col items-center justify-center text-center px-6 mt-20">
        <h2 class="text-4xl md:text-5xl font-bold leading-tight">
            Sistem Informasi<br>Pajak Kendaraan Bermotor
        </h2>

        <p class="mt-6 max-w-2xl text-blue-100 text-lg">
            Aplikasi berbasis web untuk pengelolaan data kendaraan, pajak tahunan,
            dan riwayat pembayaran secara terintegrasi.
        </p>

        <div class="mt-8 flex gap-4">
            <a href="{{ route('login') }}"
                class="bg-white text-blue-700 px-6 py-3 rounded-xl font-semibold hover:bg-gray-100 transition">
                Mulai Sekarang
            </a>

            <a href="#fitur"
                class="border border-white px-6 py-3 rounded-xl font-semibold hover:bg-white hover:text-blue-700 transition">
                Lihat Fitur
            </a>
        </div>
    </section>

    {{-- Features --}}
    <section id="fitur" class="mt-32 px-6">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">

            <div class="bg-white/10 backdrop-blur p-6 rounded-xl">
                <h3 class="text-xl font-semibold mb-2">🚗 Data Kendaraan</h3>
                <p class="text-blue-100 text-sm">
                    Pengelolaan data kendaraan bermotor milik wajib pajak secara terstruktur.
                </p>
            </div>

            <div class="bg-white/10 backdrop-blur p-6 rounded-xl">
                <h3 class="text-xl font-semibold mb-2">💰 Pajak Kendaraan</h3>
                <p class="text-blue-100 text-sm">
                    Informasi pajak tahunan, status pembayaran, dan potensi denda.
                </p>
            </div>

            <div class="bg-white/10 backdrop-blur p-6 rounded-xl">
                <h3 class="text-xl font-semibold mb-2">📊 Riwayat Pembayaran</h3>
                <p class="text-blue-100 text-sm">
                    Riwayat pembayaran pajak kendaraan yang tersimpan aman dan rapi.
                </p>
            </div>

        </div>
    </section>

    {{-- Footer --}}
    <footer class="mt-32 text-center text-blue-200 text-sm pb-6">
        © {{ date('Y') }} Sistem Informasi Pajak Kendaraan Bermotor
    </footer>

</body>

</html>