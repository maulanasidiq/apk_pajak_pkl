<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-slate-50 relative overflow-hidden px-4 font-['Plus_Jakarta_Sans',_sans-serif]">

        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full -z-10 pointer-events-none">
            <div class="absolute top-[-10%] right-[-10%] w-[500px] h-[500px] bg-blue-100 rounded-full blur-[120px] opacity-60"></div>
            <div class="absolute bottom-[-10%] left-[-10%] w-[400px] h-[400px] bg-indigo-100 rounded-full blur-[100px] opacity-50"></div>
        </div>

        <div class="w-full max-w-md">
            {{-- Tombol Kembali --}}
            <div class="mb-6">
                <a href="/" class="inline-flex items-center text-sm font-semibold text-slate-500 hover:text-blue-700 transition-colors group">
                    <svg class="w-4 h-4 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Beranda
                </a>
            </div>

            {{-- Card Login --}}
            <div class="bg-white/80 backdrop-blur-xl rounded-[2.5rem] shadow-2xl shadow-blue-900/10 border border-white p-8 md:p-10">

                {{-- Header --}}
                <div class="text-center mb-10">
                    <div class="mx-auto mb-4 w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-600 to-blue-800 
                                flex items-center justify-center text-white shadow-lg shadow-blue-200 rotate-3">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>

                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                        Selamat Datang
                    </h1>
                    <p class="text-sm text-slate-500 mt-2 font-medium">
                        Silakan masuk ke akun <span class="text-blue-600 font-bold">SI-PKB</span> Anda
                    </p>
                </div>

                {{-- Status Sesi --}}
                <x-auth-session-status class="mb-6 p-4 bg-green-50 border border-green-100 rounded-xl text-green-700 text-sm" :status="session('status')" />

                {{-- Form --}}
                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div class="space-y-1.5">
                        <x-input-label for="email" value="Alamat Email" class="text-slate-700 font-bold ml-1" />
                        <x-text-input
                            id="email"
                            class="block w-full px-4 py-3.5 bg-slate-50 border-slate-200 rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-100 transition-all"
                            type="email"
                            name="email"
                            :value="old('email')"
                            placeholder="nama@email.com"
                            required
                            autofocus />
                        <x-input-error :messages="$errors->get('email')" class="mt-1 ml-1" />
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex justify-between items-center ml-1">
                            <x-input-label for="password" value="Kata Sandi" class="text-slate-700 font-bold" />
                        </div>
                        <x-text-input
                            id="password"
                            class="block w-full px-4 py-3.5 bg-slate-50 border-slate-200 rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-100 transition-all"
                            type="password"
                            name="password"
                            placeholder="••••••••"
                            required />
                        <x-input-error :messages="$errors->get('password')" class="mt-1 ml-1" />
                    </div>

                    {{-- Remember & Forgot --}}
                    <div class="flex items-center justify-between text-sm px-1">
                        <label class="flex items-center cursor-pointer group">
                            <input type="checkbox"
                                name="remember"
                                class="w-4 h-4 rounded-md border-slate-300 text-blue-600 focus:ring-blue-500/20 transition-all">
                            <span class="ml-2 text-slate-600 font-medium group-hover:text-slate-800 transition-colors">Ingat saya</span>
                        </label>

                        @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            class="text-blue-600 font-bold hover:text-blue-700 transition-colors">
                            Lupa sandi?
                        </a>
                        @endif
                    </div>

                    {{-- Submit Button --}}
                    <button
                        type="submit"
                        class="w-full bg-slate-900 text-white py-4 rounded-2xl font-bold shadow-xl shadow-slate-200 
                               hover:bg-blue-700 hover:shadow-blue-200 transition-all active:scale-[0.98] mt-4">
                        Masuk ke Aplikasi
                    </button>
                </form>

                {{-- Footer Login --}}
                @if (Route::has('register'))
                <div class="mt-10 pt-6 border-t border-slate-100 text-center">
                    <p class="text-sm text-slate-500 font-medium">
                        Belum memiliki akun?
                        <a href="{{ route('register') }}"
                            class="text-blue-600 font-bold hover:text-blue-700 hover:underline decoration-2 underline-offset-4 transition-all">
                            Buat Akun Baru
                        </a>
                    </p>
                </div>
                @endif
            </div>

            {{-- Copyright Singkat --}}
            <p class="text-center text-slate-400 text-xs mt-8 font-medium">
                &copy; {{ date('Y') }} Pemerintah Kota • Versi Digital 2.0
            </p>
        </div>
    </div>
</x-guest-layout>