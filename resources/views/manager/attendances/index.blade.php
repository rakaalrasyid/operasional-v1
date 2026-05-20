<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Absensi Karyawan
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="mb-4">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                        Data Absensi Karyawan
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Menampilkan absensi masuk dan pulang karyawan.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="border-b dark:border-gray-700 text-left">
                                <th class="p-3 text-gray-700 dark:text-gray-200">No</th>
                                <th class="p-3 text-gray-700 dark:text-gray-200">Nama Karyawan</th>
                                <th class="p-3 text-gray-700 dark:text-gray-200">Tanggal</th>
                                <th class="p-3 text-gray-700 dark:text-gray-200">Jam Masuk</th>
                                <th class="p-3 text-gray-700 dark:text-gray-200">Foto Masuk</th>
                                <th class="p-3 text-gray-700 dark:text-gray-200">Lokasi Masuk</th>
                                <th class="p-3 text-gray-700 dark:text-gray-200">Jam Pulang</th>
                                <th class="p-3 text-gray-700 dark:text-gray-200">Foto Pulang</th>
                                <th class="p-3 text-gray-700 dark:text-gray-200">Lokasi Pulang</th>
                                <th class="p-3 text-gray-700 dark:text-gray-200">Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($attendances as $attendance)
                                <tr class="border-b dark:border-gray-700 align-top">
                                    <td class="p-3 text-gray-700 dark:text-gray-300">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="p-3 text-gray-700 dark:text-gray-300">
                                        {{ $attendance->employee ? $attendance->employee->name : '-' }}
                                    </td>

                                    <td class="p-3 text-gray-700 dark:text-gray-300">
                                        {{ $attendance->attendance_date ? \Carbon\Carbon::parse($attendance->attendance_date)->format('d-m-Y') : '-' }}
                                    </td>

                                    <td class="p-3 text-gray-700 dark:text-gray-300">
                                        {{ $attendance->check_in_time ?? '-' }}
                                    </td>

                                    <td class="p-3">
                                        @if ($attendance->check_in_selfie)
                                            <a href="{{ route('manager.attendances.photo', [$attendance->id, 'masuk']) }}" target="_blank">
                                                <img src="{{ route('manager.attendances.photo', [$attendance->id, 'masuk']) }}"
                                                     alt="Selfie Masuk"
                                                     class="w-20 h-20 object-cover rounded-lg border hover:opacity-80 cursor-pointer">
                                            </a>

                                            <div class="mt-2">
                                                <a href="{{ route('manager.attendances.photo', [$attendance->id, 'masuk']) }}"
                                                   target="_blank"
                                                   class="text-sm text-blue-600 hover:underline">
                                                    Lihat Foto
                                                </a>
                                            </div>
                                        @else
                                            <span class="text-gray-500 dark:text-gray-400">-</span>
                                        @endif
                                    </td>

                                    <td class="p-3 text-gray-700 dark:text-gray-300">
                                        @if ($attendance->check_in_latitude && $attendance->check_in_longitude)
                                            <a href="https://www.google.com/maps?q={{ $attendance->check_in_latitude }},{{ $attendance->check_in_longitude }}"
                                               target="_blank"
                                               class="text-blue-600 hover:underline">
                                                Lihat Lokasi
                                            </a>

                                            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                {{ $attendance->check_in_latitude }},
                                                {{ $attendance->check_in_longitude }}
                                            </div>
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td class="p-3 text-gray-700 dark:text-gray-300">
                                        {{ $attendance->check_out_time ?? '-' }}
                                    </td>

                                    <td class="p-3">
                                        @if ($attendance->check_out_selfie)
                                            <a href="{{ route('manager.attendances.photo', [$attendance->id, 'pulang']) }}" target="_blank">
                                                <img src="{{ route('manager.attendances.photo', [$attendance->id, 'pulang']) }}"
                                                     alt="Selfie Pulang"
                                                     class="w-20 h-20 object-cover rounded-lg border hover:opacity-80 cursor-pointer">
                                            </a>

                                            <div class="mt-2">
                                                <a href="{{ route('manager.attendances.photo', [$attendance->id, 'pulang']) }}"
                                                   target="_blank"
                                                   class="text-sm text-blue-600 hover:underline">
                                                    Lihat Foto
                                                </a>
                                            </div>
                                        @else
                                            <span class="text-gray-500 dark:text-gray-400">-</span>
                                        @endif
                                    </td>

                                    <td class="p-3 text-gray-700 dark:text-gray-300">
                                        @if ($attendance->check_out_latitude && $attendance->check_out_longitude)
                                            <a href="https://www.google.com/maps?q={{ $attendance->check_out_latitude }},{{ $attendance->check_out_longitude }}"
                                               target="_blank"
                                               class="text-blue-600 hover:underline">
                                                Lihat Lokasi
                                            </a>

                                            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                {{ $attendance->check_out_latitude }},
                                                {{ $attendance->check_out_longitude }}
                                            </div>
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td class="p-3">
                                        @if ($attendance->status === 'pulang')
                                            <span class="px-3 py-1 text-sm rounded-full bg-green-100 text-green-700">
                                                Pulang
                                            </span>
                                        @elseif ($attendance->status === 'masuk')
                                            <span class="px-3 py-1 text-sm rounded-full bg-yellow-100 text-yellow-700">
                                                Masuk
                                            </span>
                                        @else
                                            <span class="px-3 py-1 text-sm rounded-full bg-gray-100 text-gray-700">
                                                {{ $attendance->status ?? 'belum_absen' }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="p-4 text-center text-gray-500 dark:text-gray-400">
                                        Belum ada data absensi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>