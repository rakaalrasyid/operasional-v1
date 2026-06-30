<x-app-layout>
    <style>
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(18px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes softPulse {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.08);
                opacity: .85;
            }
        }

        .animate-fade-up {
            animation: fadeUp .55s ease-out both;
        }

        .animate-soft-pulse {
            animation: softPulse 2.5s ease-in-out infinite;
        }

        .mini-bar {
            width: 10px;
            border-radius: 999px 999px 0 0;
            background: rgba(255, 255, 255, .35);
        }
    </style>

    @php
        $searchValue = request('search');
        $roleValue = request('role');
        $statusValue = request('status');

        $totalUsersCount = \App\Models\User::count();
        $totalAdminsCount = \App\Models\User::where('role', 'admin')->count();
        $totalManagersCount = \App\Models\User::where('role', 'manager')->count();
        $totalEmployeesCount = \App\Models\User::where('role', 'karyawan')->count();

        $pendingAccountsCount = \App\Models\User::where('role', 'karyawan')
            ->where('account_status', 'pending')
            ->count();
    @endphp

    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
                    Kelola Users
                </h2>

                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Tambah, ubah, hapus, dan pantau akun admin, manager, serta karyawan.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('admin.account-verifications.index') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-yellow-500 text-white text-sm font-extrabold hover:bg-yellow-600 transition duration-200 hover:-translate-y-1 shadow-lg shadow-yellow-500/20">
                    <span>🔔</span>
                    Verifikasi Akun

                    @if ($pendingAccountsCount > 0)
                        <span class="inline-flex items-center justify-center min-w-6 h-6 px-2 rounded-full bg-white text-yellow-600 text-xs font-extrabold">
                            {{ $pendingAccountsCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('admin.users.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-extrabold hover:bg-blue-700 transition duration-200 hover:-translate-y-1 shadow-lg shadow-blue-600/20">
                    <span>➕</span>
                    Tambah User
                </a>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-100 dark:bg-slate-950 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 rounded-3xl bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-900/40 p-5 animate-fade-up">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-green-600 text-white flex items-center justify-center text-xl">
                            ✅
                        </div>

                        <div>
                            <h3 class="font-extrabold text-green-900 dark:text-green-100">
                                Berhasil
                            </h3>

                            <p class="mt-1 text-sm text-green-700 dark:text-green-200">
                                {{ session('success') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-3xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-900/40 p-5 animate-fade-up">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-red-600 text-white flex items-center justify-center text-xl">
                            ⚠️
                        </div>

                        <div>
                            <h3 class="font-extrabold text-red-900 dark:text-red-100">
                                Gagal
                            </h3>

                            <p class="mt-1 text-sm text-red-700 dark:text-red-200">
                                {{ session('error') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
                <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-purple-500 to-indigo-700 p-6 text-white shadow-xl shadow-purple-500/20 animate-fade-up" style="animation-delay: .1s;">
                    <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full bg-white/10"></div>

                    <div class="relative flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-extrabold uppercase tracking-wide text-purple-100">
                                Total Users
                            </p>

                            <h3 class="mt-3 text-4xl font-extrabold">
                                {{ $totalUsersCount }}
                            </h3>

                            <p class="mt-2 text-sm text-purple-100">
                                Semua akun sistem
                            </p>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center text-2xl animate-soft-pulse">
                            👥
                        </div>
                    </div>

                    <div class="relative mt-8 flex items-end gap-2 h-12">
                        <span class="mini-bar h-5"></span>
                        <span class="mini-bar h-8"></span>
                        <span class="mini-bar h-6"></span>
                        <span class="mini-bar h-10"></span>
                        <span class="mini-bar h-7"></span>
                        <span class="mini-bar h-12"></span>
                        <span class="mini-bar h-6"></span>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-blue-500 to-sky-700 p-6 text-white shadow-xl shadow-blue-500/20 animate-fade-up" style="animation-delay: .2s;">
                    <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full bg-white/10"></div>

                    <div class="relative flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-extrabold uppercase tracking-wide text-blue-100">
                                Admin
                            </p>

                            <h3 class="mt-3 text-4xl font-extrabold">
                                {{ $totalAdminsCount }}
                            </h3>

                            <p class="mt-2 text-sm text-blue-100">
                                Akun pengelola utama
                            </p>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center text-2xl animate-soft-pulse">
                            🛡️
                        </div>
                    </div>

                    <div class="relative mt-8 flex items-end gap-2 h-12">
                        <span class="mini-bar h-5"></span>
                        <span class="mini-bar h-7"></span>
                        <span class="mini-bar h-8"></span>
                        <span class="mini-bar h-10"></span>
                        <span class="mini-bar h-6"></span>
                        <span class="mini-bar h-5"></span>
                        <span class="mini-bar h-8"></span>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-emerald-400 to-teal-700 p-6 text-white shadow-xl shadow-emerald-500/20 animate-fade-up" style="animation-delay: .3s;">
                    <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full bg-white/10"></div>

                    <div class="relative flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-extrabold uppercase tracking-wide text-emerald-50">
                                Manager
                            </p>

                            <h3 class="mt-3 text-4xl font-extrabold">
                                {{ $totalManagersCount }}
                            </h3>

                            <p class="mt-2 text-sm text-emerald-50">
                                Akun pengelola operasional
                            </p>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center text-2xl animate-soft-pulse">
                            🧑‍💻
                        </div>
                    </div>

                    <div class="relative mt-8 flex items-end gap-2 h-12">
                        <span class="mini-bar h-4"></span>
                        <span class="mini-bar h-7"></span>
                        <span class="mini-bar h-10"></span>
                        <span class="mini-bar h-6"></span>
                        <span class="mini-bar h-8"></span>
                        <span class="mini-bar h-5"></span>
                        <span class="mini-bar h-9"></span>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-yellow-400 to-orange-600 p-6 text-white shadow-xl shadow-orange-500/20 animate-fade-up" style="animation-delay: .4s;">
                    <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full bg-white/10"></div>

                    <div class="relative flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-extrabold uppercase tracking-wide text-yellow-50">
                                Karyawan
                            </p>

                            <h3 class="mt-3 text-4xl font-extrabold">
                                {{ $totalEmployeesCount }}
                            </h3>

                            <p class="mt-2 text-sm text-yellow-50">
                                Akun karyawan
                            </p>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center text-2xl animate-soft-pulse">
                            🧑‍💼
                        </div>
                    </div>

                    <div class="relative mt-8 flex items-end gap-2 h-12">
                        <span class="mini-bar h-6"></span>
                        <span class="mini-bar h-9"></span>
                        <span class="mini-bar h-7"></span>
                        <span class="mini-bar h-11"></span>
                        <span class="mini-bar h-5"></span>
                        <span class="mini-bar h-8"></span>
                        <span class="mini-bar h-6"></span>
                    </div>
                </div>
            </div>

            <div class="mt-6 bg-white dark:bg-slate-900 rounded-[2rem] shadow-sm border border-slate-100 dark:border-slate-800 overflow-hidden animate-fade-up" style="animation-delay: .5s;">
                <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                                Daftar Users
                            </h3>

                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Gunakan filter untuk mencari user berdasarkan nama, email, role, atau status akun.
                            </p>
                        </div>

                        <a href="{{ route('admin.users.create') }}"
                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white text-sm font-extrabold hover:bg-blue-700 transition duration-200 hover:-translate-y-1 shadow-lg shadow-blue-600/20">
                            <span>➕</span>
                            Tambah User
                        </a>
                    </div>
                </div>

                <div class="p-6 border-b border-slate-100 dark:border-slate-800">
                    <form method="GET"
                          action="{{ route('admin.users.index') }}"
                          class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4">
                        <div class="xl:col-span-2">
                            <label for="search" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                                Cari User
                            </label>

                            <input type="text"
                                   id="search"
                                   name="search"
                                   value="{{ $searchValue }}"
                                   placeholder="Cari nama atau email..."
                                   class="w-full rounded-2xl border-slate-300 dark:border-slate-700 dark:bg-slate-950 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label for="role" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                                Role
                            </label>

                            <select id="role"
                                    name="role"
                                    class="w-full rounded-2xl border-slate-300 dark:border-slate-700 dark:bg-slate-950 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Semua Role</option>
                                <option value="admin" {{ $roleValue === 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="manager" {{ $roleValue === 'manager' ? 'selected' : '' }}>Manager</option>
                                <option value="karyawan" {{ $roleValue === 'karyawan' ? 'selected' : '' }}>Karyawan</option>
                            </select>
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                                Status
                            </label>

                            <select id="status"
                                    name="status"
                                    class="w-full rounded-2xl border-slate-300 dark:border-slate-700 dark:bg-slate-950 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Semua Status</option>
                                <option value="pending" {{ $statusValue === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ $statusValue === 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ $statusValue === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>

                        <div class="flex items-end gap-3">
                            <button type="submit"
                                    class="w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-900 dark:bg-blue-600 text-white text-sm font-extrabold hover:bg-slate-800 dark:hover:bg-blue-700 transition">
                                Filter
                            </button>

                            <a href="{{ route('admin.users.index') }}"
                               class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-sm font-extrabold hover:bg-slate-200 dark:hover:bg-slate-700 transition">
                                Reset
                            </a>
                        </div>
                    </form>
                </div>

                <div class="hidden lg:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-800">
                        <thead class="bg-slate-50 dark:bg-slate-950">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    User
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Role
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Status Akun
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Dibuat
                                </th>

                                <th class="px-6 py-4 text-right text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white dark:bg-slate-900 divide-y divide-slate-100 dark:divide-slate-800">
                            @forelse ($users as $userItem)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-950 transition">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-2xl bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-200 flex items-center justify-center font-extrabold text-lg">
                                                {{ strtoupper(substr($userItem->name, 0, 1)) }}
                                            </div>

                                            <div>
                                                <p class="font-extrabold text-slate-900 dark:text-white">
                                                    {{ $userItem->name }}
                                                </p>

                                                <p class="text-sm text-slate-500 dark:text-slate-400">
                                                    {{ $userItem->email }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-5">
                                        @if ($userItem->role === 'admin')
                                            <span class="inline-flex px-3 py-1 rounded-full bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-200 text-xs font-extrabold">
                                                Admin
                                            </span>
                                        @elseif ($userItem->role === 'manager')
                                            <span class="inline-flex px-3 py-1 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-200 text-xs font-extrabold">
                                                Manager
                                            </span>
                                        @else
                                            <span class="inline-flex px-3 py-1 rounded-full bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-200 text-xs font-extrabold">
                                                Karyawan
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-5">
                                        @if ($userItem->role !== 'karyawan')
                                            <span class="inline-flex px-3 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-extrabold">
                                                -
                                            </span>
                                        @elseif ($userItem->account_status === 'approved')
                                            <span class="inline-flex px-3 py-1 rounded-full bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-200 text-xs font-extrabold">
                                                Approved
                                            </span>
                                        @elseif ($userItem->account_status === 'rejected')
                                            <span class="inline-flex px-3 py-1 rounded-full bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-200 text-xs font-extrabold">
                                                Rejected
                                            </span>
                                        @else
                                            <span class="inline-flex px-3 py-1 rounded-full bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-200 text-xs font-extrabold">
                                                Pending
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-5 text-sm text-slate-600 dark:text-slate-300">
                                        {{ $userItem->created_at ? $userItem->created_at->format('d-m-Y H:i') : '-' }}
                                    </td>

                                    <td class="px-6 py-5">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.users.edit', $userItem) }}"
                                               class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-200 text-sm font-extrabold hover:bg-blue-100 dark:hover:bg-blue-900/50 transition">
                                                Edit
                                            </a>

                                            @if (auth()->id() !== $userItem->id)
                                                <form method="POST"
                                                      action="{{ route('admin.users.destroy', $userItem) }}"
                                                      onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-200 text-sm font-extrabold hover:bg-red-100 dark:hover:bg-red-900/50 transition">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @else
                                                <span class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-sm font-extrabold">
                                                    Akun Ini
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-16 text-center">
                                        <div class="mx-auto w-16 h-16 rounded-3xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-3xl mb-4">
                                            🔍
                                        </div>

                                        <p class="font-extrabold text-slate-900 dark:text-white">
                                            Data user tidak ditemukan
                                        </p>

                                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                            Coba ubah filter pencarian atau tambahkan user baru.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="lg:hidden p-6 space-y-4">
                    @forelse ($users as $userItem)
                        <div class="rounded-3xl bg-slate-50 dark:bg-slate-950 border border-slate-100 dark:border-slate-800 p-5">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-200 flex items-center justify-center font-extrabold text-lg">
                                    {{ strtoupper(substr($userItem->name, 0, 1)) }}
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="font-extrabold text-slate-900 dark:text-white truncate">
                                        {{ $userItem->name }}
                                    </p>

                                    <p class="text-sm text-slate-500 dark:text-slate-400 truncate">
                                        {{ $userItem->email }}
                                    </p>

                                    <div class="mt-3 flex flex-wrap gap-2">
                                        <span class="inline-flex px-3 py-1 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-200 text-xs font-extrabold">
                                            {{ ucfirst($userItem->role) }}
                                        </span>

                                        @if ($userItem->role === 'karyawan')
                                            <span class="inline-flex px-3 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-extrabold">
                                                {{ ucfirst($userItem->account_status ?? 'pending') }}
                                            </span>
                                        @endif
                                    </div>

                                    <p class="mt-3 text-xs text-slate-500 dark:text-slate-400">
                                        Dibuat: {{ $userItem->created_at ? $userItem->created_at->format('d-m-Y H:i') : '-' }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-5 flex gap-2">
                                <a href="{{ route('admin.users.edit', $userItem) }}"
                                   class="flex-1 inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-extrabold hover:bg-blue-700 transition">
                                    Edit
                                </a>

                                @if (auth()->id() !== $userItem->id)
                                    <form method="POST"
                                          action="{{ route('admin.users.destroy', $userItem) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus user ini?')"
                                          class="flex-1">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="w-full inline-flex items-center justify-center px-4 py-2 rounded-xl bg-red-600 text-white text-sm font-extrabold hover:bg-red-700 transition">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="py-12 text-center">
                            <div class="mx-auto w-16 h-16 rounded-3xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-3xl mb-4">
                                🔍
                            </div>

                            <p class="font-extrabold text-slate-900 dark:text-white">
                                Data user tidak ditemukan
                            </p>

                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Coba ubah filter pencarian atau tambahkan user baru.
                            </p>
                        </div>
                    @endforelse
                </div>

                @if ($users->hasPages())
                    <div class="px-6 py-5 border-t border-slate-100 dark:border-slate-800">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>