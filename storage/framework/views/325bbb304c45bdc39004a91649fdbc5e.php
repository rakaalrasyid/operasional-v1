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

```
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
        animation: fadeUp 0.55s ease-out both;
    }

    .animate-float-soft {
        animation: floatSoft 5s ease-in-out infinite;
    }
</style>

 <?php $__env->slot('header', null, []); ?> 
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="font-extrabold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
                Absensi
            </h2>

            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Lakukan absen masuk, absen pulang, dan lihat riwayat absen kamu.
            </p>
        </div>

        <a href="<?php echo e(route('employee.dashboard')); ?>"
           class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800 transition">
            Dashboard
        </a>
    </div>
 <?php $__env->endSlot(); ?>

<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 px-4">

        <?php if(session('success')): ?>
            <div class="mb-5 p-4 rounded-2xl bg-green-50 text-green-700 border border-green-200 shadow-sm animate-fade-up">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="mb-5 p-4 rounded-2xl bg-red-50 text-red-700 border border-red-200 shadow-sm animate-fade-up">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="mb-5 p-4 rounded-2xl bg-red-50 text-red-700 border border-red-200 shadow-sm animate-fade-up">
                <h3 class="font-bold mb-2">
                    Ada data yang belum sesuai:
                </h3>

                <ul class="list-disc list-inside text-sm space-y-1">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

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
                        Absensi GPS Karyawan
                    </h1>

                    <p class="mt-4 text-blue-100 leading-relaxed">
                        Pastikan lokasi aktif dan foto selfie sudah dipilih sebelum mengirim absen.
                    </p>

                    <div class="mt-6 inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/10 text-sm text-blue-100">
                        <span class="w-2 h-2 rounded-full bg-green-400"></span>
                        <span id="locationStatus">Menunggu lokasi...</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="rounded-2xl bg-white/10 border border-white/10 p-5">
                        <p class="text-sm text-blue-100">
                            Status Hari Ini
                        </p>

                        <h3 class="mt-2 text-2xl font-extrabold capitalize">
                            <?php echo e($attendance ? $attendance->status : 'belum_absen'); ?>

                        </h3>
                    </div>

                    <div class="rounded-2xl bg-white/10 border border-white/10 p-5">
                        <p class="text-sm text-blue-100">
                            Radius Kantor
                        </p>

                        <h3 class="mt-2 text-2xl font-extrabold">
                            <?php echo e($officeLocation ? $officeLocation->radius . ' m' : '-'); ?>

                        </h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">

            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 animate-fade-up">
                    <h3 class="text-lg font-extrabold text-gray-900 dark:text-gray-100">
                        Absensi Hari Ini
                    </h3>

                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Informasi absen masuk dan pulang hari ini.
                    </p>

                    <div class="mt-6 space-y-4">
                        <div class="rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700 p-5">
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Jam Masuk
                            </p>

                            <h4 class="mt-2 text-2xl font-extrabold text-gray-900 dark:text-gray-100">
                                <?php echo e($attendance && $attendance->check_in_time ? $attendance->check_in_time : '-'); ?>

                            </h4>
                        </div>

                        <div class="rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700 p-5">
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Jam Pulang
                            </p>

                            <h4 class="mt-2 text-2xl font-extrabold text-gray-900 dark:text-gray-100">
                                <?php echo e($attendance && $attendance->check_out_time ? $attendance->check_out_time : '-'); ?>

                            </h4>
                        </div>

                        <div class="rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700 p-5">
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Status
                            </p>

                            <div class="mt-2">
                                <?php if($attendance && $attendance->status === 'pulang'): ?>
                                    <span class="inline-flex px-4 py-2 rounded-full bg-green-100 text-green-700 text-sm font-bold">
                                        Pulang
                                    </span>
                                <?php elseif($attendance && $attendance->status === 'masuk'): ?>
                                    <span class="inline-flex px-4 py-2 rounded-full bg-yellow-100 text-yellow-700 text-sm font-bold">
                                        Masuk
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex px-4 py-2 rounded-full bg-gray-100 text-gray-700 text-sm font-bold">
                                        Belum Absen
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 animate-fade-up">
                    <h3 class="text-lg font-extrabold text-gray-900 dark:text-gray-100">
                        Lokasi Kantor
                    </h3>

                    <?php if($officeLocation): ?>
                        <div class="mt-5 space-y-3 text-sm text-gray-600 dark:text-gray-300">
                            <div class="flex justify-between gap-4">
                                <span>Nama</span>
                                <span class="font-bold text-gray-900 dark:text-gray-100">
                                    <?php echo e($officeLocation->name); ?>

                                </span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span>Latitude</span>
                                <span class="font-bold text-gray-900 dark:text-gray-100">
                                    <?php echo e($officeLocation->latitude); ?>

                                </span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span>Longitude</span>
                                <span class="font-bold text-gray-900 dark:text-gray-100">
                                    <?php echo e($officeLocation->longitude); ?>

                                </span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span>Radius</span>
                                <span class="font-bold text-gray-900 dark:text-gray-100">
                                    <?php echo e($officeLocation->radius); ?> meter
                                </span>
                            </div>
                        </div>
                    <?php else: ?>
                        <p class="mt-4 text-sm text-red-600">
                            Lokasi kantor belum diatur oleh manager.
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 animate-fade-up">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                        <div>
                            <h3 class="text-lg font-extrabold text-gray-900 dark:text-gray-100">
                                Kirim Absensi
                            </h3>

                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Ambil lokasi terlebih dahulu, lalu upload foto selfie.
                            </p>
                        </div>

                        <button type="button"
                                onclick="getCurrentLocation()"
                                class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-800 transition">
                            Ambil Lokasi
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <form method="POST"
                              action="<?php echo e(route('employee.attendances.checkin')); ?>"
                              enctype="multipart/form-data"
                              onsubmit="return validateAttendanceForm('checkin')"
                              class="rounded-3xl border border-blue-100 dark:border-blue-900/40 bg-blue-50 dark:bg-blue-900/20 p-6">
                            <?php echo csrf_field(); ?>

                            <input type="hidden" name="latitude" id="checkin_latitude">
                            <input type="hidden" name="longitude" id="checkin_longitude">

                            <h4 class="text-lg font-extrabold text-blue-700 dark:text-blue-300">
                                Absen Masuk
                            </h4>

                            <p class="mt-2 text-sm text-blue-600 dark:text-blue-300">
                                Gunakan tombol ini saat mulai bekerja.
                            </p>

                            <div class="mt-5">
                                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                    Foto Selfie Masuk
                                </label>

                                <input type="file"
                                       name="selfie"
                                       id="checkin_selfie"
                                       accept="image/*"
                                       capture="user"
                                       required
                                       class="w-full rounded-2xl border border-blue-200 dark:border-blue-800 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 file:mr-4 file:border-0 file:bg-blue-600 file:px-4 file:py-3 file:text-white file:font-bold hover:file:bg-blue-700">
                            </div>

                            <button type="submit"
                                    class="mt-5 w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-bold hover:bg-blue-700 transition <?php echo e($attendance && $attendance->check_in_time ? 'opacity-50 cursor-not-allowed' : ''); ?>"
                                    <?php echo e($attendance && $attendance->check_in_time ? 'disabled' : ''); ?>>
                                <?php echo e($attendance && $attendance->check_in_time ? 'Sudah Absen Masuk' : 'Kirim Absen Masuk'); ?>

                            </button>
                        </form>

                        <form method="POST"
                              action="<?php echo e(route('employee.attendances.checkout')); ?>"
                              enctype="multipart/form-data"
                              onsubmit="return validateAttendanceForm('checkout')"
                              class="rounded-3xl border border-green-100 dark:border-green-900/40 bg-green-50 dark:bg-green-900/20 p-6">
                            <?php echo csrf_field(); ?>

                            <input type="hidden" name="latitude" id="checkout_latitude">
                            <input type="hidden" name="longitude" id="checkout_longitude">

                            <h4 class="text-lg font-extrabold text-green-700 dark:text-green-300">
                                Absen Pulang
                            </h4>

                            <p class="mt-2 text-sm text-green-600 dark:text-green-300">
                                Gunakan tombol ini saat selesai bekerja.
                            </p>

                            <div class="mt-5">
                                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                    Foto Selfie Pulang
                                </label>

                                <input type="file"
                                       name="selfie"
                                       id="checkout_selfie"
                                       accept="image/*"
                                       capture="user"
                                       required
                                       class="w-full rounded-2xl border border-green-200 dark:border-green-800 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 file:mr-4 file:border-0 file:bg-green-600 file:px-4 file:py-3 file:text-white file:font-bold hover:file:bg-green-700">
                            </div>

                            <button type="submit"
                                    class="mt-5 w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-green-600 text-white text-sm font-bold hover:bg-green-700 transition <?php echo e((!$attendance || !$attendance->check_in_time || $attendance->check_out_time) ? 'opacity-50 cursor-not-allowed' : ''); ?>"
                                    <?php echo e((!$attendance || !$attendance->check_in_time || $attendance->check_out_time) ? 'disabled' : ''); ?>>
                                <?php if(!$attendance || !$attendance->check_in_time): ?>
                                    Belum Absen Masuk
                                <?php elseif($attendance->check_out_time): ?>
                                    Sudah Absen Pulang
                                <?php else: ?>
                                    Kirim Absen Pulang
                                <?php endif; ?>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 animate-fade-up">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                        <div>
                            <h3 class="text-lg font-extrabold text-gray-900 dark:text-gray-100">
                                Riwayat Absen
                            </h3>

                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Riwayat absen terbaru dipindahkan ke halaman ini.
                            </p>
                        </div>

                        <span class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-green-100 text-green-700 text-sm font-bold">
                            <?php echo e($attendanceHistory->count()); ?> Data
                        </span>
                    </div>

                    <div class="space-y-4">
                        <?php $__empty_1 = true; $__currentLoopData = $attendanceHistory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="rounded-2xl border border-gray-100 dark:border-gray-700 p-5 hover:bg-gray-50 dark:hover:bg-gray-900 transition">
                                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                                    <div>
                                        <p class="font-extrabold text-gray-900 dark:text-gray-100">
                                            <?php echo e(\Carbon\Carbon::parse($history->attendance_date)->format('d-m-Y')); ?>

                                        </p>

                                        <div class="mt-3 flex flex-wrap gap-2 text-xs">
                                            <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 font-semibold">
                                                Masuk: <?php echo e($history->check_in_time ?? '-'); ?>

                                            </span>

                                            <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 font-semibold">
                                                Pulang: <?php echo e($history->check_out_time ?? '-'); ?>

                                            </span>
                                        </div>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2">
                                        <?php if($history->status === 'pulang'): ?>
                                            <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                                                Pulang
                                            </span>
                                        <?php elseif($history->status === 'masuk'): ?>
                                            <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-bold">
                                                Masuk
                                            </span>
                                        <?php else: ?>
                                            <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-xs font-bold">
                                                <?php echo e($history->status ?? 'belum_absen'); ?>

                                            </span>
                                        <?php endif; ?>

                                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold">
                                            Dibuat: <?php echo e($history->created_at->format('d-m-Y H:i')); ?>

                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="rounded-2xl border border-dashed border-gray-300 dark:border-gray-700 p-10 text-center">
                                <div class="mx-auto w-16 h-16 rounded-3xl bg-green-50 dark:bg-green-900/30 flex items-center justify-center mb-4">
                                    <span class="text-3xl">🕒</span>
                                </div>

                                <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                                    Belum ada riwayat absen
                                </h3>

                                <p class="mt-2 text-gray-500 dark:text-gray-400">
                                    Data absen yang kamu kirim akan muncul di sini.
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

<script>
    function setLocationValues(latitude, longitude) {
        document.getElementById('checkin_latitude').value = latitude;
        document.getElementById('checkin_longitude').value = longitude;
        document.getElementById('checkout_latitude').value = latitude;
        document.getElementById('checkout_longitude').value = longitude;

        const locationStatus = document.getElementById('locationStatus');

        if (locationStatus) {
            locationStatus.innerText = 'Lokasi berhasil diambil';
        }
    }

    function getCurrentLocation() {
        const locationStatus = document.getElementById('locationStatus');

        if (!navigator.geolocation) {
            if (locationStatus) {
                locationStatus.innerText = 'Browser tidak mendukung GPS';
            }

            alert('Browser kamu tidak mendukung fitur lokasi.');
            return;
        }

        if (locationStatus) {
            locationStatus.innerText = 'Mengambil lokasi...';
        }

        navigator.geolocation.getCurrentPosition(
            function (position) {
                setLocationValues(
                    position.coords.latitude,
                    position.coords.longitude
                );
            },
            function () {
                if (locationStatus) {
                    locationStatus.innerText = 'Gagal mengambil lokasi';
                }

                alert('Gagal mengambil lokasi. Pastikan izin lokasi di browser sudah aktif.');
            },
            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            }
        );
    }

    function validateAttendanceForm(type) {
        const latitude = document.getElementById(type + '_latitude').value;
        const longitude = document.getElementById(type + '_longitude').value;
        const selfie = document.getElementById(type + '_selfie').value;

        if (!latitude || !longitude) {
            alert('Lokasi belum diambil. Klik tombol Ambil Lokasi terlebih dahulu.');
            return false;
        }

        if (!selfie) {
            alert('Foto selfie wajib diisi.');
            return false;
        }

        return true;
    }

    document.addEventListener('DOMContentLoaded', function () {
        getCurrentLocation();
    });
</script>
```

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\Users\rakaa\Herd\operasional-v1\resources\views/employee/attendances/index.blade.php ENDPATH**/ ?>