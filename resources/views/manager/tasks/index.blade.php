<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-100">
                    Kelola Tugas
                </h2>

                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Daftar tugas yang sudah diberikan kepada karyawan.
                </p>
            </div>

            <a href="{{ route('manager.tasks.create') }}"
               class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                Buat Tugas
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 px-4">

            @if (session('success'))
                <div class="mb-5 p-4 bg-green-100 text-green-700 rounded-2xl border border-green-200 animate-fade-up">
                    {{ session('success') }}
                </div>
            @endif

            <div class="relative overflow-hidden mb-6 rounded-3xl bg-gradient-to-br from-blue-600 via-indigo-700 to-slate-950 p-8 text-white shadow-xl animate-fade-up">
                <div class="absolute -top-24 -right-24 w-72 h-72 bg-cyan-400 rounded-full blur-3xl opacity-30 animate-float-soft"></div>
                <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-indigo-400 rounded-full blur-3xl opacity-30 animate-float-soft"></div>

                <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                    <div>
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/10 text-sm text-blue-100">
                            <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                            Manajemen Tugas Aktif
                        </div>

                        <h1 class="mt-5 text-3xl font-extrabold">
                            Manajemen Tugas
                        </h1>

                        <p class="mt-3 text-blue-100 max-w-2xl">
                            Buat dan pantau tugas harian karyawan dengan lebih mudah.
                        </p>
                    </div>

                    <div class="rounded-2xl bg-white/10 border border-white/10 p-5 min-w-[180px] hover:bg-white/20 hover:-translate-y-1 transition duration-300">
                        <p class="text-sm text-blue-100">
                            Total Tugas
                        </p>

                        <h3 class="mt-2 text-4xl font-extrabold">
                            {{ $tasks->count() }}
                        </h3>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 animate-fade-up" style="animation-delay: .15s;">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                            Daftar Tugas
                        </h3>

                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Semua tugas terbaru ditampilkan di bawah ini.
                        </p>
                    </div>
                </div>

                <div class="space-y-4">
                    @forelse ($tasks as $task)
                        <div class="rounded-2xl border border-gray-100 dark:border-gray-700 p-5 hover:bg-gray-50 dark:hover:bg-gray-900 hover:-translate-y-1 hover:shadow-lg transition duration-300 animate-fade-up" style="animation-delay: {{ $loop->iteration * 0.06 }}s;">
                            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-5">

                                <div class="flex gap-4 min-w-0">
                                    <div class="w-12 h-12 rounded-2xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center shrink-0 animate-glow-pulse">
                                        <span class="font-bold text-blue-600 dark:text-blue-300">
                                            {{ strtoupper(substr($task->employee ? $task->employee->name : 'K', 0, 1)) }}
                                        </span>
                                    </div>

                                    <div class="min-w-0">
                                        <h4 class="font-bold text-gray-900 dark:text-gray-100 break-words">
                                            {{ $task->title }}
                                        </h4>

                                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300 leading-relaxed break-words">
                                            {{ $task->description }}
                                        </p>

                                        <div class="mt-4 flex flex-wrap gap-2 text-xs">
                                            <span class="px-3 py-1 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                                                Karyawan: {{ $task->employee ? $task->employee->name : '-' }}
                                            </span>

                                            <span class="px-3 py-1 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                                                {{ \Carbon\Carbon::parse($task->task_date)->format('d-m-Y') }}
                                            </span>

                                            @if ($task->status === 'pending')
                                                <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 font-semibold">
                                                    Pending
                                                </span>
                                            @elseif ($task->status === 'selesai')
                                                <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 font-semibold">
                                                    Selesai
                                                </span>
                                            @else
                                                <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 font-semibold">
                                                    {{ $task->status }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="lg:text-right shrink-0">
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        Dibuat oleh
                                    </p>

                                    <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-200">
                                        {{ $task->manager ? $task->manager->name : '-' }}
                                    </p>
                                </div>

                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-gray-300 dark:border-gray-700 p-10 text-center animate-fade-up">
                            <div class="mx-auto w-16 h-16 rounded-3xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center animate-glow-pulse">
                                <svg class="w-8 h-8 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            </div>

                            <h3 class="mt-5 text-lg font-bold text-gray-900 dark:text-gray-100">
                                Belum ada tugas
                            </h3>

                            <p class="mt-2 text-gray-500 dark:text-gray-400">
                                Silakan buat tugas pertama untuk karyawan.
                            </p>

                            <a href="{{ route('manager.tasks.create') }}"
                               class="mt-5 inline-flex items-center justify-center px-5 py-3 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 hover:-translate-y-1 transition duration-300">
                                Buat Tugas
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>