<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center
                bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800
                relative overflow-hidden px-4">

        {{-- Decorative background circles --}}
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 -right-32 w-96 h-96 bg-indigo-400/20 rounded-full blur-3xl"></div>

        {{-- Card --}}
        <div class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl p-8">

            {{-- Logo / Icon --}}
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 rounded-full bg-blue-600 flex items-center justify-center text-white text-3xl shadow-lg">
                    🚗
                </div>
            </div>

            {{-- Title --}}
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-blue-700">
                    SI-PKB
                </h1>
                <p class="text-sm text-gray-500">
                    Sistem Informasi Pajak Kendaraan Bermotor
                </p>
            </div>

            {{-- Session Status --}}
            <x-auth-session-status class="mb-4" :status="session('status')" />

            {{-- Form --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                {{-- Email --}}
                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input
                        id="email"
                        class="block mt-1 w-full rounded-lg"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autofocus />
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
                        required />
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                {{-- Remember & Forgot --}}
                <div class="flex items-center justify-between">
                    <label class="flex items-center text-sm text-gray-600">
                        <input type="checkbox"
                            name="remember"
                            class="rounded text-blue-600 focus:ring-blue-500">
                        <span class="ml-2">Ingat saya</span>
                    </label>

                    @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                        class="text-sm text-blue-600 hover:underline">
                        Lupa password?
                    </a>
                    @endif
                </div>

                {{-- Button --}}
                <button
                    type="submit"
                    class="w-full bg-blue-600 text-white py-3 rounded-xl
                           font-semibold hover:bg-blue-700 transition
                           shadow-md hover:shadow-lg">
                    Login
                </button>
            </form>

            {{-- Register --}}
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