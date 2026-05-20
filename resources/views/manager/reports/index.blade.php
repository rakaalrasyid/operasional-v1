<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-100">
                    Report Karyawan
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Lihat, download, dan hapus report kerja karyawan.
                </p>
            </div>

            <a href="{{ route('manager.dashboard') }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition">
                Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 px-4">

            @if (session('success'))
                <div class="mb-5 p-4 bg-green-100 text-green-700 rounded-2xl border border-green-200">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-6 rounded-3xl bg-gradient-to-br from-blue-600 via-indigo-700 to-slate-950 p-8 text-white shadow-xl animate-fade-up">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                    <div>
                        <p class="text-sm text-blue-100">OPERASIONAL V1</p>
                        <h1 class="mt-2 text-3xl font-extrabold">Report Kerja</h1>
                        <p class="mt-3 text-blue-100">
                            Manager dapat melihat, download, dan menghapus report karyawan.
                        </p>
                    </div>

                    <div class="rounded-2xl bg-white/10 border border-white/10 p-5 min-w-[160px]">
                        <p class="text-sm text-blue-100">Total Report</p>
                        <h3 class="mt-2 text-4xl font-extrabold">{{ $reports->count() }}</h3>
                    </div>
                </div>
            </div>

            <div class="space-y-5">
                @forelse ($reports as $report)
                    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 animate-fade-up">

                        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-5">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-2xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center shrink-0">
                                        <span class="font-bold text-blue-600 dark:text-blue-300">
                                            {{ strtoupper(substr($report->employee ? $report->employee->name : 'K', 0, 1)) }}
                                        </span>
                                    </div>

                                    <div class="min-w-0">
                                        <h3 class="font-bold text-gray-900 dark:text-gray-100 truncate">
                                            {{ $report->employee ? $report->employee->name : '-' }}
                                        </h3>

                                        <p class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ $report->created_at->format('d-m-Y H:i') }}
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-5 rounded-2xl bg-gray-50 dark:bg-gray-900 p-4">
                                    <p class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed break-words whitespace-pre-line">
                                        {{ $report->description }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex flex-row lg:flex-col gap-2 shrink-0">
                                <span class="px-3 py-2 rounded-xl bg-green-100 text-green-700 text-xs font-bold text-center">
                                    {{ $report->photos->count() > 0 ? $report->photos->count() : ($report->photo ? 1 : 0) }} Foto
                                </span>

                                <form method="POST"
                                      action="{{ route('manager.reports.destroy', $report->id) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus report ini? Semua foto report juga akan dihapus.');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="px-4 py-2 rounded-xl bg-red-600 text-white text-sm font-bold hover:bg-red-700 transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="mt-6">
                            <h4 class="mb-3 text-sm font-bold text-gray-700 dark:text-gray-200">
                                Foto Report
                            </h4>

                            @if ($report->photos->count() > 0)
                                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                                    @foreach ($report->photos as $photo)
                                        <div class="rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                                            <a href="{{ route('manager.reports.photo-item', $photo->id) }}" target="_blank">
                                                <img src="{{ route('manager.reports.photo-item', $photo->id) }}"
                                                     alt="Foto Report"
                                                     class="w-full h-28 object-cover hover:opacity-80 transition">
                                            </a>

                                            <div class="p-3 flex items-center justify-between gap-2">
                                                <a href="{{ route('manager.reports.photo-item', $photo->id) }}"
                                                   target="_blank"
                                                   class="text-xs font-semibold text-blue-600 hover:underline">
                                                    Lihat
                                                </a>

                                                <a href="{{ route('manager.reports.photo-item-download', $photo->id) }}"
                                                   class="text-xs font-semibold text-green-600 hover:underline">
                                                    Download
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @elseif ($report->photo)
                                <div class="w-40 rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                                    <a href="{{ route('manager.reports.photo', $report->id) }}" target="_blank">
                                        <img src="{{ route('manager.reports.photo', $report->id) }}"
                                             alt="Foto Report"
                                             class="w-full h-32 object-cover hover:opacity-80 transition">
                                    </a>

                                    <div class="p-3 flex items-center justify-between gap-2">
                                        <a href="{{ route('manager.reports.photo', $report->id) }}"
                                           target="_blank"
                                           class="text-xs font-semibold text-blue-600 hover:underline">
                                            Lihat
                                        </a>

                                        <a href="{{ route('manager.reports.photo-download', $report->id) }}"
                                           class="text-xs font-semibold text-green-600 hover:underline">
                                            Download
                                        </a>
                                    </div>
                                </div>
                            @else
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Tidak ada foto.
                                </p>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-dashed border-gray-300 dark:border-gray-700 p-10 text-center">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                            Belum ada report
                        </h3>

                        <p class="mt-2 text-gray-500 dark:text-gray-400">
                            Report yang dikirim karyawan akan tampil di sini.
                        </p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
