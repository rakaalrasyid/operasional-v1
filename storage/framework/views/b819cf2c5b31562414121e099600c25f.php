<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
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

        .chart-wrapper-lg {
            height: 220px;
        }

        .chart-wrapper-md {
            height: 190px;
        }

        @media (max-width: 640px) {
            .chart-wrapper-lg,
            .chart-wrapper-md {
                height: 200px;
            }
        }
    </style>

     <?php $__env->slot('header', null, []); ?> 
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
                    Dashboard Manager
                </h2>

                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Statistik tugas, report kerja, dan absensi karyawan.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <a href="<?php echo e(route('manager.tasks.create')); ?>"
                   class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-bold hover:bg-blue-700 transition">
                    Buat Tugas
                </a>

                <div class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-200 text-sm font-bold">
                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                    Manager Aktif
                </div>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="min-h-screen bg-slate-100 dark:bg-slate-950 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
                <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-purple-500 to-indigo-700 p-6 text-white shadow-xl shadow-purple-500/20 animate-fade-up" style="animation-delay: .1s;">
                    <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full bg-white/10"></div>

                    <div class="relative flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-extrabold uppercase tracking-wide text-purple-100">
                                Total Karyawan
                            </p>

                            <h3 class="mt-3 text-4xl font-extrabold">
                                <?php echo e($totalEmployees); ?>

                            </h3>

                            <p class="mt-2 text-sm text-purple-100">
                                Karyawan terdaftar
                            </p>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center text-2xl animate-soft-pulse">
                            👥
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

                <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-blue-500 to-sky-700 p-6 text-white shadow-xl shadow-blue-500/20 animate-fade-up" style="animation-delay: .2s;">
                    <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full bg-white/10"></div>

                    <div class="relative flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-extrabold uppercase tracking-wide text-blue-100">
                                Total Tugas
                            </p>

                            <h3 class="mt-3 text-4xl font-extrabold">
                                <?php echo e($totalTasks); ?>

                            </h3>

                            <p class="mt-2 text-sm text-blue-100">
                                Semua tugas dibuat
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

                <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-emerald-400 to-teal-700 p-6 text-white shadow-xl shadow-emerald-500/20 animate-fade-up" style="animation-delay: .3s;">
                    <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full bg-white/10"></div>

                    <div class="relative flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-extrabold uppercase tracking-wide text-emerald-50">
                                Total Report
                            </p>

                            <h3 class="mt-3 text-4xl font-extrabold">
                                <?php echo e($totalReports); ?>

                            </h3>

                            <p class="mt-2 text-sm text-emerald-50">
                                Report kerja masuk
                            </p>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center text-2xl animate-soft-pulse">
                            📝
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

                <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-yellow-400 to-orange-600 p-6 text-white shadow-xl shadow-orange-500/20 animate-fade-up" style="animation-delay: .4s;">
                    <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full bg-white/10"></div>

                    <div class="relative flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-extrabold uppercase tracking-wide text-yellow-50">
                                Absensi Hari Ini
                            </p>

                            <h3 class="mt-3 text-4xl font-extrabold">
                                <?php echo e($todayAttendances); ?>

                            </h3>

                            <p class="mt-2 text-sm text-yellow-50">
                                Data absen hari ini
                            </p>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center text-2xl animate-soft-pulse">
                            📍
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
            </div>

            <?php
                $taskProgress = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
                $pendingPercent = $totalTasks > 0 ? round(($pendingTasks / $totalTasks) * 100) : 0;
                $processPercent = $totalTasks > 0 ? round(($processTasks / $totalTasks) * 100) : 0;
                $completedPercent = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
            ?>

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mt-6">
                <div class="xl:col-span-2 bg-white dark:bg-slate-900 rounded-[2rem] shadow-sm border border-slate-100 dark:border-slate-800 overflow-hidden animate-fade-up" style="animation-delay: .5s;">
                    <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-800">
                        <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                            Statistik Operasional
                        </h3>

                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Ringkasan tugas, report, dan absensi.
                        </p>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                            <div class="rounded-2xl bg-purple-50 dark:bg-purple-900/20 p-5 text-center">
                                <p class="text-3xl font-extrabold text-purple-700 dark:text-purple-200">
                                    <?php echo e($totalEmployees); ?>

                                </p>

                                <p class="mt-1 text-xs font-bold text-purple-600 dark:text-purple-300">
                                    Karyawan
                                </p>
                            </div>

                            <div class="rounded-2xl bg-blue-50 dark:bg-blue-900/20 p-5 text-center">
                                <p class="text-3xl font-extrabold text-blue-700 dark:text-blue-200">
                                    <?php echo e($totalTasks); ?>

                                </p>

                                <p class="mt-1 text-xs font-bold text-blue-600 dark:text-blue-300">
                                    Tugas
                                </p>
                            </div>

                            <div class="rounded-2xl bg-green-50 dark:bg-green-900/20 p-5 text-center">
                                <p class="text-3xl font-extrabold text-green-700 dark:text-green-200">
                                    <?php echo e($totalReports); ?>

                                </p>

                                <p class="mt-1 text-xs font-bold text-green-600 dark:text-green-300">
                                    Report
                                </p>
                            </div>

                            <div class="rounded-2xl bg-orange-50 dark:bg-orange-900/20 p-5 text-center">
                                <p class="text-3xl font-extrabold text-orange-700 dark:text-orange-200">
                                    <?php echo e($totalAttendances); ?>

                                </p>

                                <p class="mt-1 text-xs font-bold text-orange-600 dark:text-orange-300">
                                    Absensi
                                </p>
                            </div>
                        </div>

                        <div class="mt-8">
                            <div class="flex items-center justify-between mb-3">
                                <p class="font-extrabold text-slate-900 dark:text-white">
                                    Progress Tugas Selesai
                                </p>

                                <p class="text-sm font-bold text-blue-600">
                                    <?php echo e($taskProgress); ?>%
                                </p>
                            </div>

                            <div class="h-4 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-blue-500 to-indigo-600"
                                     style="width: <?php echo e($taskProgress); ?>%;">
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-bold text-slate-600 dark:text-slate-300">
                                        Pending
                                    </span>

                                    <span class="text-sm font-bold text-yellow-600">
                                        <?php echo e($pendingTasks); ?>

                                    </span>
                                </div>

                                <div class="h-3 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                                    <div class="h-full bg-yellow-400 rounded-full"
                                         style="width: <?php echo e($pendingPercent); ?>%;">
                                    </div>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-bold text-slate-600 dark:text-slate-300">
                                        Proses
                                    </span>

                                    <span class="text-sm font-bold text-blue-600">
                                        <?php echo e($processTasks); ?>

                                    </span>
                                </div>

                                <div class="h-3 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                                    <div class="h-full bg-blue-500 rounded-full"
                                         style="width: <?php echo e($processPercent); ?>%;">
                                    </div>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-bold text-slate-600 dark:text-slate-300">
                                        Selesai
                                    </span>

                                    <span class="text-sm font-bold text-green-600">
                                        <?php echo e($completedTasks); ?>

                                    </span>
                                </div>

                                <div class="h-3 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                                    <div class="h-full bg-green-500 rounded-full"
                                         style="width: <?php echo e($completedPercent); ?>%;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-[2rem] shadow-sm border border-slate-100 dark:border-slate-800 overflow-hidden animate-fade-up" style="animation-delay: .6s;">
                    <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-800">
                        <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                            Ringkasan Hari Ini
                        </h3>

                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Aktivitas karyawan hari ini.
                        </p>
                    </div>

                    <div class="p-6 space-y-4">
                        <div class="rounded-2xl bg-blue-50 dark:bg-blue-900/20 p-5">
                            <p class="text-sm font-bold text-blue-700 dark:text-blue-200">
                                Report Hari Ini
                            </p>

                            <h4 class="mt-3 text-4xl font-extrabold text-blue-700 dark:text-blue-200">
                                <?php echo e($todayReports); ?>

                            </h4>
                        </div>

                        <div class="rounded-2xl bg-green-50 dark:bg-green-900/20 p-5">
                            <p class="text-sm font-bold text-green-700 dark:text-green-200">
                                Masuk Hari Ini
                            </p>

                            <h4 class="mt-3 text-4xl font-extrabold text-green-700 dark:text-green-200">
                                <?php echo e($todayCheckIns); ?>

                            </h4>
                        </div>

                        <div class="rounded-2xl bg-orange-50 dark:bg-orange-900/20 p-5">
                            <p class="text-sm font-bold text-orange-700 dark:text-orange-200">
                                Pulang Hari Ini
                            </p>

                            <h4 class="mt-3 text-4xl font-extrabold text-orange-700 dark:text-orange-200">
                                <?php echo e($todayCheckOuts); ?>

                            </h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mt-6">
                <div class="bg-white dark:bg-slate-900 rounded-[2rem] shadow-sm border border-slate-100 dark:border-slate-800 overflow-hidden animate-fade-up" style="animation-delay: .7s;">
                    <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-800">
                        <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                            Grafik Tugas, Report, dan Absensi
                        </h3>

                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Perbandingan data selama 7 hari terakhir.
                        </p>
                    </div>

                    <div class="p-6">
                        <div class="chart-wrapper-lg">
                            <canvas id="weeklyChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-[2rem] shadow-sm border border-slate-100 dark:border-slate-800 overflow-hidden animate-fade-up" style="animation-delay: .8s;">
                    <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-800">
                        <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                            Grafik Status Tugas
                        </h3>

                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Komposisi pending, proses, dan selesai.
                        </p>
                    </div>

                    <div class="p-6">
                        <div class="chart-wrapper-md">
                            <canvas id="taskChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mt-6">
                <div class="bg-white dark:bg-slate-900 rounded-[2rem] shadow-sm border border-slate-100 dark:border-slate-800 overflow-hidden animate-fade-up" style="animation-delay: .9s;">
                    <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-800">
                        <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                            Grafik Absensi Hari Ini
                        </h3>

                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Perbandingan jumlah masuk dan pulang.
                        </p>
                    </div>

                    <div class="p-6">
                        <div class="chart-wrapper-md">
                            <canvas id="attendanceChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-[2rem] shadow-sm border border-slate-100 dark:border-slate-800 overflow-hidden animate-fade-up" style="animation-delay: 1s;">
                    <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-800">
                        <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                            Aksi Cepat Manager
                        </h3>

                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Akses cepat ke menu utama manager.
                        </p>
                    </div>

                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <a href="<?php echo e(route('manager.tasks.index')); ?>"
                           class="rounded-2xl bg-blue-50 dark:bg-blue-900/20 p-5 hover:-translate-y-1 hover:shadow-lg transition">
                            <div class="w-12 h-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center text-xl">
                                📋
                            </div>

                            <p class="mt-4 font-extrabold text-blue-700 dark:text-blue-200">
                                Kelola Tugas
                            </p>

                            <p class="mt-1 text-xs text-blue-600 dark:text-blue-300">
                                Lihat, tambah, edit, dan hapus tugas.
                            </p>
                        </a>

                        <a href="<?php echo e(route('manager.reports.index')); ?>"
                           class="rounded-2xl bg-green-50 dark:bg-green-900/20 p-5 hover:-translate-y-1 hover:shadow-lg transition">
                            <div class="w-12 h-12 rounded-2xl bg-green-600 text-white flex items-center justify-center text-xl">
                                📝
                            </div>

                            <p class="mt-4 font-extrabold text-green-700 dark:text-green-200">
                                Report Karyawan
                            </p>

                            <p class="mt-1 text-xs text-green-600 dark:text-green-300">
                                Pantau laporan kerja karyawan.
                            </p>
                        </a>

                        <a href="<?php echo e(route('manager.attendances.index')); ?>"
                           class="rounded-2xl bg-orange-50 dark:bg-orange-900/20 p-5 hover:-translate-y-1 hover:shadow-lg transition">
                            <div class="w-12 h-12 rounded-2xl bg-orange-600 text-white flex items-center justify-center text-xl">
                                📍
                            </div>

                            <p class="mt-4 font-extrabold text-orange-700 dark:text-orange-200">
                                Absensi Karyawan
                            </p>

                            <p class="mt-1 text-xs text-orange-600 dark:text-orange-300">
                                Lihat data masuk dan pulang.
                            </p>
                        </a>

                        <a href="<?php echo e(route('manager.employees.index')); ?>"
                           class="rounded-2xl bg-purple-50 dark:bg-purple-900/20 p-5 hover:-translate-y-1 hover:shadow-lg transition">
                            <div class="w-12 h-12 rounded-2xl bg-purple-600 text-white flex items-center justify-center text-xl">
                                👥
                            </div>

                            <p class="mt-4 font-extrabold text-purple-700 dark:text-purple-200">
                                Data Karyawan
                            </p>

                            <p class="mt-1 text-xs text-purple-600 dark:text-purple-300">
                                Lihat daftar karyawan.
                            </p>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const weeklyLabels = <?php echo json_encode($weeklyLabels, 15, 512) ?>;
        const weeklyTaskData = <?php echo json_encode($weeklyTaskData, 15, 512) ?>;
        const weeklyReportData = <?php echo json_encode($weeklyReportData, 15, 512) ?>;
        const weeklyAttendanceData = <?php echo json_encode($weeklyAttendanceData, 15, 512) ?>;

        const taskChartLabels = <?php echo json_encode($taskChartLabels, 15, 512) ?>;
        const taskChartData = <?php echo json_encode($taskChartData, 15, 512) ?>;

        const attendanceChartLabels = <?php echo json_encode($attendanceChartLabels, 15, 512) ?>;
        const attendanceChartData = <?php echo json_encode($attendanceChartData, 15, 512) ?>;

        const chartGridColor = 'rgba(148, 163, 184, 0.22)';
        const chartTextColor = '#64748b';

        const weeklyCanvas = document.getElementById('weeklyChart');

        if (weeklyCanvas) {
            new Chart(weeklyCanvas, {
                type: 'line',
                data: {
                    labels: weeklyLabels,
                    datasets: [
                        {
                            label: 'Tugas',
                            data: weeklyTaskData,
                            borderColor: '#2563eb',
                            backgroundColor: 'rgba(37, 99, 235, 0.12)',
                            borderWidth: 3,
                            tension: 0.4,
                            fill: true,
                            pointRadius: 4
                        },
                        {
                            label: 'Report',
                            data: weeklyReportData,
                            borderColor: '#22c55e',
                            backgroundColor: 'rgba(34, 197, 94, 0.12)',
                            borderWidth: 3,
                            tension: 0.4,
                            fill: true,
                            pointRadius: 4
                        },
                        {
                            label: 'Absensi',
                            data: weeklyAttendanceData,
                            borderColor: '#f97316',
                            backgroundColor: 'rgba(249, 115, 22, 0.12)',
                            borderWidth: 3,
                            tension: 0.4,
                            fill: true,
                            pointRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: chartTextColor,
                                font: {
                                    weight: 'bold'
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: chartTextColor
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: chartGridColor
                            },
                            ticks: {
                                color: chartTextColor,
                                precision: 0
                            }
                        }
                    }
                }
            });
        }

        const taskCanvas = document.getElementById('taskChart');

        if (taskCanvas) {
            new Chart(taskCanvas, {
                type: 'doughnut',
                data: {
                    labels: taskChartLabels,
                    datasets: [
                        {
                            data: taskChartData,
                            backgroundColor: [
                                '#facc15',
                                '#3b82f6',
                                '#22c55e'
                            ],
                            borderWidth: 0
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: chartTextColor,
                                font: {
                                    weight: 'bold'
                                }
                            }
                        }
                    }
                }
            });
        }

        const attendanceCanvas = document.getElementById('attendanceChart');

        if (attendanceCanvas) {
            new Chart(attendanceCanvas, {
                type: 'bar',
                data: {
                    labels: attendanceChartLabels,
                    datasets: [
                        {
                            label: 'Absensi Hari Ini',
                            data: attendanceChartData,
                            backgroundColor: [
                                '#22c55e',
                                '#f97316'
                            ],
                            borderRadius: 14,
                            borderSkipped: false
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: chartTextColor,
                                font: {
                                    weight: 'bold'
                                }
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: chartGridColor
                            },
                            ticks: {
                                color: chartTextColor,
                                precision: 0
                            }
                        }
                    }
                }
            });
        }
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\Users\rakaa\Herd\operasional-v1\resources\views/manager/dashboard.blade.php ENDPATH**/ ?>