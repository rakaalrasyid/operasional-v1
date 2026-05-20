<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-100">
                    Data Karyawan
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Lihat dan hapus akun karyawan.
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

            @if (session('error'))
                <div class="mb-5 p-4 bg-red-100 text-red-700 rounded-2xl border border-red-200">
                    {{ session('error') }}
                </div>
            @endif

            <div class="mb-6 rounded-3xl bg-gradient-to-br from-blue-600 via-indigo-700 to-slate-950 p-8 text-white shadow-xl animate-fade-up">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                    <div>
                        <p class="text-sm text-blue-100">OPERASIONAL V1</p>
                        <h1 class="mt-2 text-3xl font-extrabold">Data Karyawan</h1>
                        <p class="mt-3 text-blue-100">Kelola akun karyawan yang terdaftar.</p>
                    </div>

                    <div class="rounded-2xl bg-white/10 border border-white/10 p-5 min-w-[160px]">
                        <p class="text-sm text-blue-100">Total Karyawan</p>
                        <h3 class="mt-2 text-4xl font-extrabold">{{ $employees->count() }}</h3>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">Daftar Karyawan</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Akun yang dihapus tidak bisa login lagi.</p>
                </div>

                <div class="space-y-4">
                    @forelse ($employees as $employee)
                        <div class="rounded-2xl border border-gray-100 dark:border-gray-700 p-5 hover:bg-gray-50 dark:hover:bg-gray-900 transition">
                            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                                <div class="flex items-center gap-4 min-w-0">
                                    <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center shrink-0">
                                        <span class="font-bold text-blue-600 dark:text-blue-300">
                                            {{ strtoupper(substr($employee->name, 0, 1)) }}
                                        </span>
                                    </div>

                                    <div class="min-w-0">
                                        <h4 class="font-bold text-gray-900 dark:text-gray-100 truncate">
                                            {{ $employee->name }}
                                        </h4>

                                        <p class="text-sm text-gray-500 dark:text-gray-400 truncate">
                                            {{ $employee->email }}
                                        </p>

                                        <div class="mt-3 flex flex-wrap gap-2">
                                            <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">
                                                {{ $employee->role }}
                                            </span>

                                            <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-xs font-semibold">
                                                {{ $employee->created_at->format('d-m-Y H:i') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <form method="POST"
                                      action="{{ route('manager.employees.destroy', $employee->id) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus akun karyawan ini? Semua report dan absensi karyawan ini juga akan dihapus.');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="w-full lg:w-auto px-4 py-2 rounded-xl bg-red-600 text-white text-sm font-bold hover:bg-red-700 transition">
                                        Hapus Akun
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-gray-300 dark:border-gray-700 p-10 text-center">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                                Belum ada karyawan
                            </h3>
                            <p class="mt-2 text-gray-500 dark:text-gray-400">
                                Data karyawan akan muncul di sini.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
