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
                Absensi Karyawan
            </h2>

            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Pantau absensi masuk dan pulang karyawan berdasarkan nama, status, dan tanggal.
            </p>
        </div>

        <a href="{{ route('manager.dashboard') }}"
           class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800 transition">
            Dashboard
        </a>
    </div>
</x-slot>

<div class="py-6 bg-slate-100 dark:bg-slate-950 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 px-4">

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

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 animate-fade-up">
            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Total Absensi
                </p>

                <h3 class="mt-2 text-4xl font-extrabold text-slate-900 dark:text-white">
                    {{ $totalAttendances }}
                </h3>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Absensi Hari Ini
                </p>

                <h3 class="mt-2 text-4xl font-extrabold text-blue-600">
                    {{ $todayAttendances }}
                </h3>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Masuk Hari Ini
                </p>

                <h3 class="mt-2 text-4xl font-extrabold text-green-600">
                    {{ $todayCheckIn }}
                </h3>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Pulang Hari Ini
                </p>

                <h3 class="mt-2 text-4xl font-extrabold text-purple-600">
                    {{ $todayCheckOut }}
                </h3>
            </div>
        </div>

        <div class="mt-6 bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 p-6 animate-fade-up">
            <form method="GET" action="{{ route('manager.attendances.index') }}">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div class="md:col-span-2">
                        <label for="search" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                            Cari Karyawan
                        </label>

                        <input type="text"
                               id="search"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Cari nama atau email karyawan..."
                               class="w-full rounded-2xl border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="employee_id" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                            Karyawan
                        </label>

                        <select id="employee_id"
                                name="employee_id"
                                class="w-full rounded-2xl border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Semua Karyawan</option>

                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}" {{ (string) $employeeId === (string) $employee->id ? 'selected' : '' }}>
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
                                class="w-full rounded-2xl border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Semua Status</option>

                            <option value="masuk" {{ $status === 'masuk' ? 'selected' : '' }}>
                                Sudah Masuk
                            </option>

                            <option value="pulang" {{ $status === 'pulang' ? 'selected' : '' }}>
                                Sudah Pulang
                            </option>

                            <option value="lengkap" {{ $status === 'lengkap' ? 'selected' : '' }}>
                                Lengkap
                            </option>

                            <option value="belum_lengkap" {{ $status === 'belum_lengkap' ? 'selected' : '' }}>
                                Belum Lengkap
                            </option>
                        </select>
                    </div>

                    <div>
                        <label for="date_from" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                            Dari Tanggal
                        </label>

                        <input type="date"
                               id="date_from"
                               name="date_from"
                               value="{{ $dateFrom }}"
                               class="w-full rounded-2xl border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div>
                        <label for="date_to" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                            Sampai Tanggal
                        </label>

                        <input type="date"
                               id="date_to"
                               name="date_to"
                               value="{{ $dateTo }}"
                               class="w-full rounded-2xl border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div class="md:col-span-4 flex flex-col sm:flex-row gap-3 sm:justify-end sm:items-end">
                        <button type="submit"
                                class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-blue-600 text-white text-sm font-bold hover:bg-blue-700 transition">
                            Filter
                        </button>

                        <a href="{{ route('manager.attendances.index') }}"
                           class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-slate-200 text-slate-700 text-sm font-bold hover:bg-slate-300 transition">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <div class="mt-6 bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden animate-fade-up">
            <div class="p-6 border-b border-slate-100 dark:border-slate-700 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                        Daftar Absensi
                    </h3>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Menampilkan {{ $attendances->total() }} data berdasarkan filter saat ini.
                    </p>
                </div>

                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-green-100 text-green-700 text-sm font-bold">
                    <span class="w-2 h-2 rounded-full bg-green-500"></span>
                    Monitoring Absensi
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-700">
                    <thead class="bg-slate-50 dark:bg-slate-900">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Karyawan
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Tanggal
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Jam Masuk
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Jam Pulang
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Lokasi
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Foto
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Status
                            </th>
                        </tr>
                    </thead>

                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-slate-100 dark:divide-slate-700">
                        @forelse ($attendances as $attendance)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-900 transition">
                                <td class="px-6 py-5 whitespace-nowrap align-top">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-extrabold">
                                            {{ $attendance->employee ? strtoupper(substr($attendance->employee->name, 0, 1)) : '?' }}
                                        </div>

                                        <div>
                                            <p class="font-extrabold text-slate-900 dark:text-white">
                                                {{ $attendance->employee->name ?? '-' }}
                                            </p>

                                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                                {{ $attendance->employee->email ?? '-' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-5 whitespace-nowrap align-top text-sm font-bold text-slate-700 dark:text-slate-300">
                                    {{ $attendance->attendance_date ? \Carbon\Carbon::parse($attendance->attendance_date)->format('d-m-Y') : '-' }}
                                </td>

                                <td class="px-6 py-5 whitespace-nowrap align-top">
                                    @if ($attendance->check_in_time)
                                        <span class="font-bold text-green-600">
                                            {{ $attendance->check_in_time }}
                                        </span>
                                    @else
                                        <span class="text-slate-400">
                                            -
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-5 whitespace-nowrap align-top">
                                    @if ($attendance->check_out_time)
                                        <span class="font-bold text-blue-600">
                                            {{ $attendance->check_out_time }}
                                        </span>
                                    @else
                                        <span class="text-slate-400">
                                            Belum pulang
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-5 align-top min-w-[230px]">
                                    <div class="space-y-2 text-xs text-slate-600 dark:text-slate-300">
                                        <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-900">
                                            <p class="font-extrabold text-slate-700 dark:text-slate-200">
                                                Masuk
                                            </p>

                                            <p>
                                                Lat: {{ $attendance->check_in_latitude ?? '-' }}
                                            </p>

                                            <p>
                                                Long: {{ $attendance->check_in_longitude ?? '-' }}
                                            </p>
                                        </div>

                                        <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-900">
                                            <p class="font-extrabold text-slate-700 dark:text-slate-200">
                                                Pulang
                                            </p>

                                            <p>
                                                Lat: {{ $attendance->check_out_latitude ?? '-' }}
                                            </p>

                                            <p>
                                                Long: {{ $attendance->check_out_longitude ?? '-' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-5 align-top min-w-[190px]">
                                    <div class="flex flex-col gap-2">
                                        @if ($attendance->check_in_selfie)
                                            <a href="{{ route('manager.attendances.photo', [$attendance, 'masuk']) }}"
                                               target="_blank"
                                               class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-green-100 text-green-700 text-xs font-bold hover:bg-green-200 transition">
                                                Foto Masuk
                                            </a>
                                        @else
                                            <span class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-100 text-slate-500 text-xs font-bold">
                                                Foto Masuk -
                                            </span>
                                        @endif

                                        @if ($attendance->check_out_selfie)
                                            <a href="{{ route('manager.attendances.photo', [$attendance, 'pulang']) }}"
                                               target="_blank"
                                               class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-100 text-blue-700 text-xs font-bold hover:bg-blue-200 transition">
                                                Foto Pulang
                                            </a>
                                        @else
                                            <span class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-100 text-slate-500 text-xs font-bold">
                                                Foto Pulang -
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <td class="px-6 py-5 whitespace-nowrap align-top">
                                    @if ($attendance->check_in_time && $attendance->check_out_time)
                                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                                            Lengkap
                                        </span>
                                    @elseif ($attendance->check_in_time && !$attendance->check_out_time)
                                        <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-bold">
                                            Belum Pulang
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                                            Belum Masuk
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="mx-auto w-16 h-16 rounded-3xl bg-green-50 dark:bg-green-900/30 flex items-center justify-center mb-4">
                                        <span class="text-3xl">📍</span>
                                    </div>

                                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                                        Data absensi tidak ditemukan
                                    </h3>

                                    <p class="mt-2 text-slate-500 dark:text-slate-400">
                                        Coba ubah kata kunci pencarian, filter karyawan, status, atau tanggal.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-6 border-t border-slate-100 dark:border-slate-700">
                {{ $attendances->links() }}
            </div>
        </div>

    </div>
</div>
```

</x-app-layout>