<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-slate-50 relative overflow-hidden px-4 py-12 font-['Plus_Jakarta_Sans',_sans-serif]">

        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full -z-10 pointer-events-none">
            <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-blue-100 rounded-full blur-[120px] opacity-60"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[400px] h-[400px] bg-indigo-100 rounded-full blur-[100px] opacity-50"></div>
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

            {{-- Card Register --}}
            <div class="bg-white/80 backdrop-blur-xl rounded-[2.5rem] shadow-2xl shadow-blue-900/10 border border-white p-8 md:p-10">

                {{-- Header --}}
                <div class="text-center mb-8">
                    <div class="mx-auto mb-4 w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-600 to-blue-700 
                                flex items-center justify-center text-white shadow-lg shadow-indigo-200 -rotate-3">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                        </svg>
                    </div>

                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                        Buat Akun Baru
                    </h1>
                    <p class="text-sm text-slate-500 mt-2 font-medium">
                        Daftar untuk mulai mengelola pajak kendaraan
                    </p>
                </div>

                {{-- Form --}}
                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <div class="space-y-1.5">
                        <x-input-label for="name" value="Nama Lengkap" class="text-slate-700 font-bold ml-1" />
                        <x-text-input
                            id="name"
                            class="block w-full px-4 py-3.5 bg-slate-50 border-slate-200 rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                            type="text"
                            name="name"
                            :value="old('name')"
                            placeholder="Masukkan nama lengkap"
                            required
                            autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-1 ml-1" />
                    </div>

                    <div class="space-y-1.5">
                        <x-input-label for="email" value="Alamat Email" class="text-slate-700 font-bold ml-1" />
                        <x-text-input
                            id="email"
                            class="block w-full px-4 py-3.5 bg-slate-50 border-slate-200 rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                            type="email"
                            name="email"
                            :value="old('email')"
                            placeholder="nama@email.com"
                            required />
                        <x-input-error :messages="$errors->get('email')" class="mt-1 ml-1" />
                    </div>

                    <div class="space-y-1.5">
                        <x-input-label for="password" value="Kata Sandi" class="text-slate-700 font-bold ml-1" />
                        <x-text-input
                            id="password"
                            class="block w-full px-4 py-3.5 bg-slate-50 border-slate-200 rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                            type="password"
                            name="password"
                            placeholder="Min. 8 karakter"
                            required />
                        <x-input-error :messages="$errors->get('password')" class="mt-1 ml-1" />
                    </div>

                    <div class="space-y-1.5">
                        <x-input-label for="password_confirmation" value="Konfirmasi Kata Sandi" class="text-slate-700 font-bold ml-1" />
                        <x-text-input
                            id="password_confirmation"
                            class="block w-full px-4 py-3.5 bg-slate-50 border-slate-200 rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                            type="password"
                            name="password_confirmation"
                            placeholder="Ulangi kata sandi"
                            required />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 ml-1" />
                    </div>

                    {{-- Submit Button --}}
                    <button
                        type="submit"
                        class="w-full bg-slate-900 text-white py-4 rounded-2xl font-bold shadow-xl shadow-slate-200 
                               hover:bg-indigo-600 hover:shadow-indigo-200 transition-all active:scale-[0.98] mt-4">
                        Daftar Sekarang
                    </button>
                </form>

                {{-- Footer Register --}}
                <div class="mt-10 pt-6 border-t border-slate-100 text-center">
                    <p class="text-sm text-slate-500 font-medium">
                        Sudah punya akun?
                        <a href="{{ route('login') }}"
                            class="text-blue-600 font-bold hover:text-blue-700 hover:underline decoration-2 underline-offset-4 transition-all">
                            Masuk di sini
                        </a>
                    </p>
                </div>
            </div>

            {{-- Copyright --}}
            <p class="text-center text-slate-400 text-xs mt-8 font-medium">
                &copy; {{ date('Y') }} SI-PKB Digital Service
            </p>
        </div>
    </div>
</x-guest-layout>