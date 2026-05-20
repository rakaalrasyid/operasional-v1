<x-guest-layout>
    <div class="w-full max-w-6xl grid grid-cols-1 lg:grid-cols-2 bg-white/10 backdrop-blur-xl border border-white/20 rounded-3xl shadow-2xl overflow-hidden animate-fade-up">

        <div class="hidden lg:flex flex-col justify-between p-10 bg-gradient-to-br from-blue-600 via-indigo-700 to-slate-950 text-white relative overflow-hidden">
            <div class="absolute -top-24 -right-24 w-72 h-72 bg-cyan-400 rounded-full blur-3xl opacity-30 animate-float-soft"></div>
            <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-indigo-400 rounded-full blur-3xl opacity-30 animate-float-soft"></div>

            <div class="relative">
                <div class="inline-flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center shadow-lg animate-glow-pulse">
                        <span class="text-2xl font-extrabold">O</span>
                    </div>

                    <div>
                        <h1 class="text-2xl font-extrabold tracking-wide">
                            OPERASIONAL V1
                        </h1>
                        <p class="text-sm text-blue-100">
                            Sistem Operasional Kerja
                        </p>
                    </div>
                </div>

                <div class="mt-16">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/10 text-sm text-blue-100">
                        <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                        Pendaftaran Akun Baru
                    </div>

                    <h2 class="mt-6 text-4xl font-extrabold leading-tight">
                        Buat akun untuk mulai menggunakan sistem.
                    </h2>

                    <p class="mt-5 text-blue-100 text-base leading-relaxed">
                        Akun akan digunakan untuk login dan mengakses fitur operasional kerja.
                    </p>
                </div>
            </div>

            <div class="relative rounded-2xl bg-slate-950/40 border border-white/10 p-5">
                <p class="text-sm text-blue-100">
                    Fitur Utama
                </p>

                <div class="mt-4 grid grid-cols-3 gap-3 text-center">
                    <div class="rounded-xl bg-white/10 p-3">
                        <p class="font-bold">Tugas</p>
                    </div>

                    <div class="rounded-xl bg-white/10 p-3">
                        <p class="font-bold">Absensi</p>
                    </div>

                    <div class="rounded-xl bg-white/10 p-3">
                        <p class="font-bold">Report</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white p-8 sm:p-10 lg:p-12" x-data="{ showPassword: false, showConfirmPassword: false, loading: false }">
            <div class="mb-8">
                <div class="lg:hidden mb-6">
                    <div class="inline-flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-blue-600 flex items-center justify-center shadow-lg">
                            <span class="text-2xl font-extrabold text-white">O</span>
                        </div>

                        <div>
                            <h1 class="text-2xl font-extrabold text-gray-900">
                                OPERASIONAL V1
                            </h1>
                            <p class="text-sm text-gray-500">
                                Sistem Operasional Kerja
                            </p>
                        </div>
                    </div>
                </div>

                <h2 class="text-3xl font-extrabold text-gray-900">
                    Buat Akun
                </h2>

                <p class="mt-2 text-gray-500">
                    Isi data berikut untuk membuat akun baru.
                </p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5" x-on:submit="loading = true">
                @csrf

                <div>
                    <x-input-label for="name" value="Nama Lengkap" class="text-gray-700 font-semibold" />

                    <x-text-input
                        id="name"
                        class="block mt-2 w-full px-4 py-3 rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                        type="text"
                        name="name"
                        :value="old('name')"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="Masukkan nama lengkap"
                    />

                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="email" value="Email" class="text-gray-700 font-semibold" />

                    <x-text-input
                        id="email"
                        class="block mt-2 w-full px-4 py-3 rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autocomplete="username"
                        placeholder="Masukkan email"
                    />

                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password" value="Password" class="text-gray-700 font-semibold" />

                    <div class="mt-2 relative">
                        <x-text-input
                            id="password"
                            class="block w-full px-4 pr-16 py-3 rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            x-bind:type="showPassword ? 'text' : 'password'"
                            name="password"
                            required
                            autocomplete="new-password"
                            placeholder="Minimal 8 karakter"
                        />

                        <button type="button"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-sm text-blue-600 font-semibold"
                                x-on:click="showPassword = ! showPassword">
                            <span x-show="!showPassword">Lihat</span>
                            <span x-show="showPassword">Tutup</span>
                        </button>
                    </div>

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password_confirmation" value="Konfirmasi Password" class="text-gray-700 font-semibold" />

                    <div class="mt-2 relative">
                        <x-text-input
                            id="password_confirmation"
                            class="block w-full px-4 pr-16 py-3 rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            x-bind:type="showConfirmPassword ? 'text' : 'password'"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="Ulangi password"
                        />

                        <button type="button"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-sm text-blue-600 font-semibold"
                                x-on:click="showConfirmPassword = ! showConfirmPassword">
                            <span x-show="!showConfirmPassword">Lihat</span>
                            <span x-show="showConfirmPassword">Tutup</span>
                        </button>
                    </div>

                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <button
                    type="submit"
                    class="relative overflow-hidden login-button-shine w-full py-3 px-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold rounded-xl shadow-lg shadow-blue-500/30 hover:from-blue-700 hover:to-indigo-700 transition hover:-translate-y-1"
                    x-bind:disabled="loading">
                    <span x-show="!loading">
                        Daftar Sekarang
                    </span>

                    <span x-show="loading">
                        Memproses...
                    </span>
                </button>
            </form>

            <div class="mt-8">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-200"></div>
                    </div>

                    <div class="relative flex justify-center text-sm">
                        <span class="px-4 bg-white text-gray-500">
                            Sudah punya akun?
                        </span>
                    </div>
                </div>

                <a href="{{ route('login') }}"
                   class="mt-5 block w-full text-center py-3 px-4 bg-gray-900 hover:bg-gray-800 text-white font-bold rounded-xl transition hover:-translate-y-1">
                    Login Sekarang
                </a>
            </div>

            <p class="mt-8 text-center text-xs text-gray-400">
                © {{ date('Y') }} OPERASIONAL V1 By Raka Alrasyid
            </p>
        </div>
    </div>
</x-guest-layout>