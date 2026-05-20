<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-100">
                    Lokasi Kantor
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Atur titik lokasi dan radius absensi karyawan.
                </p>
            </div>

            <a href="{{ route('manager.dashboard') }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition">
                Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 px-4">

            @if (session('success'))
                <div class="mb-5 p-4 bg-green-100 text-green-700 rounded-2xl border border-green-200">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-6 rounded-3xl bg-gradient-to-br from-blue-600 via-indigo-700 to-slate-950 p-8 text-white shadow-xl animate-fade-up relative overflow-hidden">
                <div class="absolute -top-24 -right-24 w-72 h-72 bg-cyan-400 rounded-full blur-3xl opacity-30 animate-float-soft"></div>
                <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-indigo-400 rounded-full blur-3xl opacity-30 animate-float-soft"></div>

                <div class="relative grid grid-cols-1 lg:grid-cols-2 gap-6 items-center">
                    <div>
                        <p class="text-sm text-blue-100">
                            OPERASIONAL V1
                        </p>

                        <h1 class="mt-2 text-3xl font-extrabold">
                            Pengaturan Lokasi Absensi
                        </h1>

                        <p class="mt-3 text-blue-100 max-w-2xl">
                            Lokasi ini menjadi titik pusat absensi. Karyawan hanya bisa absen jika berada dalam radius yang ditentukan.
                        </p>
                    </div>

                    <div class="rounded-2xl bg-white/10 border border-white/10 p-5">
                        <p class="text-sm text-blue-100">
                            Radius Saat Ini
                        </p>

                        <h3 class="mt-2 text-4xl font-extrabold">
                            {{ $officeLocation->radius }} m
                        </h3>

                        <p class="mt-2 text-sm text-blue-100">
                            {{ $officeLocation->name }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 sm:p-8">
                    <div class="mb-6">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                            Form Lokasi Kantor
                        </h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Isi nama lokasi, latitude, longitude, dan radius absensi.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('manager.office-location.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-5">
                            <label class="block mb-2 text-sm font-bold text-gray-700 dark:text-gray-200">
                                Nama Lokasi
                            </label>

                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $officeLocation->name) }}"
                                   class="w-full rounded-2xl border-gray-300 dark:bg-gray-900 dark:text-gray-200 focus:border-blue-500 focus:ring-blue-500"
                                   placeholder="Contoh: Kantor Utama"
                                   required>

                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block mb-2 text-sm font-bold text-gray-700 dark:text-gray-200">
                                    Latitude
                                </label>

                                <input type="text"
                                       id="latitude"
                                       name="latitude"
                                       value="{{ old('latitude', $officeLocation->latitude) }}"
                                       class="w-full rounded-2xl border-gray-300 dark:bg-gray-900 dark:text-gray-200 focus:border-blue-500 focus:ring-blue-500"
                                       placeholder="Contoh: -5.397140"
                                       required>

                                @error('latitude')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block mb-2 text-sm font-bold text-gray-700 dark:text-gray-200">
                                    Longitude
                                </label>

                                <input type="text"
                                       id="longitude"
                                       name="longitude"
                                       value="{{ old('longitude', $officeLocation->longitude) }}"
                                       class="w-full rounded-2xl border-gray-300 dark:bg-gray-900 dark:text-gray-200 focus:border-blue-500 focus:ring-blue-500"
                                       placeholder="Contoh: 105.266789"
                                       required>

                                @error('longitude')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-5">
                            <label class="block mb-2 text-sm font-bold text-gray-700 dark:text-gray-200">
                                Radius Absensi / Meter
                            </label>

                            <input type="number"
                                   name="radius"
                                   value="{{ old('radius', $officeLocation->radius) }}"
                                   class="w-full rounded-2xl border-gray-300 dark:bg-gray-900 dark:text-gray-200 focus:border-blue-500 focus:ring-blue-500"
                                   min="1"
                                   placeholder="Contoh: 100"
                                   required>

                            @error('radius')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror

                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                Contoh: 100 berarti karyawan hanya bisa absen dalam jarak 100 meter dari titik kantor.
                            </p>
                        </div>

                        <div class="mt-6 flex flex-col sm:flex-row gap-3">
                            <button type="submit"
                                    class="inline-flex justify-center px-6 py-3 rounded-xl bg-blue-600 text-white font-bold hover:bg-blue-700 transition">
                                Simpan Lokasi
                            </button>

                            <button type="button"
                                    onclick="ambilLokasiSaya()"
                                    class="inline-flex justify-center px-6 py-3 rounded-xl bg-gray-900 text-white font-bold hover:bg-gray-800 transition">
                                Gunakan Lokasi Saya
                            </button>
                        </div>
                    </form>
                </div>

                <div class="space-y-6">
                    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                            Lokasi Saat Ini
                        </h3>

                        <div class="mt-4 rounded-2xl bg-gray-50 dark:bg-gray-900 p-4">
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Nama Lokasi
                            </p>
                            <p class="mt-1 font-bold text-gray-900 dark:text-gray-100">
                                {{ $officeLocation->name }}
                            </p>
                        </div>

                        <div class="mt-3 rounded-2xl bg-gray-50 dark:bg-gray-900 p-4">
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Koordinat
                            </p>
                            <p class="mt-1 text-sm font-semibold text-gray-900 dark:text-gray-100 break-words">
                                {{ $officeLocation->latitude }}, {{ $officeLocation->longitude }}
                            </p>
                        </div>

                        <a href="https://www.google.com/maps?q={{ $officeLocation->latitude }},{{ $officeLocation->longitude }}"
                           target="_blank"
                           class="mt-4 inline-flex w-full justify-center px-4 py-3 rounded-xl bg-green-600 text-white text-sm font-bold hover:bg-green-700 transition">
                            Lihat di Google Maps
                        </a>
                    </div>

                    <div class="bg-blue-50 dark:bg-blue-900/30 rounded-3xl border border-blue-100 dark:border-blue-800 p-6">
                        <h3 class="font-bold text-blue-800 dark:text-blue-200">
                            Tips Mengatur Lokasi
                        </h3>

                        <ul class="mt-3 space-y-2 text-sm text-blue-700 dark:text-blue-200">
                            <li>1. Buka Google Maps.</li>
                            <li>2. Pilih titik kantor.</li>
                            <li>3. Salin latitude dan longitude.</li>
                            <li>4. Atur radius sesuai kebutuhan.</li>
                        </ul>
                    </div>

                    <div id="gps-message" class="hidden rounded-3xl border p-4 text-sm"></div>
                </div>
            </div>

        </div>
    </div>

    <script>
        function ambilLokasiSaya() {
            const message = document.getElementById('gps-message');

            message.className = 'rounded-3xl border p-4 text-sm bg-blue-50 text-blue-700 border-blue-200';
            message.innerText = 'Mengambil lokasi dari browser...';

            if (!navigator.geolocation) {
                message.className = 'rounded-3xl border p-4 text-sm bg-red-50 text-red-700 border-red-200';
                message.innerText = 'Browser tidak mendukung GPS.';
                return;
            }

            navigator.geolocation.getCurrentPosition(
                function (position) {
                    document.getElementById('latitude').value = position.coords.latitude;
                    document.getElementById('longitude').value = position.coords.longitude;

                    message.className = 'rounded-3xl border p-4 text-sm bg-green-50 text-green-700 border-green-200';
                    message.innerText = 'Lokasi berhasil diambil. Klik Simpan Lokasi untuk menyimpan.';
                },
                function () {
                    message.className = 'rounded-3xl border p-4 text-sm bg-red-50 text-red-700 border-red-200';
                    message.innerText = 'Gagal mengambil lokasi. Pastikan izin lokasi browser aktif.';
                }
            );
        }
    </script>
</x-app-layout>
