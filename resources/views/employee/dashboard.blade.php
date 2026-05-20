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

        @keyframes glowPulse {
            0%, 100% {
                box-shadow: 0 0 0 rgba(37, 99, 235, 0);
            }
            50% {
                box-shadow: 0 0 30px rgba(37, 99, 235, 0.28);
            }
        }

        .animate-fade-up {
            animation: fadeUp 0.7s ease-out both;
        }

        .animate-float-soft {
            animation: floatSoft 5s ease-in-out infinite;
        }

        .animate-glow-pulse {
            animation: glowPulse 2.8s ease-in-out infinite;
        }
    </style>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
                    Dashboard Karyawan
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Selamat datang, {{ Auth::user()->name }}. Kelola tugas, absensi, dan report kerja kamu di sini.
                </p>
            </div>

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold">
                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                Karyawan Aktif
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 px-4">

            {{-- HERO SECTION --}}
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-600 via-indigo-700 to-slate-950 p-8 sm:p-10 text-white shadow-2xl animate-fade-up">
                <div class="absolute -top-24 -right-24 w-72 h-72 bg-cyan-400 rounded-full blur-3xl opacity-30 animate-float-soft"></div>
                <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-indigo-400 rounded-full blur-3xl opacity-30 animate-float-soft" style="animation-delay: 1.2s;"></div>

                <div class="relative grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                    <div>
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/10 text-sm text-blue-100">
                            <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                            OPERASIONAL V1
                        </div>

                        <h1 class="mt-6 text-3xl sm:text-4xl font-extrabold leading-tight">
                            Pantau pekerjaan harian kamu dengan lebih mudah.
                        </h1>

                        <p class="mt-4 text-blue-100 leading-relaxed">
                            Lihat tugas hari ini, lakukan absensi GPS, dan kirim report kerja langsung dari dashboard karyawan.
                        </p>

                        <div class="mt-6 flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('employee.attendances.index') }}"
                               class="inline-flex justify-center items-center px-5 py-3 rounded-xl bg-white text-blue-700 font-bold hover:bg-blue-50 transition duration-200 hover:-translate-y-1">
                                Buka Absensi
                            </a>

                            <a href="{{ route('employee.reports.index') }}"
                               class="inline-flex justify-center items-center px-5 py-3 rounded-xl bg-white/10 border border-white/20 text-white font-bold hover:bg-white/20 transition duration-200 hover:-translate-y-1">
                                Kirim Report
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="rounded-2xl bg-white/10 border border-white/10 p-5 hover:bg-white/20 transition duration-300 hover:-translate-y-1">
                            <p class="text-sm text-blue-100">
                                Tugas Hari Ini
                            </p>
                            <h3 class="mt-2 text-3xl font-extrabold">
                                {{ $todayTasks->count() }}
                            </h3>
                        </div>

                        <div class="rounded-2xl bg-white/10 border border-white/10 p-5 hover:bg-white/20 transition duration-300 hover:-translate-y-1">
                            <p class="text-sm text-blue-100">
                                Status Absensi
                            </p>
                            <h3 class="mt-2 text-xl font-extrabold capitalize">
                                {{ $attendanceToday ? $attendanceToday->status : 'belum_absen' }}
                            </h3>
                        </div>

                        <div class="rounded-2xl bg-white/10 border border-white/10 p-5 hover:bg-white/20 transition duration-300 hover:-translate-y-1">
                            <p class="text-sm text-blue-100">
                                Total Report
                            </p>
                            <h3 class="mt-2 text-3xl font-extrabold">
                                {{ $totalReports }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

            {{-- QUICK STAT CARDS --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-6">
                <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:-translate-y-1 hover:shadow-xl transition duration-300 animate-fade-up" style="animation-delay: .1s;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Tugas Hari Ini
                            </p>
                            <h3 class="mt-2 text-4xl font-extrabold text-gray-900 dark:text-gray-100">
                                {{ $todayTasks->count() }}
                            </h3>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center animate-glow-pulse">
                            <svg class="w-7 h-7 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                    </div>

                    <a href="{{ route('employee.tasks.index') }}"
                       class="mt-5 inline-flex text-sm font-semibold text-blue-600 hover:underline">
                        Lihat tugas
                    </a>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:-translate-y-1 hover:shadow-xl transition duration-300 animate-fade-up" style="animation-delay: .2s;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Absensi Hari Ini
                            </p>
                            <h3 class="mt-2 text-2xl font-extrabold text-gray-900 dark:text-gray-100 capitalize">
                                {{ $attendanceToday ? $attendanceToday->status : 'belum_absen' }}
                            </h3>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-green-50 dark:bg-green-900/30 flex items-center justify-center">
                            <svg class="w-7 h-7 text-green-600 dark:text-green-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z" />
                            </svg>
                        </div>
                    </div>

                    <a href="{{ route('employee.attendances.index') }}"
                       class="mt-5 inline-flex text-sm font-semibold text-green-600 hover:underline">
                        Buka absensi
                    </a>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:-translate-y-1 hover:shadow-xl transition duration-300 animate-fade-up" style="animation-delay: .3s;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Total Report
                            </p>
                            <h3 class="mt-2 text-4xl font-extrabold text-gray-900 dark:text-gray-100">
                                {{ $totalReports }}
                            </h3>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center">
                            <svg class="w-7 h-7 text-indigo-600 dark:text-indigo-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5V6.75A2.25 2.25 0 0 1 5.25 4.5h13.5A2.25 2.25 0 0 1 21 6.75v10.5A2.25 2.25 0 0 1 18.75 19.5H5.25A2.25 2.25 0 0 1 3 17.25v-.75Zm3.75-6 2.25 2.25 3.75-4.5 4.5 6H6.75Z" />
                            </svg>
                        </div>
                    </div>

                    <a href="{{ route('employee.reports.index') }}"
                       class="mt-5 inline-flex text-sm font-semibold text-indigo-600 hover:underline">
                        Kirim report
                    </a>
                </div>
            </div>

            {{-- MAIN CONTENT --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">

                {{-- TUGAS HARI INI --}}
                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 animate-fade-up" style="animation-delay: .4s;">
                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <h3 class="text-lg font-extrabold text-gray-900 dark:text-gray-100">
                                Tugas Hari Ini
                            </h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Daftar tugas yang diberikan manager hari ini.
                            </p>
                        </div>

                        <a href="{{ route('employee.tasks.index') }}"
                           class="text-sm text-blue-600 font-semibold hover:underline">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="space-y-4">
                        @forelse ($todayTasks as $task)
                            <div class="rounded-2xl border border-gray-100 dark:border-gray-700 p-5 hover:bg-gray-50 dark:hover:bg-gray-900 transition duration-300">
                                <div class="flex justify-between items-start gap-4">
                                    <div>
                                        <p class="font-bold text-gray-900 dark:text-gray-100">
                                            {{ $task->title }}
                                        </p>

                                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                                            {{ \Illuminate\Support\Str::limit($task->description, 100) }}
                                        </p>

                                        <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                                            Tanggal:
                                            {{ \Carbon\Carbon::parse($task->task_date)->format('d-m-Y') }}
                                        </p>
                                    </div>

                                    <span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700 font-semibold">
                                        {{ $task->status }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-dashed border-gray-300 dark:border-gray-700 p-8 text-center">
                                <p class="text-gray-500 dark:text-gray-400">
                                    Belum ada tugas untuk hari ini.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- ABSENSI HARI INI --}}
                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 animate-fade-up" style="animation-delay: .5s;">
                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <h3 class="text-lg font-extrabold text-gray-900 dark:text-gray-100">
                                Absensi Hari Ini
                            </h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Informasi absen masuk dan pulang.
                            </p>
                        </div>

                        <a href="{{ route('employee.attendances.index') }}"
                           class="text-sm text-green-600 font-semibold hover:underline">
                            Buka Absensi
                        </a>
                    </div>

                    <div class="rounded-2xl bg-gradient-to-br from-gray-50 to-blue-50 dark:from-gray-900 dark:to-gray-900 border border-gray-100 dark:border-gray-700 p-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="rounded-2xl bg-white dark:bg-gray-800 p-5 border border-gray-100 dark:border-gray-700">
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Jam Masuk
                                </p>
                                <h4 class="mt-2 text-2xl font-extrabold text-gray-900 dark:text-gray-100">
                                    {{ $attendanceToday && $attendanceToday->check_in_time ? $attendanceToday->check_in_time : '-' }}
                                </h4>
                            </div>

                            <div class="rounded-2xl bg-white dark:bg-gray-800 p-5 border border-gray-100 dark:border-gray-700">
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Jam Pulang
                                </p>
                                <h4 class="mt-2 text-2xl font-extrabold text-gray-900 dark:text-gray-100">
                                    {{ $attendanceToday && $attendanceToday->check_out_time ? $attendanceToday->check_out_time : '-' }}
                                </h4>
                            </div>
                        </div>

                        <div class="mt-4 rounded-2xl bg-white dark:bg-gray-800 p-5 border border-gray-100 dark:border-gray-700 flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Status
                                </p>

                                <h4 class="mt-1 text-xl font-extrabold text-gray-900 dark:text-gray-100 capitalize">
                                    {{ $attendanceToday ? $attendanceToday->status : 'belum_absen' }}
                                </h4>
                            </div>

                            @if ($attendanceToday && $attendanceToday->status === 'pulang')
                                <span class="px-4 py-2 rounded-full bg-green-100 text-green-700 text-sm font-bold">
                                    Selesai
                                </span>
                            @elseif ($attendanceToday && $attendanceToday->status === 'masuk')
                                <span class="px-4 py-2 rounded-full bg-yellow-100 text-yellow-700 text-sm font-bold">
                                    Sudah Masuk
                                </span>
                            @else
                                <span class="px-4 py-2 rounded-full bg-gray-100 text-gray-700 text-sm font-bold">
                                    Belum Absen
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- REPORT TERBARU --}}
            <div class="mt-6 bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 animate-fade-up" style="animation-delay: .6s;">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="text-lg font-extrabold text-gray-900 dark:text-gray-100">
                            Report Terbaru Saya
                        </h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Report kerja terakhir yang kamu kirim.
                        </p>
                    </div>

                    <a href="{{ route('employee.reports.index') }}"
                       class="text-sm text-indigo-600 font-semibold hover:underline">
                        Kirim Report
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse ($latestReports as $report)
                        <div class="rounded-2xl border border-gray-100 dark:border-gray-700 p-5 hover:bg-gray-50 dark:hover:bg-gray-900 transition duration-300">
                            <p class="text-gray-700 dark:text-gray-300">
                                {{ \Illuminate\Support\Str::limit($report->description, 130) }}
                            </p>

                            <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                                Dikirim:
                                {{ $report->created_at->format('d-m-Y H:i') }}
                            </p>
                        </div>
                    @empty
                        <div class="md:col-span-2 rounded-2xl border border-dashed border-gray-300 dark:border-gray-700 p-8 text-center">
                            <p class="text-gray-500 dark:text-gray-400">
                                Belum ada report yang dikirim.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>