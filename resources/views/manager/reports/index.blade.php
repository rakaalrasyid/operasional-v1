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
                Report Karyawan
            </h2>

            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Pantau laporan kerja karyawan berdasarkan nama, isi report, dan tanggal pengiriman.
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
                    Total Report
                </p>

                <h3 class="mt-2 text-4xl font-extrabold text-slate-900 dark:text-white">
                    {{ $totalReports }}
                </h3>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Report Hari Ini
                </p>

                <h3 class="mt-2 text-4xl font-extrabold text-blue-600">
                    {{ $todayReports }}
                </h3>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Total Foto
                </p>

                <h3 class="mt-2 text-4xl font-extrabold text-green-600">
                    {{ $totalPhotos }}
                </h3>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Karyawan Melapor
                </p>

                <h3 class="mt-2 text-4xl font-extrabold text-purple-600">
                    {{ $totalEmployeesWithReports }}
                </h3>
            </div>
        </div>

        <div class="mt-6 bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 p-6 animate-fade-up">
            <form method="GET" action="{{ route('manager.reports.index') }}">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div class="md:col-span-2">
                        <label for="search" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                            Cari Report
                        </label>

                        <input type="text"
                               id="search"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Cari deskripsi, nama, atau email karyawan..."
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
                        <label for="date_from" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                            Dari Tanggal
                        </label>

                        <input type="date"
                               id="date_from"
                               name="date_from"
                               value="{{ $dateFrom }}"
                               class="w-full rounded-2xl border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                    </div>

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
                </div>

                <div class="mt-5 flex flex-col sm:flex-row gap-3 sm:justify-end">
                    <button type="submit"
                            class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-blue-600 text-white text-sm font-bold hover:bg-blue-700 transition">
                        Filter
                    </button>

                    <a href="{{ route('manager.reports.index') }}"
                       class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-slate-200 text-slate-700 text-sm font-bold hover:bg-slate-300 transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <div class="mt-6 bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden animate-fade-up">
            <div class="p-6 border-b border-slate-100 dark:border-slate-700 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                        Daftar Report Kerja
                    </h3>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Menampilkan {{ $reports->total() }} data berdasarkan filter saat ini.
                    </p>
                </div>

                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-bold">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    Report Karyawan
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
                                Deskripsi Report
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Foto
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Tanggal Kirim
                            </th>

                            <th class="px-6 py-4 text-right text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-slate-100 dark:divide-slate-700">
                        @forelse ($reports as $report)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-900 transition">
                                <td class="px-6 py-5 whitespace-nowrap align-top">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-extrabold">
                                            {{ $report->employee ? strtoupper(substr($report->employee->name, 0, 1)) : '?' }}
                                        </div>

                                        <div>
                                            <p class="font-extrabold text-slate-900 dark:text-white">
                                                {{ $report->employee->name ?? '-' }}
                                            </p>

                                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                                {{ $report->employee->email ?? '-' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-5 align-top min-w-[320px]">
                                    <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">
                                        {{ $report->description }}
                                    </p>
                                </td>

                                <td class="px-6 py-5 align-top min-w-[260px]">
                                    @if ($report->photos->count() > 0)
                                        <div class="flex flex-wrap gap-3">
                                            @foreach ($report->photos as $photo)
                                                <div class="w-20">
                                                    <a href="{{ route('manager.reports.photo-item', $photo) }}"
                                                       target="_blank"
                                                       class="block group">
                                                        <img src="{{ route('manager.reports.photo-item', $photo) }}"
                                                             alt="Foto report"
                                                             class="w-20 h-20 rounded-2xl object-cover border border-slate-200 dark:border-slate-700 group-hover:scale-105 transition">
                                                    </a>

                                                    <a href="{{ route('manager.reports.photo-item-download', $photo) }}"
                                                       class="mt-2 block text-center text-xs font-bold text-blue-600 hover:text-blue-700">
                                                        Download
                                                    </a>
                                                </div>
                                            @endforeach
                                        </div>
                                    @elseif ($report->photo)
                                        <div class="w-20">
                                            <a href="{{ route('manager.reports.photo', $report) }}"
                                               target="_blank"
                                               class="block group">
                                                <img src="{{ route('manager.reports.photo', $report) }}"
                                                     alt="Foto report"
                                                     class="w-20 h-20 rounded-2xl object-cover border border-slate-200 dark:border-slate-700 group-hover:scale-105 transition">
                                            </a>

                                            <a href="{{ route('manager.reports.photo-download', $report) }}"
                                               class="mt-2 block text-center text-xs font-bold text-blue-600 hover:text-blue-700">
                                                Download
                                            </a>
                                        </div>
                                    @else
                                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-bold">
                                            Tidak ada foto
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-5 whitespace-nowrap align-top text-sm font-bold text-slate-700 dark:text-slate-300">
                                    {{ $report->created_at ? $report->created_at->format('d-m-Y H:i') : '-' }}
                                </td>

                                <td class="px-6 py-5 whitespace-nowrap align-top text-right">
                                    <form method="POST"
                                          action="{{ route('manager.reports.destroy', $report) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus report ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-red-100 text-red-700 text-sm font-bold hover:bg-red-200 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="mx-auto w-16 h-16 rounded-3xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center mb-4">
                                        <span class="text-3xl">📝</span>
                                    </div>

                                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                                        Data report tidak ditemukan
                                    </h3>

                                    <p class="mt-2 text-slate-500 dark:text-slate-400">
                                        Coba ubah kata kunci pencarian, filter karyawan, atau filter tanggal.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-6 border-t border-slate-100 dark:border-slate-700">
                {{ $reports->links() }}
            </div>
        </div>

    </div>
</div>
```

</x-app-layout>