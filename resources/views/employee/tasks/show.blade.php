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
                Detail Tugas
            </h2>

            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Lihat informasi lengkap tugas dan ubah status pengerjaan.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-2">
            <a href="{{ route('employee.tasks.index') }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-200 text-slate-700 text-sm font-semibold hover:bg-slate-300 transition">
                Kembali
            </a>

            <a href="{{ route('employee.dashboard') }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800 transition">
                Dashboard
            </a>
        </div>
    </div>
</x-slot>

<div class="py-6 bg-slate-100 dark:bg-slate-950 min-h-screen">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 px-4">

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
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                        <div>
                            <p class="text-sm font-bold text-blue-600">
                                Tugas #{{ $task->id }}
                            </p>

                            <h3 class="mt-2 text-2xl font-extrabold text-slate-900 dark:text-white">
                                {{ $task->title }}
                            </h3>
                        </div>

                        @if ($task->status === 'selesai')
                            <span class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-green-100 text-green-700 text-sm font-bold">
                                Selesai
                            </span>
                        @elseif ($task->status === 'proses')
                            <span class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-bold">
                                Proses
                            </span>
                        @else
                            <span class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-yellow-100 text-yellow-700 text-sm font-bold">
                                Pending
                            </span>
                        @endif
                    </div>
                </div>

                <div class="p-6 space-y-6">
                    <div>
                        <h4 class="text-sm font-extrabold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                            Deskripsi Tugas
                        </h4>

                        <div class="mt-3 p-5 rounded-3xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700">
                            <p class="text-slate-700 dark:text-slate-300 leading-relaxed whitespace-pre-line">
                                {{ $task->description }}
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="p-5 rounded-3xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700">
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Tanggal Tugas
                            </p>

                            <p class="mt-2 text-lg font-extrabold text-slate-900 dark:text-white">
                                {{ $task->task_date ? \Carbon\Carbon::parse($task->task_date)->format('d-m-Y') : '-' }}
                            </p>
                        </div>

                        <div class="p-5 rounded-3xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700">
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Status Saat Ini
                            </p>

                            <p class="mt-2 text-lg font-extrabold text-slate-900 dark:text-white">
                                @if ($task->status === 'selesai')
                                    Selesai
                                @elseif ($task->status === 'proses')
                                    Proses
                                @else
                                    Pending
                                @endif
                            </p>
                        </div>

                        <div class="p-5 rounded-3xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700">
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Dibuat Pada
                            </p>

                            <p class="mt-2 text-lg font-extrabold text-slate-900 dark:text-white">
                                {{ $task->created_at ? $task->created_at->format('d-m-Y H:i') : '-' }}
                            </p>
                        </div>

                        <div class="p-5 rounded-3xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700">
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Terakhir Diubah
                            </p>

                            <p class="mt-2 text-lg font-extrabold text-slate-900 dark:text-white">
                                {{ $task->updated_at ? $task->updated_at->format('d-m-Y H:i') : '-' }}
                            </p>
                        </div>
                    </div>

                    <div class="p-5 rounded-3xl bg-blue-50 dark:bg-blue-900/20 border border-blue-100 dark:border-blue-900/40">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center text-xl">
                                📌
                            </div>

                            <div>
                                <h4 class="font-extrabold text-blue-900 dark:text-blue-100">
                                    Catatan
                                </h4>

                                <p class="mt-1 text-sm text-blue-700 dark:text-blue-200 leading-relaxed">
                                    Gunakan status <strong>Proses</strong> ketika tugas sedang dikerjakan, lalu ubah menjadi <strong>Selesai</strong> setelah tugas benar-benar selesai.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 p-6">
                    <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                        Ubah Status Tugas
                    </h3>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Perbarui progres tugas kamu.
                    </p>

                    <form method="POST"
                          action="{{ route('employee.tasks.update-status', $task) }}"
                          class="mt-5 space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="status" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                                Status
                            </label>

                            <select id="status"
                                    name="status"
                                    class="w-full rounded-2xl border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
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
                        </div>

                        <button type="submit"
                                class="w-full inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-blue-600 text-white text-sm font-bold hover:bg-blue-700 transition">
                            Simpan Status
                        </button>
                    </form>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 p-6">
                    <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                        Informasi Manager
                    </h3>

                    <div class="mt-5 flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-extrabold text-xl">
                            {{ $task->manager ? strtoupper(substr($task->manager->name, 0, 1)) : '?' }}
                        </div>

                        <div>
                            <p class="font-extrabold text-slate-900 dark:text-white">
                                {{ $task->manager->name ?? '-' }}
                            </p>

                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                {{ $task->manager->email ?? '-' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 p-6">
                    <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                        Progress
                    </h3>

                    <div class="mt-5 space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full {{ in_array($task->status, ['pending', 'proses', 'selesai']) ? 'bg-yellow-500 text-white' : 'bg-slate-200 text-slate-500' }} flex items-center justify-center font-bold">
                                1
                            </div>

                            <div>
                                <p class="font-bold text-slate-900 dark:text-white">
                                    Pending
                                </p>

                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    Tugas diterima
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full {{ in_array($task->status, ['proses', 'selesai']) ? 'bg-blue-600 text-white' : 'bg-slate-200 text-slate-500' }} flex items-center justify-center font-bold">
                                2
                            </div>

                            <div>
                                <p class="font-bold text-slate-900 dark:text-white">
                                    Proses
                                </p>

                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    Tugas sedang dikerjakan
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full {{ $task->status === 'selesai' ? 'bg-green-600 text-white' : 'bg-slate-200 text-slate-500' }} flex items-center justify-center font-bold">
                                3
                            </div>

                            <div>
                                <p class="font-bold text-slate-900 dark:text-white">
                                    Selesai
                                </p>

                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    Tugas sudah selesai
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
```

</x-app-layout>