<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
                    Dashboard Manager
                </h2>

                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Pantau tugas, report, absensi, dan data karyawan dari satu dashboard.
                </p>
            </div>

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold">
                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                Manager Aktif
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 px-4">

            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-600 via-indigo-700 to-slate-950 p-8 sm:p-10 text-white shadow-2xl animate-fade-up">
                <div class="absolute -top-24 -right-24 w-72 h-72 bg-cyan-400 rounded-full blur-3xl opacity-30 animate-float-soft"></div>
                <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-indigo-400 rounded-full blur-3xl opacity-30 animate-float-soft"></div>

                <div class="relative grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                    <div>
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/10 text-sm text-blue-100">
                            <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                            OPERASIONAL V1
                        </div>

                        <h1 class="mt-6 text-3xl sm:text-4xl font-extrabold leading-tight">
                            Kelola operasional kerja dengan lebih cepat.
                        </h1>

                        <p class="mt-4 text-blue-100 leading-relaxed">
                            Buat tugas, pantau report kerja, cek absensi GPS, lihat data karyawan, dan atur lokasi kantor dari dashboard manager.
                        </p>

                        <div class="mt-6 flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('manager.tasks.create') }}"
                               class="inline-flex justify-center items-center px-5 py-3 rounded-xl bg-white text-blue-700 font-bold hover:bg-blue-50 transition duration-200 hover:-translate-y-1">
                                Buat Tugas
                            </a>

                            <a href="{{ route('manager.attendances.index') }}"
                               class="inline-flex justify-center items-center px-5 py-3 rounded-xl bg-white/10 border border-white/20 text-white font-bold hover:bg-white/20 transition duration-200 hover:-translate-y-1">
                                Lihat Absensi
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="rounded-2xl bg-white/10 border border-white/10 p-5 hover:bg-white/20 transition duration-300 hover:-translate-y-1">
                            <p class="text-sm text-blue-100">
                                Karyawan
                            </p>
                            <h3 class="mt-2 text-4xl font-extrabold">
                                {{ $totalEmployees }}
                            </h3>
                        </div>

                        <div class="rounded-2xl bg-white/10 border border-white/10 p-5 hover:bg-white/20 transition duration-300 hover:-translate-y-1">
                            <p class="text-sm text-blue-100">
                                Tugas
                            </p>
                            <h3 class="mt-2 text-4xl font-extrabold">
                                {{ $totalTasks }}
                            </h3>
                        </div>

                        <div class="rounded-2xl bg-white/10 border border-white/10 p-5 hover:bg-white/20 transition duration-300 hover:-translate-y-1">
                            <p class="text-sm text-blue-100">
                                Report
                            </p>
                            <h3 class="mt-2 text-4xl font-extrabold">
                                {{ $totalReports }}
                            </h3>
                        </div>

                        <div class="rounded-2xl bg-white/10 border border-white/10 p-5 hover:bg-white/20 transition duration-300 hover:-translate-y-1">
                            <p class="text-sm text-blue-100">
                                Absensi Hari Ini
                            </p>
                            <h3 class="mt-2 text-4xl font-extrabold">
                                {{ $totalAttendancesToday }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mt-6">
                <a href="{{ route('manager.employees.index') }}"
                   class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:-translate-y-1 hover:shadow-xl transition duration-300 animate-fade-up">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Total Karyawan
                            </p>

                            <h3 class="mt-2 text-4xl font-extrabold text-gray-900 dark:text-gray-100">
                                {{ $totalEmployees }}
                            </h3>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center animate-glow-pulse">
                            <svg class="w-7 h-7 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Zm7.5 0a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                        </div>
                    </div>
                </a>

                <a href="{{ route('manager.tasks.index') }}"
                   class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:-translate-y-1 hover:shadow-xl transition duration-300 animate-fade-up">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Total Tugas
                            </p>

                            <h3 class="mt-2 text-4xl font-extrabold text-gray-900 dark:text-gray-100">
                                {{ $totalTasks }}
                            </h3>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center">
                            <svg class="w-7 h-7 text-indigo-600 dark:text-indigo-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                    </div>
                </a>

                <a href="{{ route('manager.reports.index') }}"
                   class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:-translate-y-1 hover:shadow-xl transition duration-300 animate-fade-up">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Total Report
                            </p>

                            <h3 class="mt-2 text-4xl font-extrabold text-gray-900 dark:text-gray-100">
                                {{ $totalReports }}
                            </h3>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-green-50 dark:bg-green-900/30 flex items-center justify-center">
                            <svg class="w-7 h-7 text-green-600 dark:text-green-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5V6.75A2.25 2.25 0 0 1 5.25 4.5h13.5A2.25 2.25 0 0 1 21 6.75v10.5A2.25 2.25 0 0 1 18.75 19.5H5.25A2.25 2.25 0 0 1 3 17.25v-.75Zm3.75-6 2.25 2.25 3.75-4.5 4.5 6H6.75Z" />
                            </svg>
                        </div>
                    </div>
                </a>

                <a href="{{ route('manager.attendances.index') }}"
                   class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:-translate-y-1 hover:shadow-xl transition duration-300 animate-fade-up">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Absensi Hari Ini
                            </p>

                            <h3 class="mt-2 text-4xl font-extrabold text-gray-900 dark:text-gray-100">
                                {{ $totalAttendancesToday }}
                            </h3>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-yellow-50 dark:bg-yellow-900/30 flex items-center justify-center">
                            <svg class="w-7 h-7 text-yellow-600 dark:text-yellow-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z" />
                            </svg>
                        </div>
                    </div>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">

                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 animate-fade-up">
                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <h3 class="text-lg font-extrabold text-gray-900 dark:text-gray-100">
                                Report Terbaru
                            </h3>

                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Report kerja terakhir yang dikirim karyawan.
                            </p>
                        </div>

                        <a href="{{ route('manager.reports.index') }}"
                           class="text-sm text-blue-600 font-semibold hover:underline">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="space-y-4">
                        @forelse ($latestReports as $report)
                            <div class="rounded-2xl border border-gray-100 dark:border-gray-700 p-5 hover:bg-gray-50 dark:hover:bg-gray-900 transition duration-300">
                                <div class="flex gap-4">
                                    <a href="{{ route('manager.reports.photo', $report->id) }}" target="_blank" class="shrink-0">
                                        <img src="{{ route('manager.reports.photo', $report->id) }}"
                                             alt="Foto Report"
                                             class="w-16 h-16 object-cover rounded-2xl border border-gray-200 dark:border-gray-700">
                                    </a>

                                    <div class="min-w-0">
                                        <p class="font-bold text-gray-900 dark:text-gray-100">
                                            {{ $report->employee ? $report->employee->name : '-' }}
                                        </p>

                                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                                            {{ \Illuminate\Support\Str::limit($report->description, 90) }}
                                        </p>

                                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                            {{ $report->created_at->format('d-m-Y H:i') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-dashed border-gray-300 dark:border-gray-700 p-8 text-center">
                                <p class="text-gray-500 dark:text-gray-400">
                                    Belum ada report karyawan.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 animate-fade-up">
                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <h3 class="text-lg font-extrabold text-gray-900 dark:text-gray-100">
                                Absensi Terbaru
                            </h3>

                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Data absensi terbaru dari karyawan.
                            </p>
                        </div>

                        <a href="{{ route('manager.attendances.index') }}"
                           class="text-sm text-blue-600 font-semibold hover:underline">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="space-y-4">
                        @forelse ($latestAttendances as $attendance)
                            <div class="rounded-2xl border border-gray-100 dark:border-gray-700 p-5 hover:bg-gray-50 dark:hover:bg-gray-900 transition duration-300">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="font-bold text-gray-900 dark:text-gray-100">
                                            {{ $attendance->employee ? $attendance->employee->name : '-' }}
                                        </p>

                                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                                            Tanggal:
                                            {{ \Carbon\Carbon::parse($attendance->attendance_date)->format('d-m-Y') }}
                                        </p>

                                        <div class="mt-3 flex flex-wrap gap-2 text-xs">
                                            <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 font-semibold">
                                                Masuk: {{ $attendance->check_in_time ?? '-' }}
                                            </span>

                                            <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 font-semibold">
                                                Pulang: {{ $attendance->check_out_time ?? '-' }}
                                            </span>
                                        </div>
                                    </div>

                                    @if ($attendance->status === 'pulang')
                                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                                            Pulang
                                        </span>
                                    @elseif ($attendance->status === 'masuk')
                                        <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-bold">
                                            Masuk
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-xs font-bold">
                                            {{ $attendance->status ?? 'belum_absen' }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-dashed border-gray-300 dark:border-gray-700 p-8 text-center">
                                <p class="text-gray-500 dark:text-gray-400">
                                    Belum ada data absensi.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>