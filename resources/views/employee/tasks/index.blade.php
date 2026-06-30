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
                Tugas Hari Ini
            </h2>

            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Lihat tugas hari ini, ubah status pengerjaan, dan cek detail tugas kamu.
            </p>
        </div>

        <a href="{{ route('employee.dashboard') }}"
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

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-5 animate-fade-up">
            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Total Tugas
                </p>

                <h3 class="mt-2 text-4xl font-extrabold text-slate-900 dark:text-white">
                    {{ $totalTasks }}
                </h3>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Tugas Hari Ini
                </p>

                <h3 class="mt-2 text-4xl font-extrabold text-blue-600">
                    {{ $totalTodayTasks }}
                </h3>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Pending
                </p>

                <h3 class="mt-2 text-4xl font-extrabold text-yellow-500">
                    {{ $totalPendingTasks }}
                </h3>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Proses
                </p>

                <h3 class="mt-2 text-4xl font-extrabold text-indigo-600">
                    {{ $totalProcessTasks }}
                </h3>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Selesai
                </p>

                <h3 class="mt-2 text-4xl font-extrabold text-green-600">
                    {{ $totalCompletedTasks }}
                </h3>
            </div>
        </div>

        <div class="mt-6 bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden animate-fade-up">
            <div class="p-6 border-b border-slate-100 dark:border-slate-700">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                            Tugas Khusus Hari Ini
                        </h3>

                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Kamu bisa langsung mengubah status atau membuka detail tugas.
                        </p>
                    </div>

                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-bold">
                        <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                        {{ $todayTasks->count() }} Tugas Hari Ini
                    </div>
                </div>
            </div>

            <div class="p-6">
                @if ($todayTasks->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                        @foreach ($todayTasks as $todayTask)
                            <div class="rounded-3xl border border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 p-5 hover:-translate-y-1 hover:shadow-lg transition">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <h4 class="font-extrabold text-slate-900 dark:text-white">
                                            {{ $todayTask->title }}
                                        </h4>

                                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                            {{ $todayTask->description }}
                                        </p>
                                    </div>

                                    @if ($todayTask->status === 'selesai')
                                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                                            Selesai
                                        </span>
                                    @elseif ($todayTask->status === 'proses')
                                        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">
                                            Proses
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-bold">
                                            Pending
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-5 pt-4 border-t border-slate-200 dark:border-slate-700 text-sm text-slate-500 dark:text-slate-400">
                                    <p>
                                        Manager:
                                        <span class="font-bold text-slate-700 dark:text-slate-200">
                                            {{ $todayTask->manager->name ?? '-' }}
                                        </span>
                                    </p>

                                    <p class="mt-1">
                                        Tanggal:
                                        <span class="font-bold text-slate-700 dark:text-slate-200">
                                            {{ $todayTask->task_date ? \Carbon\Carbon::parse($todayTask->task_date)->format('d-m-Y') : '-' }}
                                        </span>
                                    </p>
                                </div>

                                <form method="POST"
                                      action="{{ route('employee.tasks.update-status', $todayTask) }}"
                                      class="mt-5 pt-4 border-t border-slate-200 dark:border-slate-700">
                                    @csrf
                                    @method('PATCH')

                                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                                        Ubah Status
                                    </label>

                                    <div class="flex flex-col sm:flex-row gap-2">
                                        <select name="status"
                                                class="w-full rounded-2xl border-slate-300 dark:border-slate-700 dark:bg-slate-950 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                                            <option value="pending" {{ $todayTask->status === 'pending' ? 'selected' : '' }}>
                                                Pending
                                            </option>

                                            <option value="proses" {{ $todayTask->status === 'proses' ? 'selected' : '' }}>
                                                Proses
                                            </option>

                                            <option value="selesai" {{ $todayTask->status === 'selesai' ? 'selected' : '' }}>
                                                Selesai
                                            </option>
                                        </select>

                                        <button type="submit"
                                                class="inline-flex items-center justify-center px-4 py-2 rounded-2xl bg-blue-600 text-white text-sm font-bold hover:bg-blue-700 transition">
                                            Simpan
                                        </button>
                                    </div>
                                </form>

                                <a href="{{ route('employee.tasks.show', $todayTask) }}"
                                   class="mt-3 w-full inline-flex items-center justify-center px-4 py-2 rounded-2xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-800 transition">
                                    Detail Tugas
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-10 text-center">
                        <div class="mx-auto w-16 h-16 rounded-3xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center mb-4">
                            <span class="text-3xl">📋</span>
                        </div>

                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                            Tidak ada tugas hari ini
                        </h3>

                        <p class="mt-2 text-slate-500 dark:text-slate-400">
                            Jika manager memberi tugas baru, tugas akan muncul di sini.
                        </p>
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-6 bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden animate-fade-up">
            <div class="p-6 border-b border-slate-100 dark:border-slate-700">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                            Riwayat Tugas
                        </h3>

                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Menampilkan semua riwayat tugas kamu.
                        </p>
                    </div>

                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-100 text-slate-700 text-sm font-bold">
                        <span class="w-2 h-2 rounded-full bg-slate-500"></span>
                        Semua Tugas Saya
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-700">
                    <thead class="bg-slate-50 dark:bg-slate-900">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Tugas
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Manager
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Tanggal
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Status
                            </th>

                            <th class="px-6 py-4 text-right text-xs font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-slate-100 dark:divide-slate-700">
                        @forelse ($tasks as $task)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-900 transition">
                                <td class="px-6 py-5 align-top min-w-[320px]">
                                    <p class="font-extrabold text-slate-900 dark:text-white">
                                        {{ $task->title }}
                                    </p>

                                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                        {{ $task->description }}
                                    </p>

                                    <p class="mt-2 text-xs text-slate-400">
                                        Dibuat: {{ $task->created_at ? $task->created_at->format('d-m-Y H:i') : '-' }}
                                    </p>
                                </td>

                                <td class="px-6 py-5 whitespace-nowrap align-top">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center font-extrabold">
                                            {{ $task->manager ? strtoupper(substr($task->manager->name, 0, 1)) : '?' }}
                                        </div>

                                        <div>
                                            <p class="font-bold text-slate-900 dark:text-white">
                                                {{ $task->manager->name ?? '-' }}
                                            </p>

                                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                                {{ $task->manager->email ?? '-' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-5 whitespace-nowrap align-top text-sm font-bold text-slate-700 dark:text-slate-300">
                                    {{ $task->task_date ? \Carbon\Carbon::parse($task->task_date)->format('d-m-Y') : '-' }}
                                </td>

                                <td class="px-6 py-5 whitespace-nowrap align-top">
                                    @if ($task->status === 'selesai')
                                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                                            Selesai
                                        </span>
                                    @elseif ($task->status === 'proses')
                                        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">
                                            Proses
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-bold">
                                            Pending
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-5 whitespace-nowrap align-top text-right">
                                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-2">
                                        <a href="{{ route('employee.tasks.show', $task) }}"
                                           class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-800 transition">
                                            Detail
                                        </a>

                                        <form method="POST"
                                              action="{{ route('employee.tasks.update-status', $task) }}">
                                            @csrf
                                            @method('PATCH')

                                            <div class="flex flex-col sm:flex-row gap-2">
                                                <select name="status"
                                                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white text-sm focus:border-blue-500 focus:ring-blue-500">
                                                    <option value="pending" {{ $task->status === 'pending' ? 'selected' : '' }}>
                                                        Pending
                                                    </option>

                                                    <option value="proses" {{ $task->status === 'proses' ? 'selected' : '' }}>
                                                        Proses
                                                    </option>

                                                    <option value="selesai" {{ $task->status === 'selesai' ? 'selected' : '' }}>
                                                        Selesai
                                                    </option>
                                                </select>

                                                <button type="submit"
                                                        class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-bold hover:bg-blue-700 transition">
                                                    Simpan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="mx-auto w-16 h-16 rounded-3xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center mb-4">
                                        <span class="text-3xl">📋</span>
                                    </div>

                                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                                        Belum ada tugas
                                    </h3>

                                    <p class="mt-2 text-slate-500 dark:text-slate-400">
                                        Tugas yang diberikan manager akan muncul di sini.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-6 border-t border-slate-100 dark:border-slate-700">
                {{ $tasks->links() }}
            </div>
        </div>

    </div>
</div>
```

</x-app-layout>