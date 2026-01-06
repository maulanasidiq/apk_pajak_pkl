<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'SI-PKB') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 dark:bg-gray-900">

    <div class="flex">

        {{-- Sidebar --}}
        @include('layouts.sidebar')

        {{-- Content --}}
        <div class="flex-1 min-h-screen flex flex-col">

            {{-- Topbar --}}
            <div class="bg-white dark:bg-gray-800 shadow-sm px-6 py-4 flex justify-between items-center">
                <h2 class="font-semibold text-lg text-gray-800 dark:text-gray-200">
                    @yield('title', 'Dashboard')
                </h2>

                <div class="flex items-center space-x-3">
                    <span class="text-sm text-gray-600 dark:text-gray-300">
                        {{ Auth::user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-sm text-red-500 hover:text-red-600 transition">
                            Logout
                        </button>
                    </form>
                </div>
            </div>

            {{-- Page Content --}}
            <main class="flex-1 p-6">
                @yield('content')
            </main>

        </div>
    </div>

</body>

</html>