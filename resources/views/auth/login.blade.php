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
                    SI-PKB
                </h1>
                <p class="text-sm text-gray-500">
                    Sistem Informasi Pajak Kendaraan Bermotor
                </p>
            </div>

            {{-- Status --}}
            <x-auth-session-status class="mb-4" :status="session('status')" />

            {{-- Form --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input
                        id="email"
                        class="block mt-1 w-full rounded-md"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autofocus />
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

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center text-gray-600">
                        <input type="checkbox"
                            name="remember"
                            class="rounded text-blue-600 focus:ring-blue-500">
                        <span class="ml-2">Ingat saya</span>
                    </label>

                    @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                        class="text-blue-600 hover:underline">
                        Lupa password?
                    </a>
                    @endif
                </div>

                <button
                    type="submit"
                    class="w-full bg-blue-700 text-white py-2.5 rounded-md
                           font-semibold hover:bg-blue-800 transition">
                    Login
                </button>
            </form>

            @if (Route::has('register'))
            <p class="text-center text-sm text-gray-500 mt-6">
                Belum punya akun?
                <a href="{{ route('register') }}"
                    class="text-blue-600 font-semibold hover:underline">
                    Daftar
                </a>
            </p>
            @endif
        </div>
    </div>
</x-guest-layout>