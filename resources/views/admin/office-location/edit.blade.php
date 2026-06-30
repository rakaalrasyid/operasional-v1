<x-app-layout>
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

    .animate-fade-up {
        animation: fadeUp 0.55s ease-out both;
    }
</style>

<x-slot name="header">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="font-extrabold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
                Lokasi Kantor
            </h2>

            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Atur titik lokasi kantor dan radius absensi karyawan.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}"
           class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800 transition">
            Dashboard
        </a>
    </div>
</x-slot>

<div class="py-6 bg-slate-100 dark:bg-slate-950 min-h-screen">
    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 px-4">

        @if (session('success'))
            <div class="mb-5 p-4 rounded-2xl bg-green-50 text-green-700 border border-green-200 shadow-sm animate-fade-up">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 p-4 rounded-2xl bg-red-50 text-red-700 border border-red-200 shadow-sm animate-fade-up">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 p-4 rounded-2xl bg-red-50 text-red-700 border border-red-200 shadow-sm animate-fade-up">
                <p class="font-bold mb-2">
                    Ada data yang belum sesuai:
                </p>

                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>
                            {{ $error }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 animate-fade-up">
            <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
                <div class="p-6 border-b border-slate-100 dark:border-slate-700">
                    <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                        Pengaturan Lokasi Kantor
                    </h3>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Masukkan latitude, longitude, dan radius untuk menentukan area absensi.
                    </p>
                </div>

                <form method="POST"
                      action="{{ route('admin.office-location.update') }}"
                      class="p-6 space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                            Nama Lokasi
                        </label>

                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name', $officeLocation->name) }}"
                               placeholder="Contoh: Kantor Utama"
                               class="w-full rounded-2xl border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="latitude" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                                Latitude
                            </label>

                            <input type="text"
                                   id="latitude"
                                   name="latitude"
                                   value="{{ old('latitude', $officeLocation->latitude) }}"
                                   placeholder="Contoh: -5.397140"
                                   class="w-full rounded-2xl border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label for="longitude" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                                Longitude
                            </label>

                            <input type="text"
                                   id="longitude"
                                   name="longitude"
                                   value="{{ old('longitude', $officeLocation->longitude) }}"
                                   placeholder="Contoh: 105.266789"
                                   class="w-full rounded-2xl border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                        </div>
                    </div>

                    <div>
                        <label for="radius" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                            Radius Absensi
                        </label>

                        <div class="flex gap-3">
                            <input type="number"
                                   id="radius"
                                   name="radius"
                                   value="{{ old('radius', $officeLocation->radius) }}"
                                   min="1"
                                   placeholder="Contoh: 100"
                                   class="w-full rounded-2xl border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">

                            <div class="inline-flex items-center justify-center px-5 rounded-2xl bg-slate-100 dark:bg-slate-900 text-slate-700 dark:text-slate-300 font-bold">
                                Meter
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <button type="button"
                                onclick="getCurrentLocation()"
                                class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-800 transition">
                            Ambil Lokasi Saat Ini
                        </button>

                        <button type="submit"
                                class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-blue-600 text-white text-sm font-bold hover:bg-blue-700 transition">
                            Simpan Lokasi
                        </button>
                    </div>
                </form>
            </div>

            <div class="space-y-6">
                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 p-6">
                    <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                        Lokasi Saat Ini
                    </h3>

                    <div class="mt-5 space-y-4">
                        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900">
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Nama
                            </p>

                            <p class="mt-1 font-extrabold text-slate-900 dark:text-white">
                                {{ $officeLocation->name }}
                            </p>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900">
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Latitude
                            </p>

                            <p class="mt-1 font-extrabold text-slate-900 dark:text-white">
                                {{ $officeLocation->latitude }}
                            </p>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900">
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Longitude
                            </p>

                            <p class="mt-1 font-extrabold text-slate-900 dark:text-white">
                                {{ $officeLocation->longitude }}
                            </p>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900">
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Radius
                            </p>

                            <p class="mt-1 font-extrabold text-slate-900 dark:text-white">
                                {{ $officeLocation->radius }} meter
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-blue-50 dark:bg-blue-900/20 rounded-3xl border border-blue-100 dark:border-blue-900/40 p-6">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center text-xl">
                            📍
                        </div>

                        <div>
                            <h3 class="font-extrabold text-blue-900 dark:text-blue-100">
                                Catatan
                            </h3>

                            <p class="mt-1 text-sm text-blue-700 dark:text-blue-200 leading-relaxed">
                                Lokasi ini digunakan sebagai pusat radius absensi. Jika karyawan berada di luar radius, absensi akan ditolak.
                            </p>
                        </div>
                    </div>
                </div>

                <div id="locationStatus"
                     class="hidden p-4 rounded-2xl text-sm font-semibold">
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    function getCurrentLocation() {
        const statusBox = document.getElementById('locationStatus');

        statusBox.classList.remove('hidden');
        statusBox.className = 'p-4 rounded-2xl bg-slate-100 text-slate-700 text-sm font-semibold';
        statusBox.textContent = 'Mengambil lokasi...';

        if (!navigator.geolocation) {
            statusBox.className = 'p-4 rounded-2xl bg-red-50 text-red-700 border border-red-200 text-sm font-semibold';
            statusBox.textContent = 'Browser tidak mendukung fitur lokasi.';
            return;
        }

        navigator.geolocation.getCurrentPosition(
            function (position) {
                document.getElementById('latitude').value = position.coords.latitude;
                document.getElementById('longitude').value = position.coords.longitude;

                statusBox.className = 'p-4 rounded-2xl bg-green-50 text-green-700 border border-green-200 text-sm font-semibold';
                statusBox.textContent = 'Lokasi berhasil diambil. Silakan klik Simpan Lokasi.';
            },
            function () {
                statusBox.className = 'p-4 rounded-2xl bg-red-50 text-red-700 border border-red-200 text-sm font-semibold';
                statusBox.textContent = 'Gagal mengambil lokasi. Izinkan akses lokasi pada browser.';
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            }
        );
    }
</script>
```

</x-app-layout>