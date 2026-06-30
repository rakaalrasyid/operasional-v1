<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white p-8 shadow-xl dark:border-slate-700 dark:bg-slate-900">
                <div class="grid gap-8 lg:grid-cols-[1.1fr_0.9fr]">
                    <div class="space-y-6">
                        <div>
                            <p class="text-sm uppercase tracking-[0.4em] text-indigo-600 dark:text-indigo-300">Ringkasan</p>
                            <h1 class="mt-4 text-3xl font-extrabold text-slate-900 dark:text-white">Selamat datang kembali</h1>
                            <p class="mt-3 text-base leading-7 text-slate-600 dark:text-slate-300">Mulai pantau operasional Anda dengan antarmuka yang lebih bersih dan lebih mudah digunakan.</p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 shadow-sm dark:border-slate-700 dark:bg-slate-950">
                                <p class="text-sm font-semibold text-slate-500 dark:text-slate-400">Status Akses</p>
                                <p class="mt-4 text-2xl font-bold text-slate-900 dark:text-white">Aktif</p>
                            </div>
                            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 shadow-sm dark:border-slate-700 dark:bg-slate-950">
                                <p class="text-sm font-semibold text-slate-500 dark:text-slate-400">Profil</p>
                                <p class="mt-4 text-2xl font-bold text-slate-900 dark:text-white">{{ Auth::user()->name }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-[1.5rem] bg-gradient-to-br from-indigo-600 to-slate-900 p-8 text-slate-100 shadow-2xl">
                        <p class="text-sm uppercase tracking-[0.32em] text-indigo-200/90">Tindakan cepat</p>
                        <h2 class="mt-4 text-3xl font-extrabold">Lihat data terbaru</h2>
                        <p class="mt-4 text-slate-200/90">Akses ke ringkasan karyawan, tugas, laporan, dan absensi langsung dari dashboard.</p>
                        <div class="mt-8 grid gap-4 sm:grid-cols-2">
                            <a href="{{ route('profile.edit') }}" class="inline-flex items-center justify-center rounded-full bg-white px-5 py-3 text-sm font-semibold text-slate-900 shadow-sm transition duration-200 hover:bg-slate-100">Edit Profil</a>
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-full border border-white/30 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition duration-200 hover:bg-white/20">Lihat Statistik</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
