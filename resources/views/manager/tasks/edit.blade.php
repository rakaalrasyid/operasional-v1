<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-100">
                    Edit Tugas
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Perbarui data tugas dengan tampilan yang lebih rapi dan modern.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('manager.tasks.index') }}"
                   class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800 transition">
                    Kembali
                </a>

                <a href="{{ route('manager.dashboard') }}"
                   class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition">
                    Dashboard
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 px-4">

            <div class="mb-6 rounded-3xl bg-gradient-to-br from-blue-600 via-indigo-700 to-slate-950 p-8 text-white shadow-xl overflow-hidden relative">
                <div class="absolute -top-16 -right-16 w-48 h-48 bg-white/10 rounded-full blur-2xl"></div>
                <div class="absolute -bottom-20 -left-20 w-56 h-56 bg-blue-300/10 rounded-full blur-2xl"></div>

                <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <div>
                        <p class="text-sm text-blue-100 font-semibold tracking-wide">
                            OPERASIONAL V1
                        </p>
                        <h1 class="mt-2 text-3xl md:text-4xl font-extrabold">
                            Edit Tugas Karyawan
                        </h1>
                        <p class="mt-3 text-blue-100 max-w-2xl">
                            Ubah data tugas, penerima, tanggal, dan status pekerjaan dengan tampilan yang lebih nyaman dibaca.
                        </p>
                    </div>

                    <div class="rounded-3xl bg-white/10 border border-white/10 p-5 min-w-[220px] backdrop-blur-sm">
                        <p class="text-sm text-blue-100">Status Saat Ini</p>

                        <div class="mt-3">
                            @if ($task->status === 'selesai')
                                <span class="inline-flex items-center px-4 py-2 rounded-full bg-green-100 text-green-700 text-sm font-bold">
                                    Selesai
                                </span>
                            @elseif ($task->status === 'proses')
                                <span class="inline-flex items-center px-4 py-2 rounded-full bg-yellow-100 text-yellow-700 text-sm font-bold">
                                    Proses
                                </span>
                            @else
                                <span class="inline-flex items-center px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-bold">
                                    Pending
                                </span>
                            @endif
                        </div>

                        <p class="mt-4 text-xs text-blue-100">
                            Dibuat: {{ $task->created_at->format('d-m-Y H:i') }}
                        </p>
                    </div>
                </div>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-3xl border border-red-200 bg-red-50 p-5">
                    <h3 class="text-red-700 font-bold mb-2">
                        Ada data yang belum sesuai:
                    </h3>
                    <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="lg:col-span-2">
                    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">

                        <div class="px-6 md:px-8 py-6 border-b border-gray-100 dark:border-gray-700 bg-slate-50 dark:bg-slate-900/40">
                            <h3 class="text-xl font-extrabold text-gray-900 dark:text-gray-100">
                                Form Edit Tugas
                            </h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                Lengkapi dan perbarui informasi tugas di bawah ini.
                            </p>
                        </div>

                        <form method="POST" action="{{ route('manager.tasks.update', $task->id) }}" class="p-6 md:p-8 space-y-6">
                            @csrf
                            @method('PUT')

                            <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/40 p-5">
                                <label for="employee_id" class="block text-sm font-bold text-slate-800 dark:text-slate-200 mb-1">
                                    Pilih Karyawan
                                </label>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mb-3">
                                    Tentukan siapa karyawan yang menerima tugas ini.
                                </p>

                                <select id="employee_id"
                                        name="employee_id"
                                        class="w-full rounded-2xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-4 py-3 text-sm text-slate-800 dark:text-slate-100 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:focus:ring-blue-800">
                                    <option value="">Pilih karyawan penerima tugas</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}"
                                            {{ old('employee_id', $task->employee_id) == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->name }} - {{ $employee->email }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('employee_id')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/40 p-5">
                                <label for="title" class="block text-sm font-bold text-slate-800 dark:text-slate-200 mb-1">
                                    Judul Tugas
                                </label>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mb-3">
                                    Masukkan nama singkat atau judul pekerjaan.
                                </p>

                                <input id="title"
                                       type="text"
                                       name="title"
                                       value="{{ old('title', $task->title) }}"
                                       placeholder="Contoh: Cek stok barang"
                                       class="w-full rounded-2xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-4 py-3 text-sm text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:focus:ring-blue-800">

                                @error('title')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/40 p-5">
                                <label for="description" class="block text-sm font-bold text-slate-800 dark:text-slate-200 mb-1">
                                    Deskripsi Tugas
                                </label>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mb-3">
                                    Jelaskan detail pekerjaan agar karyawan lebih mudah memahaminya.
                                </p>

                                <textarea id="description"
                                          name="description"
                                          rows="6"
                                          placeholder="Tuliskan detail tugas yang harus dikerjakan"
                                          class="w-full rounded-2xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-4 py-3 text-sm text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:focus:ring-blue-800 resize-none">{{ old('description', $task->description) }}</textarea>

                                @error('description')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/40 p-5">
                                    <label for="task_date" class="block text-sm font-bold text-slate-800 dark:text-slate-200 mb-1">
                                        Tanggal Tugas
                                    </label>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mb-3">
                                        Pilih tanggal pelaksanaan tugas.
                                    </p>

                                    <input id="task_date"
                                           type="date"
                                           name="task_date"
                                           value="{{ old('task_date', \Carbon\Carbon::parse($task->task_date)->format('Y-m-d')) }}"
                                           class="w-full rounded-2xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-4 py-3 text-sm text-slate-800 dark:text-slate-100 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:focus:ring-blue-800">

                                    @error('task_date')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/40 p-5">
                                    <label for="status" class="block text-sm font-bold text-slate-800 dark:text-slate-200 mb-1">
                                        Status Tugas
                                    </label>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mb-3">
                                        Pilih status terbaru dari tugas ini.
                                    </p>

                                    <select id="status"
                                            name="status"
                                            class="w-full rounded-2xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-4 py-3 text-sm text-slate-800 dark:text-slate-100 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:focus:ring-blue-800">
                                        <option value="pending" {{ old('status', $task->status) === 'pending' ? 'selected' : '' }}>
                                            Pending
                                        </option>
                                        <option value="proses" {{ old('status', $task->status) === 'proses' ? 'selected' : '' }}>
                                            Proses
                                        </option>
                                        <option value="selesai" {{ old('status', $task->status) === 'selesai' ? 'selected' : '' }}>
                                            Selesai
                                        </option>
                                    </select>

                                    @error('status')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="pt-2 flex flex-col sm:flex-row gap-3">
                                <button type="submit"
                                        class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-blue-600 text-white text-sm font-bold hover:bg-blue-700 transition shadow-sm">
                                    Simpan Perubahan
                                </button>

                                <a href="{{ route('manager.tasks.index') }}"
                                   class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-slate-100 dark:bg-slate-900 text-slate-700 dark:text-slate-200 text-sm font-bold hover:bg-slate-200 dark:hover:bg-slate-700 transition">
                                    Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="space-y-6">

                        <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center">
                                    <span class="text-2xl">📋</span>
                                </div>

                                <div>
                                    <h3 class="font-extrabold text-gray-900 dark:text-gray-100">
                                        Preview Tugas
                                    </h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        Ringkasan data saat ini
                                    </p>
                                </div>
                            </div>

                            <div class="mt-6 space-y-4">
                                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700">
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Judul</p>
                                    <p class="mt-1 text-sm font-bold text-slate-900 dark:text-slate-100">
                                        {{ $task->title }}
                                    </p>
                                </div>

                                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700">
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Karyawan</p>
                                    <p class="mt-1 text-sm font-bold text-slate-900 dark:text-slate-100">
                                        {{ $task->employee->name ?? '-' }}
                                    </p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 truncate">
                                        {{ $task->employee->email ?? '-' }}
                                    </p>
                                </div>

                                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700">
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Tanggal</p>
                                    <p class="mt-1 text-sm font-bold text-slate-900 dark:text-slate-100">
                                        {{ \Carbon\Carbon::parse($task->task_date)->format('d-m-Y') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                            <h3 class="font-extrabold text-gray-900 dark:text-gray-100">
                                Panduan Status
                            </h3>

                            <div class="mt-5 space-y-3">
                                <div class="flex items-start gap-3">
                                    <span class="mt-1 w-3 h-3 rounded-full bg-blue-500"></span>
                                    <div>
                                        <p class="text-sm font-bold text-gray-900 dark:text-gray-100">Pending</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            Tugas baru dibuat dan belum dikerjakan.
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <span class="mt-1 w-3 h-3 rounded-full bg-yellow-500"></span>
                                    <div>
                                        <p class="text-sm font-bold text-gray-900 dark:text-gray-100">Proses</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            Tugas sedang dikerjakan oleh karyawan.
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <span class="mt-1 w-3 h-3 rounded-full bg-green-500"></span>
                                    <div>
                                        <p class="text-sm font-bold text-gray-900 dark:text-gray-100">Selesai</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            Tugas sudah diselesaikan.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-red-50 dark:bg-red-900/20 rounded-3xl border border-red-100 dark:border-red-900/40 p-6">
                            <h3 class="font-extrabold text-red-700 dark:text-red-300">
                                Zona Hapus
                            </h3>

                            <p class="mt-2 text-sm text-red-600 dark:text-red-300">
                                Gunakan tombol hapus hanya jika tugas benar-benar tidak dibutuhkan.
                            </p>

                            <form method="POST"
                                  action="{{ route('manager.tasks.destroy', $task->id) }}"
                                  onsubmit="return confirm('Yakin ingin menghapus tugas ini?');"
                                  class="mt-5">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-red-600 text-white text-sm font-bold hover:bg-red-700 transition">
                                    Hapus Tugas
                                </button>
                            </form>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>