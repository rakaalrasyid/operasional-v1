<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
                    Absensi Karyawan
                </h2>

                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Lakukan absen masuk dan pulang menggunakan GPS serta selfie.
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

            @if (session('success'))
                <div class="mb-5 p-4 bg-green-100 text-green-700 rounded-2xl border border-green-200 animate-fade-up">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 p-4 bg-red-100 text-red-700 rounded-2xl border border-red-200 animate-fade-up">
                    {{ session('error') }}
                </div>
            @endif

            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-600 via-indigo-700 to-slate-950 p-8 sm:p-10 text-white shadow-2xl animate-fade-up">
                <div class="absolute -top-24 -right-24 w-72 h-72 bg-cyan-400 rounded-full blur-3xl opacity-30 animate-float-soft"></div>
                <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-indigo-400 rounded-full blur-3xl opacity-30 animate-float-soft"></div>

                <div class="relative grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                    <div>
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/10 text-sm text-blue-100">
                            <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                            Absensi GPS Aktif
                        </div>

                        <h1 class="mt-6 text-3xl sm:text-4xl font-extrabold leading-tight">
                            Absen kerja dengan lokasi dan selfie.
                        </h1>

                        <p class="mt-4 text-blue-100 leading-relaxed">
                            Sistem akan membaca lokasi GPS dan memastikan kamu berada dalam radius kantor yang sudah ditentukan manager.
                        </p>
                    </div>

                    <div class="rounded-3xl bg-white/10 border border-white/10 p-6">
                        <p class="text-sm text-blue-100">
                            Status Absensi Hari Ini
                        </p>

                        <h3 class="mt-2 text-3xl font-extrabold capitalize">
                            {{ $attendance ? $attendance->status : 'belum_absen' }}
                        </h3>

                        <div class="mt-5 grid grid-cols-2 gap-3">
                            <div class="rounded-2xl bg-white/10 border border-white/10 p-4">
                                <p class="text-xs text-blue-100">
                                    Jam Masuk
                                </p>

                                <p class="mt-1 font-bold">
                                    {{ $attendance && $attendance->check_in_time ? $attendance->check_in_time : '-' }}
                                </p>
                            </div>

                            <div class="rounded-2xl bg-white/10 border border-white/10 p-4">
                                <p class="text-xs text-blue-100">
                                    Jam Pulang
                                </p>

                                <p class="mt-1 font-bold">
                                    {{ $attendance && $attendance->check_out_time ? $attendance->check_out_time : '-' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 animate-fade-up">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-extrabold text-gray-900 dark:text-gray-100">
                            Lokasi Kantor
                        </h3>

                        @if ($officeLocation)
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                {{ $officeLocation->name }} — Radius {{ $officeLocation->radius }} meter
                            </p>

                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                {{ $officeLocation->latitude }}, {{ $officeLocation->longitude }}
                            </p>
                        @else
                            <p class="mt-1 text-sm text-red-500">
                                Lokasi kantor belum diatur.
                            </p>
                        @endif
                    </div>

                    @if ($officeLocation)
                        <a href="https://www.google.com/maps?q={{ $officeLocation->latitude }},{{ $officeLocation->longitude }}"
                           target="_blank"
                           class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-bold hover:bg-blue-700 transition duration-200 hover:-translate-y-1">
                            Lihat Lokasi Kantor
                        </a>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">

                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 animate-fade-up">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center animate-glow-pulse">
                            <svg class="w-7 h-7 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z" />
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-lg font-extrabold text-gray-900 dark:text-gray-100">
                                Absen Masuk
                            </h3>

                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Gunakan selfie dan GPS untuk absen masuk.
                            </p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('employee.attendances.checkin') }}" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="latitude" id="checkin_latitude">
                        <input type="hidden" name="longitude" id="checkin_longitude">

                        <div class="mb-5">
                            <label class="block mb-2 text-sm font-bold text-gray-700 dark:text-gray-200">
                                Selfie Masuk
                            </label>

                            <input type="file"
                                   name="selfie"
                                   accept="image/*"
                                   capture="user"
                                   class="w-full rounded-xl border-gray-300 dark:bg-gray-900 dark:text-gray-200 focus:border-blue-500 focus:ring-blue-500"
                                   required>

                            @error('selfie')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <button type="submit"
                                class="w-full px-5 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold shadow-lg shadow-blue-500/30 hover:from-blue-700 hover:to-indigo-700 hover:-translate-y-1 transition duration-200">
                            Absen Masuk
                        </button>
                    </form>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 animate-fade-up">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-14 h-14 rounded-2xl bg-green-50 dark:bg-green-900/30 flex items-center justify-center">
                            <svg class="w-7 h-7 text-green-600 dark:text-green-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-lg font-extrabold text-gray-900 dark:text-gray-100">
                                Absen Pulang
                            </h3>

                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Lakukan setelah selesai bekerja.
                            </p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('employee.attendances.checkout') }}" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="latitude" id="checkout_latitude">
                        <input type="hidden" name="longitude" id="checkout_longitude">

                        <div class="mb-5">
                            <label class="block mb-2 text-sm font-bold text-gray-700 dark:text-gray-200">
                                Selfie Pulang
                            </label>

                            <input type="file"
                                   name="selfie"
                                   accept="image/*"
                                   capture="user"
                                   class="w-full rounded-xl border-gray-300 dark:bg-gray-900 dark:text-gray-200 focus:border-green-500 focus:ring-green-500"
                                   required>

                            @error('selfie')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <button type="submit"
                                class="w-full px-5 py-3 rounded-xl bg-gradient-to-r from-green-600 to-emerald-600 text-white font-bold shadow-lg shadow-green-500/30 hover:from-green-700 hover:to-emerald-700 hover:-translate-y-1 transition duration-200">
                            Absen Pulang
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-6 bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 animate-fade-up">
                <h3 class="text-lg font-extrabold text-gray-900 dark:text-gray-100">
                    Status GPS
                </h3>

                <p id="gps_status" class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                    Mengambil lokasi GPS...
                </p>

                <p id="gps_coordinate" class="mt-2 text-xs text-gray-500 dark:text-gray-400"></p>
            </div>

        </div>
    </div>

    <script>
        function setLocation(position) {
            const latitude = position.coords.latitude;
            const longitude = position.coords.longitude;

            document.getElementById('checkin_latitude').value = latitude;
            document.getElementById('checkin_longitude').value = longitude;

            document.getElementById('checkout_latitude').value = latitude;
            document.getElementById('checkout_longitude').value = longitude;

            document.getElementById('gps_status').innerText = 'GPS berhasil membaca lokasi.';
            document.getElementById('gps_coordinate').innerText = latitude + ', ' + longitude;
        }

        function locationError() {
            document.getElementById('gps_status').innerText = 'Gagal mengambil lokasi. Pastikan GPS aktif dan izinkan akses lokasi.';
            document.getElementById('gps_coordinate').innerText = '';
        }

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(setLocation, locationError);
        } else {
            document.getElementById('gps_status').innerText = 'Browser tidak mendukung GPS.';
        }
    </script>
</x-app-layout>