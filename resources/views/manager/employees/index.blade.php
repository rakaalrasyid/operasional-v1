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
                Data Karyawan
            </h2>

            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Manager hanya dapat melihat data karyawan. Gunakan pencarian dan filter untuk menemukan data lebih cepat.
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

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 animate-fade-up">
            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Total Karyawan
                </p>

                <h3 class="mt-2 text-4xl font-extrabold text-slate-900 dark:text-white">
                    {{ $totalEmployees }}
                </h3>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Akun Disetujui
                </p>

                <h3 class="mt-2 text-4xl font-extrabold text-green-600">
                    {{ $activeEmployees }}
                </h3>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Menunggu Verifikasi
                </p>

                <h3 class="mt-2 text-4xl font-extrabold text-yellow-500">
                    {{ $pendingEmployees }}
                </h3>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Ditolak
                </p>

                <h3 class="mt-2 text-4xl font-extrabold text-red-500">
                    {{ $rejectedEmployees }}
                </h3>
            </div>
        </div>

        <div class="mt-6 bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 p-6 animate-fade-up">
            <form method="GET" action="{{ route('manager.employees.index') }}">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="md:col-span-2">
                        <label for="search" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                            Cari Karyawan
                        </label>

                        <input type="text"
                               id="search"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Cari nama atau email..."
                               class="w-full rounded-2xl border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                            Status Akun
                        </label>

                        <select id="status"
                                name="status"
                                class="w-full rounded-2xl border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Semua Status</option>

                            <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>
                                Approved
                            </option>

                            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>
                                Rejected
                            </option>
                        </select>
                    </div>

                    <div class="flex items-end gap-2">
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-bold hover:bg-blue-700 transition">
                            Filter
                        </button>

                        <a href="{{ route('manager.employees.index') }}"
                           class="w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-200 text-slate-700 text-sm font-bold hover:bg-slate-300 transition">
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
                        Daftar Karyawan
                    </h3>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Menampilkan {{ $employees->total() }} data berdasarkan filter saat ini.
                    </p>
                </div>

                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-bold">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    Hanya Lihat Data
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
                                Email
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Role
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Status Akun
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Tanggal Dibuat
                            </th>
                        </tr>
                    </thead>

                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-slate-100 dark:divide-slate-700">
                        @forelse ($employees as $employee)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-900 transition">
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-extrabold">
                                            {{ strtoupper(substr($employee->name, 0, 1)) }}
                                        </div>

                                        <div>
                                            <p class="font-extrabold text-slate-900 dark:text-white">
                                                {{ $employee->name }}
                                            </p>

                                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                                ID: {{ $employee->id }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-5 whitespace-nowrap text-sm text-slate-600 dark:text-slate-300">
                                    {{ $employee->email }}
                                </td>

                                <td class="px-6 py-5 whitespace-nowrap">
                                    <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                                        {{ $employee->role }}
                                    </span>
                                </td>

                                <td class="px-6 py-5 whitespace-nowrap">
                                    @if ($employee->account_status === 'approved')
                                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                                            Approved
                                        </span>
                                    @elseif ($employee->account_status === 'pending')
                                        <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-bold">
                                            Pending
                                        </span>
                                    @elseif ($employee->account_status === 'rejected')
                                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-bold">
                                            Rejected
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                                            {{ $employee->account_status ?? 'approved' }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-5 whitespace-nowrap text-sm text-slate-600 dark:text-slate-300">
                                    {{ $employee->created_at ? $employee->created_at->format('d-m-Y H:i') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="mx-auto w-16 h-16 rounded-3xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center mb-4">
                                        <span class="text-3xl">👥</span>
                                    </div>

                                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                                        Data tidak ditemukan
                                    </h3>

                                    <p class="mt-2 text-slate-500 dark:text-slate-400">
                                        Coba ubah kata kunci pencarian atau filter status akun.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-6 border-t border-slate-100 dark:border-slate-700">
                {{ $employees->links() }}
            </div>
        </div>

    </div>
</div>
```

</x-app-layout>