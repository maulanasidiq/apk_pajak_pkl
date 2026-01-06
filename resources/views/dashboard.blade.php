<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Sistem Informasi Pajak Kendaraan Bermotor
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p>Selamat datang, {{ Auth::user()->name }} 👋</p>
                <p>Sistem Informasi Pajak Kendaraan Bermotor</p>
            </div>
        </div>
    </div>
</x-app-layout>