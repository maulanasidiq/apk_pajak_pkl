<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center
                bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800
                relative overflow-hidden px-4">

        {{-- Decorative background --}}
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 -right-32 w-96 h-96 bg-indigo-400/20 rounded-full blur-3xl"></div>

        {{-- Card --}}
        <div class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl p-8">

            {{-- Logo / Icon --}}
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 rounded-full bg-blue-600 flex items-center justify-center
                            text-white text-3xl shadow-lg">
                    🚗
                </div>
            </div>

            {{-- Title --}}
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-blue-700">
                    Daftar Akun SI-PKB
                </h1>
                <p class="text-sm text-gray-500">
                    Sistem Informasi Pajak Kendaraan Bermotor
                </p>
            </div>

            {{-- Form --}}
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                {{-- Name --}}
                <div>
                    <x-input-label for="name" value="Nama Lengkap" />
                    <x-text-input
                        id="name"
                        class="block mt-1 w-full rounded-lg"
                        type="text"
                        name="name"
                        :value="old('name')"
                        required
                        autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>

                {{-- Email --}}
                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input
                        id="email"
                        class="block mt-1 w-full rounded-lg"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required />
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                {{-- Password --}}
                <div>
                    <x-input-label for="password" value="Password" />
                    <x-text-input
                        id="password"
                        class="block mt-1 w-full rounded-lg"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                {{-- Confirm Password --}}
                <div>
                    <x-input-label for="password_confirmation" value="Konfirmasi Password" />
                    <x-text-input
                        id="password_confirmation"
                        class="block mt-1 w-full rounded-lg"
                        type="password"
                        name="password_confirmation"
                        required />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                </div>

                {{-- Button --}}
                <button
                    type="submit"
                    class="w-full bg-blue-600 text-white py-3 rounded-xl
                           font-semibold hover:bg-blue-700 transition
                           shadow-md hover:shadow-lg">
                    Daftar
                </button>
            </form>

            {{-- Login link --}}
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