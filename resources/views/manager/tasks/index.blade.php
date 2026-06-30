<x-app-layout>
    <style>
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(18px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes softPulse {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.08);
                opacity: .85;
            }
        }

        .animate-fade-up {
            animation: fadeUp .55s ease-out both;
        }

        .animate-soft-pulse {
            animation: softPulse 2.5s ease-in-out infinite;
        }

        .mini-bar {
            width: 10px;
            border-radius: 999px 999px 0 0;
            background: rgba(255, 255, 255, .35);
        }
    </style>

    @php
        $searchValue = request('search');
        $statusValue = request('status');
        $employeeValue = request('employee_id');
        $dateFromValue = request('date_from');
        $dateToValue = request('date_to');

        $allTasks = $tasks instanceof \Illuminate\Contracts\Pagination\Paginator
            ? $tasks->getCollection()
            : collect($tasks);

        $employees = \App\Models\User::where('role', 'karyawan')
            ->orderBy('name')
            ->get();

        $filteredTasks = $allTasks->filter(function ($task) use ($searchValue, $statusValue, $employeeValue, $dateFromValue, $dateToValue) {
            $status = $task->status ?? 'pending';

            $matchSearch = true;
            $matchStatus = true;
            $matchEmployee = true;
            $matchDateFrom = true;
            $matchDateTo = true;

            if ($searchValue) {
                $keyword = strtolower($searchValue);

                $title = strtolower($task->title ?? '');
                $description = strtolower($task->description ?? '');
                $employeeName = strtolower(optional($task->employee)->name ?? '');
                $employeeEmail = strtolower(optional($task->employee)->email ?? '');

                $matchSearch =
                    str_contains($title, $keyword) ||
                    str_contains($description, $keyword) ||
                    str_contains($employeeName, $keyword) ||
                    str_contains($employeeEmail, $keyword);
            }

            if ($statusValue) {
                if ($statusValue === 'process') {
                    $matchStatus = in_array($status, ['process', 'proses']);
                } elseif ($statusValue === 'completed') {
                    $matchStatus = in_array($status, ['completed', 'selesai']);
                } else {
                    $matchStatus = $status === $statusValue;
                }
            }

            if ($employeeValue) {
                $matchEmployee = (string) $task->employee_id === (string) $employeeValue;
            }

            if ($dateFromValue && $task->task_date) {
                $matchDateFrom = \Carbon\Carbon::parse($task->task_date)->gte(\Carbon\Carbon::parse($dateFromValue));
            }

            if ($dateToValue && $task->task_date) {
                $matchDateTo = \Carbon\Carbon::parse($task->task_date)->lte(\Carbon\Carbon::parse($dateToValue));
            }

            return $matchSearch && $matchStatus && $matchEmployee && $matchDateFrom && $matchDateTo;
        });

        $totalTasks = $filteredTasks->count();

        $pendingTasks = $filteredTasks
            ->where('status', 'pending')
            ->count();

        $processTasks = $filteredTasks
            ->filter(function ($task) {
                return in_array($task->status, ['process', 'proses']);
            })
            ->count();

        $completedTasks = $filteredTasks
            ->filter(function ($task) {
                return in_array($task->status, ['completed', 'selesai']);
            })
            ->count();

        $todayTasks = $filteredTasks
            ->filter(function ($task) {
                if (!$task->task_date) {
                    return false;
                }

                return \Carbon\Carbon::parse($task->task_date)->isToday();
            })
            ->count();

        $isFiltering = request()->filled('search') ||
            request()->filled('status') ||
            request()->filled('employee_id') ||
            request()->filled('date_from') ||
            request()->filled('date_to');
    @endphp

    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
                    Kelola Tugas
                </h2>

                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Buat, pantau, edit, dan hapus tugas karyawan.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('manager.tasks.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-extrabold hover:bg-blue-700 transition duration-200 hover:-translate-y-1 shadow-lg shadow-blue-600/20">
                    <span>➕</span>
                    Tambah Tugas
                </a>

                <a href="{{ route('manager.dashboard') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-slate-900 dark:bg-slate-800 text-white text-sm font-extrabold hover:bg-slate-800 dark:hover:bg-slate-700 transition duration-200 hover:-translate-y-1 shadow-lg shadow-slate-900/10">
                    <span>📊</span>
                    Dashboard
                </a>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-100 dark:bg-slate-950 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 rounded-3xl bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-900/40 p-5 animate-fade-up">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-green-600 text-white flex items-center justify-center text-xl">
                            ✅
                        </div>

                        <div>
                            <h3 class="font-extrabold text-green-900 dark:text-green-100">
                                Berhasil
                            </h3>

                            <p class="mt-1 text-sm text-green-700 dark:text-green-200">
                                {{ session('success') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-3xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-900/40 p-5 animate-fade-up">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-red-600 text-white flex items-center justify-center text-xl">
                            ⚠️
                        </div>

                        <div>
                            <h3 class="font-extrabold text-red-900 dark:text-red-100">
                                Gagal
                            </h3>

                            <p class="mt-1 text-sm text-red-700 dark:text-red-200">
                                {{ session('error') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
                <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-blue-500 to-sky-700 p-6 text-white shadow-xl shadow-blue-500/20 animate-fade-up" style="animation-delay: .1s;">
                    <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full bg-white/10"></div>

                    <div class="relative flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-extrabold uppercase tracking-wide text-blue-100">
                                Total Tugas
                            </p>

                            <h3 class="mt-3 text-4xl font-extrabold">
                                {{ $totalTasks }}
                            </h3>

                            <p class="mt-2 text-sm text-blue-100">
                                Sesuai filter aktif
                            </p>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center text-2xl animate-soft-pulse">
                            📋
                        </div>
                    </div>

                    <div class="relative mt-8 flex items-end gap-2 h-12">
                        <span class="mini-bar h-5"></span>
                        <span class="mini-bar h-7"></span>
                        <span class="mini-bar h-8"></span>
                        <span class="mini-bar h-10"></span>
                        <span class="mini-bar h-6"></span>
                        <span class="mini-bar h-5"></span>
                        <span class="mini-bar h-8"></span>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-yellow-400 to-orange-600 p-6 text-white shadow-xl shadow-orange-500/20 animate-fade-up" style="animation-delay: .2s;">
                    <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full bg-white/10"></div>

                    <div class="relative flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-extrabold uppercase tracking-wide text-yellow-50">
                                Pending
                            </p>

                            <h3 class="mt-3 text-4xl font-extrabold">
                                {{ $pendingTasks }}
                            </h3>

                            <p class="mt-2 text-sm text-yellow-50">
                                Belum dikerjakan
                            </p>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center text-2xl animate-soft-pulse">
                            ⏳
                        </div>
                    </div>

                    <div class="relative mt-8 flex items-end gap-2 h-12">
                        <span class="mini-bar h-6"></span>
                        <span class="mini-bar h-9"></span>
                        <span class="mini-bar h-7"></span>
                        <span class="mini-bar h-11"></span>
                        <span class="mini-bar h-5"></span>
                        <span class="mini-bar h-8"></span>
                        <span class="mini-bar h-6"></span>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-purple-500 to-indigo-700 p-6 text-white shadow-xl shadow-purple-500/20 animate-fade-up" style="animation-delay: .3s;">
                    <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full bg-white/10"></div>

                    <div class="relative flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-extrabold uppercase tracking-wide text-purple-100">
                                Diproses
                            </p>

                            <h3 class="mt-3 text-4xl font-extrabold">
                                {{ $processTasks }}
                            </h3>

                            <p class="mt-2 text-sm text-purple-100">
                                Sedang dikerjakan
                            </p>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center text-2xl animate-soft-pulse">
                            🔄
                        </div>
                    </div>

                    <div class="relative mt-8 flex items-end gap-2 h-12">
                        <span class="mini-bar h-5"></span>
                        <span class="mini-bar h-8"></span>
                        <span class="mini-bar h-6"></span>
                        <span class="mini-bar h-10"></span>
                        <span class="mini-bar h-7"></span>
                        <span class="mini-bar h-12"></span>
                        <span class="mini-bar h-6"></span>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-emerald-400 to-teal-700 p-6 text-white shadow-xl shadow-emerald-500/20 animate-fade-up" style="animation-delay: .4s;">
                    <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full bg-white/10"></div>

                    <div class="relative flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-extrabold uppercase tracking-wide text-emerald-50">
                                Selesai
                            </p>

                            <h3 class="mt-3 text-4xl font-extrabold">
                                {{ $completedTasks }}
                            </h3>

                            <p class="mt-2 text-sm text-emerald-50">
                                Tugas selesai
                            </p>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center text-2xl animate-soft-pulse">
                            ✅
                        </div>
                    </div>

                    <div class="relative mt-8 flex items-end gap-2 h-12">
                        <span class="mini-bar h-4"></span>
                        <span class="mini-bar h-7"></span>
                        <span class="mini-bar h-10"></span>
                        <span class="mini-bar h-6"></span>
                        <span class="mini-bar h-8"></span>
                        <span class="mini-bar h-5"></span>
                        <span class="mini-bar h-9"></span>
                    </div>
                </div>
            </div>

            <div class="mt-6 bg-white dark:bg-slate-900 rounded-[2rem] shadow-sm border border-slate-100 dark:border-slate-800 overflow-hidden animate-fade-up" style="animation-delay: .5s;">
                <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                                Filter Tugas
                            </h3>

                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Cari berdasarkan judul, deskripsi, karyawan, status, dan tanggal tugas.
                            </p>
                        </div>

                        @if ($isFiltering)
                            <a href="{{ route('manager.tasks.index') }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-200 text-sm font-extrabold hover:bg-red-100 dark:hover:bg-red-900/40 transition">
                                <span>🧹</span>
                                Bersihkan Filter
                            </a>
                        @endif
                    </div>
                </div>

                <form method="GET"
                      action="{{ route('manager.tasks.index') }}"
                      class="p-6 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-6 gap-4">
                    <div class="xl:col-span-2">
                        <label for="search" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                            Cari Tugas
                        </label>

                        <input type="text"
                               id="search"
                               name="search"
                               value="{{ $searchValue }}"
                               placeholder="Judul, deskripsi, nama karyawan..."
                               class="w-full rounded-2xl border-slate-300 dark:border-slate-700 dark:bg-slate-950 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="employee_id" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                            Karyawan
                        </label>

                        <select id="employee_id"
                                name="employee_id"
                                class="w-full rounded-2xl border-slate-300 dark:border-slate-700 dark:bg-slate-950 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Semua Karyawan</option>

                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}" {{ (string) $employeeValue === (string) $employee->id ? 'selected' : '' }}>
                                    {{ $employee->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                            Status
                        </label>

                        <select id="status"
                                name="status"
                                class="w-full rounded-2xl border-slate-300 dark:border-slate-700 dark:bg-slate-950 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ $statusValue === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="process" {{ $statusValue === 'process' ? 'selected' : '' }}>Diproses</option>
                            <option value="completed" {{ $statusValue === 'completed' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>

                    <div>
                        <label for="date_from" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                            Dari Tanggal
                        </label>

                        <input type="date"
                               id="date_from"
                               name="date_from"
                               value="{{ $dateFromValue }}"
                               class="w-full rounded-2xl border-slate-300 dark:border-slate-700 dark:bg-slate-950 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="date_to" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                            Sampai Tanggal
                        </label>

                        <input type="date"
                               id="date_to"
                               name="date_to"
                               value="{{ $dateToValue }}"
                               class="w-full rounded-2xl border-slate-300 dark:border-slate-700 dark:bg-slate-950 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div class="xl:col-span-6 flex flex-col sm:flex-row gap-3">
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-extrabold hover:bg-blue-700 transition">
                            <span>🔍</span>
                            Terapkan Filter
                        </button>

                        <a href="{{ route('manager.tasks.index') }}"
                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-sm font-extrabold hover:bg-slate-200 dark:hover:bg-slate-700 transition">
                            <span>↩️</span>
                            Reset
                        </a>

                        <div class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-sm font-extrabold">
                            <span>📌</span>
                            Hasil: {{ $filteredTasks->count() }} tugas
                        </div>
                    </div>
                </form>
            </div>

            <div class="mt-6 bg-white dark:bg-slate-900 rounded-[2rem] shadow-sm border border-slate-100 dark:border-slate-800 overflow-hidden animate-fade-up" style="animation-delay: .6s;">
                <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                                Daftar Tugas
                            </h3>

                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Pantau tugas berdasarkan karyawan, tanggal, dan status pengerjaan.
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3">
                            <div class="inline-flex items-center gap-2 px-4 py-3 rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-sm font-bold">
                                <span>📅</span>
                                Hari ini: {{ $todayTasks }} tugas
                            </div>

                            <a href="{{ route('manager.tasks.create') }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-extrabold hover:bg-blue-700 transition duration-200 hover:-translate-y-1 shadow-lg shadow-blue-600/20">
                                <span>➕</span>
                                Tambah Tugas
                            </a>
                        </div>
                    </div>
                </div>

                <div class="hidden lg:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-800">
                        <thead class="bg-slate-50 dark:bg-slate-950">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Tugas
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Karyawan
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Tanggal
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Status
                                </th>

                                <th class="px-6 py-4 text-right text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white dark:bg-slate-900 divide-y divide-slate-100 dark:divide-slate-800">
                            @forelse ($filteredTasks as $task)
                                @php
                                    $status = $task->status ?? 'pending';

                                    $statusLabel = 'Pending';
                                    $statusClass = 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-200';
                                    $statusIcon = '⏳';

                                    if (in_array($status, ['process', 'proses'])) {
                                        $statusLabel = 'Diproses';
                                        $statusClass = 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-200';
                                        $statusIcon = '🔄';
                                    }

                                    if (in_array($status, ['completed', 'selesai'])) {
                                        $statusLabel = 'Selesai';
                                        $statusClass = 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-200';
                                        $statusIcon = '✅';
                                    }

                                    $taskDate = $task->task_date
                                        ? \Carbon\Carbon::parse($task->task_date)
                                        : null;

                                    $isLate = $taskDate
                                        && $taskDate->lt(\Carbon\Carbon::today())
                                        && !in_array($status, ['completed', 'selesai']);
                                @endphp

                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-950 transition">
                                    <td class="px-6 py-5">
                                        <div class="flex items-start gap-4">
                                            <div class="w-12 h-12 rounded-2xl bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-200 flex items-center justify-center text-xl shrink-0">
                                                📋
                                            </div>

                                            <div class="min-w-0">
                                                <p class="font-extrabold text-slate-900 dark:text-white">
                                                    {{ $task->title }}
                                                </p>

                                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                                    {{ \Illuminate\Support\Str::limit($task->description, 90) }}
                                                </p>

                                                @if ($isLate)
                                                    <span class="mt-3 inline-flex items-center gap-1 px-3 py-1 rounded-full bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-200 text-xs font-extrabold">
                                                        ⚠️ Lewat tanggal
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 flex items-center justify-center font-extrabold">
                                                {{ strtoupper(substr(optional($task->employee)->name ?? 'K', 0, 1)) }}
                                            </div>

                                            <div>
                                                <p class="font-bold text-slate-900 dark:text-white">
                                                    {{ optional($task->employee)->name ?? 'Karyawan tidak ditemukan' }}
                                                </p>

                                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                                    {{ optional($task->employee)->email ?? '-' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-5">
                                        <p class="font-extrabold text-slate-900 dark:text-white">
                                            {{ $taskDate ? $taskDate->format('d-m-Y') : '-' }}
                                        </p>

                                        <p class="text-xs text-slate-500 dark:text-slate-400">
                                            {{ $taskDate ? $taskDate->translatedFormat('l') : '-' }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-5">
                                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-extrabold {{ $statusClass }}">
                                            <span>{{ $statusIcon }}</span>
                                            {{ $statusLabel }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-5">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('manager.tasks.edit', $task) }}"
                                               class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-200 text-sm font-extrabold hover:bg-blue-100 dark:hover:bg-blue-900/50 transition">
                                                Edit
                                            </a>

                                            <form method="POST"
                                                  action="{{ route('manager.tasks.destroy', $task) }}"
                                                  onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-200 text-sm font-extrabold hover:bg-red-100 dark:hover:bg-red-900/50 transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-16 text-center">
                                        <div class="mx-auto w-16 h-16 rounded-3xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-3xl mb-4">
                                            🔍
                                        </div>

                                        <p class="font-extrabold text-slate-900 dark:text-white">
                                            Tugas tidak ditemukan
                                        </p>

                                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                            Coba ubah filter pencarian atau tambahkan tugas baru.
                                        </p>

                                        <a href="{{ route('manager.tasks.create') }}"
                                           class="mt-5 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-extrabold hover:bg-blue-700 transition">
                                            <span>➕</span>
                                            Tambah Tugas
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="lg:hidden p-6 space-y-4">
                    @forelse ($filteredTasks as $task)
                        @php
                            $status = $task->status ?? 'pending';

                            $statusLabel = 'Pending';
                            $statusClass = 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-200';
                            $statusIcon = '⏳';

                            if (in_array($status, ['process', 'proses'])) {
                                $statusLabel = 'Diproses';
                                $statusClass = 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-200';
                                $statusIcon = '🔄';
                            }

                            if (in_array($status, ['completed', 'selesai'])) {
                                $statusLabel = 'Selesai';
                                $statusClass = 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-200';
                                $statusIcon = '✅';
                            }

                            $taskDate = $task->task_date
                                ? \Carbon\Carbon::parse($task->task_date)
                                : null;

                            $isLate = $taskDate
                                && $taskDate->lt(\Carbon\Carbon::today())
                                && !in_array($status, ['completed', 'selesai']);
                        @endphp

                        <div class="rounded-3xl bg-slate-50 dark:bg-slate-950 border border-slate-100 dark:border-slate-800 p-5">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-200 flex items-center justify-center text-xl shrink-0">
                                    📋
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="font-extrabold text-slate-900 dark:text-white">
                                        {{ $task->title }}
                                    </p>

                                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                        {{ \Illuminate\Support\Str::limit($task->description, 120) }}
                                    </p>

                                    <div class="mt-4 flex flex-wrap gap-2">
                                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-extrabold {{ $statusClass }}">
                                            <span>{{ $statusIcon }}</span>
                                            {{ $statusLabel }}
                                        </span>

                                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-extrabold">
                                            📅 {{ $taskDate ? $taskDate->format('d-m-Y') : '-' }}
                                        </span>

                                        @if ($isLate)
                                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-200 text-xs font-extrabold">
                                                ⚠️ Lewat tanggal
                                            </span>
                                        @endif
                                    </div>

                                    <div class="mt-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 p-4">
                                        <p class="text-xs font-bold text-slate-500 dark:text-slate-400">
                                            Karyawan
                                        </p>

                                        <p class="mt-1 font-extrabold text-slate-900 dark:text-white">
                                            {{ optional($task->employee)->name ?? 'Karyawan tidak ditemukan' }}
                                        </p>

                                        <p class="text-sm text-slate-500 dark:text-slate-400">
                                            {{ optional($task->employee)->email ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-5 grid grid-cols-2 gap-3">
                                <a href="{{ route('manager.tasks.edit', $task) }}"
                                   class="inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-blue-600 text-white text-sm font-extrabold hover:bg-blue-700 transition">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('manager.tasks.destroy', $task) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-red-600 text-white text-sm font-extrabold hover:bg-red-700 transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="py-12 text-center">
                            <div class="mx-auto w-16 h-16 rounded-3xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-3xl mb-4">
                                🔍
                            </div>

                            <p class="font-extrabold text-slate-900 dark:text-white">
                                Tugas tidak ditemukan
                            </p>

                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Coba ubah filter pencarian atau tambahkan tugas baru.
                            </p>

                            <a href="{{ route('manager.tasks.create') }}"
                               class="mt-5 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-extrabold hover:bg-blue-700 transition">
                                <span>➕</span>
                                Tambah Tugas
                            </a>
                        </div>
                    @endforelse
                </div>

                @if (!$isFiltering && method_exists($tasks, 'hasPages') && $tasks->hasPages())
                    <div class="px-6 py-5 border-t border-slate-100 dark:border-slate-800">
                        {{ $tasks->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>