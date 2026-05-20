<x-app-layout>
    <style>
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes floatSoft {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        .animate-fade-up {
            animation: fadeUp 0.7s ease-out both;
        }

        .animate-float-soft {
            animation: floatSoft 5s ease-in-out infinite;
        }
    </style>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
                    Tugas Hari Ini
                </h2>

                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Lihat daftar tugas yang diberikan manager untuk hari ini.
                </p>
            </div>

            <a href="{{ route('employee.dashboard') }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-bold hover:bg-blue-700 transition duration-200 hover:-translate-y-1">
                Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 px-4">

            {{-- HERO --}}
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-600 via-indigo-700 to-slate-950 p-8 sm:p-10 text-white shadow-2xl animate-fade-up">
                <div class="absolute -top-24 -right-24 w-72 h-72 bg-cyan-400 rounded-full blur-3xl opacity-30 animate-float-soft"></div>
                <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-indigo-400 rounded-full blur-3xl opacity-30 animate-float-soft" style="animation-delay: 1.2s;"></div>

                <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <div>
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/10 text-sm text-blue-100">
                            <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                            OPERASIONAL V1
                        </div>

                        <h1 class="mt-6 text-3xl sm:text-4xl font-extrabold leading-tight">
                            Fokus pada tugas kerja hari ini.
                        </h1>

                        <p class="mt-4 text-blue-100 leading-relaxed max-w-2xl">
                            Semua tugas yang diberikan manager untuk hari ini akan tampil di halaman ini.
                            Kerjakan sesuai instruksi, lalu kirim report kerja setelah selesai.
                        </p>
                    </div>

                    <div class="rounded-3xl bg-white/10 border border-white/10 p-6 min-w-[220px] hover:bg-white/20 transition duration-300">
                        <p class="text-sm text-blue-100">
                            Total Tugas Hari Ini
                        </p>

                        <h3 class="mt-2 text-5xl font-extrabold">
                            {{ $tasks->count() }}
                        </h3>
                    </div>
                </div>
            </div>

            {{-- CONTENT --}}
            <div class="mt-6 bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 animate-fade-up" style="animation-delay: .15s;">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-lg font-extrabold text-gray-900 dark:text-gray-100">
                            Daftar Tugas
                        </h3>

                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Tugas yang tampil hanya tugas dengan tanggal hari ini.
                        </p>
                    </div>
                </div>

                <div class="space-y-4">
                    @forelse ($tasks as $task)
                        <div class="group rounded-3xl border border-gray-100 dark:border-gray-700 p-6 hover:bg-gray-50 dark:hover:bg-gray-900 hover:-translate-y-1 hover:shadow-xl transition duration-300">
                            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-5">
                                <div class="flex gap-4">
                                    <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center shrink-0 group-hover:scale-110 transition duration-300">
                                        <svg class="w-7 h-7 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <h4 class="text-lg font-extrabold text-gray-900 dark:text-gray-100">
                                            {{ $task->title }}
                                        </h4>

                                        <p class="mt-2 text-gray-600 dark:text-gray-300 leading-relaxed">
                                            {{ $task->description }}
                                        </p>

                                        <div class="mt-4 flex flex-wrap items-center gap-3">
                                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3.75 8.25h16.5M4.5 6.75h15A1.5 1.5 0 0 1 21 8.25v10.5A1.5 1.5 0 0 1 19.5 20.25h-15A1.5 1.5 0 0 1 3 18.75V8.25A1.5 1.5 0 0 1 4.5 6.75Z" />
                                                </svg>

                                                {{ \Carbon\Carbon::parse($task->task_date)->format('d-m-Y') }}
                                            </div>

                                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-sm font-semibold">
                                                {{ $task->status }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <a href="{{ route('employee.reports.index') }}"
                                   class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-bold hover:bg-indigo-700 transition duration-200 hover:-translate-y-1">
                                    Kirim Report
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-3xl border border-dashed border-gray-300 dark:border-gray-700 p-10 text-center">
                            <div class="mx-auto w-16 h-16 rounded-3xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center">
                                <svg class="w-8 h-8 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            </div>

                            <h3 class="mt-5 text-lg font-extrabold text-gray-900 dark:text-gray-100">
                                Belum ada tugas hari ini
                            </h3>

                            <p class="mt-2 text-gray-500 dark:text-gray-400">
                                Jika manager memberikan tugas untuk hari ini, tugas akan muncul di sini.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>