<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-700 to-blue-900 px-4">

        <div class="w-full max-w-md bg-white rounded-xl shadow-xl p-8">

            {{-- Header --}}
            <div class="text-center mb-6">
                <div class="mx-auto mb-3 w-14 h-14 rounded-full bg-blue-700
                            flex items-center justify-center text-white text-2xl">
                    🚗
                </div>

                <h1 class="text-xl font-bold text-blue-800">
                    Pendaftaran Akun
                </h1>
                <p class="text-sm text-gray-500">
                    Sistem Informasi Pajak Kendaraan Bermotor
                </p>
            </div>

            {{-- Form --}}
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <x-input-label for="name" value="Nama Lengkap" />
                    <x-text-input
                        id="name"
                        class="block mt-1 w-full rounded-md"
                        type="text"
                        name="name"
                        :value="old('name')"
                        required
                        autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input
                        id="email"
                        class="block mt-1 w-full rounded-md"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required />
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="password" value="Password" />
                    <x-text-input
                        id="password"
                        class="block mt-1 w-full rounded-md"
                        type="password"
                        name="password"
                        required />
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="password_confirmation" value="Konfirmasi Password" />
                    <x-text-input
                        id="password_confirmation"
                        class="block mt-1 w-full rounded-md"
                        type="password"
                        name="password_confirmation"
                        required />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                </div>

                <button
                    type="submit"
                    class="w-full bg-blue-700 text-white py-2.5 rounded-md
                           font-semibold hover:bg-blue-800 transition">
                    Daftar
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-6">
                Sudah punya akun?
                <a href="{{ route('login') }}"
                    class="text-blue-600 font-semibold hover:underline">
                    Login
                </a>
            </p>
        </div>
    </div>
</x-guest-layout>