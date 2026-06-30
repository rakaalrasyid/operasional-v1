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
                Verifikasi Akun Karyawan
            </h2>

            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Setujui atau tolak akun karyawan yang baru mendaftar. Gunakan pencarian dan filter agar data lebih mudah ditemukan.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}"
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
                    Total Karyawan
                </p>

                <h3 class="mt-2 text-4xl font-extrabold text-slate-900 dark:text-white">
                    {{ $totalEmployees }}
                </h3>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Pending
                </p>

                <h3 class="mt-2 text-4xl font-extrabold text-yellow-500">
                    {{ $pendingUsers }}
                </h3>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Approved
                </p>

                <h3 class="mt-2 text-4xl font-extrabold text-green-600">
                    {{ $approvedUsers }}
                </h3>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Rejected
                </p>

                <h3 class="mt-2 text-4xl font-extrabold text-red-500">
                    {{ $rejectedUsers }}
                </h3>
            </div>
        </div>

        <div class="mt-6 bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 p-6 animate-fade-up">
            <form method="GET" action="{{ route('admin.account-verifications.index') }}">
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
                            <option value="all" {{ $status === 'all' ? 'selected' : '' }}>
                                Semua Status
                            </option>

                            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>
                                Approved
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

                        <a href="{{ route('admin.account-verifications.index') }}"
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
                        Daftar Verifikasi Akun
                    </h3>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Menampilkan {{ $users->total() }} data berdasarkan filter saat ini.
                    </p>
                </div>

                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-yellow-100 text-yellow-700 text-sm font-bold">
                    <span class="w-2 h-2 rounded-full bg-yellow-500"></span>
                    Verifikasi Admin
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
                                Status
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Tanggal Daftar
                            </th>

                            <th class="px-6 py-4 text-right text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-slate-100 dark:divide-slate-700">
                        @forelse ($users as $user)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-900 transition">
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-extrabold">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>

                                        <div>
                                            <p class="font-extrabold text-slate-900 dark:text-white">
                                                {{ $user->name }}
                                            </p>

                                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                                ID: {{ $user->id }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-5 whitespace-nowrap text-sm text-slate-600 dark:text-slate-300">
                                    {{ $user->email }}
                                </td>

                                <td class="px-6 py-5 whitespace-nowrap">
                                    @if ($user->account_status === 'approved')
                                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                                            Approved
                                        </span>
                                    @elseif ($user->account_status === 'pending')
                                        <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-bold">
                                            Pending
                                        </span>
                                    @elseif ($user->account_status === 'rejected')
                                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-bold">
                                            Rejected
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                                            {{ $user->account_status ?? 'approved' }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-5 whitespace-nowrap text-sm text-slate-600 dark:text-slate-300">
                                    {{ $user->created_at ? $user->created_at->format('d-m-Y H:i') : '-' }}
                                </td>

                                <td class="px-6 py-5 whitespace-nowrap text-right">
                                    @if ($user->account_status === 'pending')
                                        <div class="flex items-center justify-end gap-2">
                                            <form method="POST"
                                                  action="{{ route('admin.account-verifications.approve', $user) }}">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-green-100 text-green-700 text-sm font-bold hover:bg-green-200 transition">
                                                    Setujui
                                                </button>
                                            </form>

                                            <form method="POST"
                                                  action="{{ route('admin.account-verifications.reject', $user) }}"
                                                  onsubmit="return confirm('Yakin ingin menolak akun ini?')">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-red-100 text-red-700 text-sm font-bold hover:bg-red-200 transition">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    @elseif ($user->account_status === 'approved')
                                        <span class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-green-50 text-green-700 text-sm font-bold">
                                            Sudah Disetujui
                                        </span>
                                    @elseif ($user->account_status === 'rejected')
                                        <form method="POST"
                                              action="{{ route('admin.account-verifications.approve', $user) }}">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-100 text-blue-700 text-sm font-bold hover:bg-blue-200 transition">
                                                Setujui Ulang
                                            </button>
                                        </form>
                                    @else
                                        <span class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-100 text-slate-600 text-sm font-bold">
                                            -
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="mx-auto w-16 h-16 rounded-3xl bg-yellow-50 dark:bg-yellow-900/30 flex items-center justify-center mb-4">
                                        <span class="text-3xl">✅</span>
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
                {{ $users->links() }}
            </div>
        </div>

    </div>
</div>
```

</x-app-layout>