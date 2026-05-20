<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-100">
                    Buat Tugas
                </h2>

                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Tambahkan tugas baru untuk karyawan.
                </p>
            </div>

            <a href="{{ route('manager.tasks.index') }}"
               class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-gray-900 text-white text-sm font-semibold hover:bg-gray-800 transition duration-300 hover:-translate-y-1">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 px-4">

            <div class="relative overflow-hidden mb-6 rounded-3xl bg-gradient-to-br from-blue-600 via-indigo-700 to-slate-950 p-8 text-white shadow-xl animate-fade-up">
                <div class="absolute -top-24 -right-24 w-72 h-72 bg-cyan-400 rounded-full blur-3xl opacity-30 animate-float-soft"></div>
                <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-indigo-400 rounded-full blur-3xl opacity-30 animate-float-soft"></div>

                <div class="relative">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/10 text-sm text-blue-100">
                        <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                        Form Tugas Manager
                    </div>

                    <h1 class="mt-5 text-3xl font-extrabold">
                        Form Tugas Baru
                    </h1>

                    <p class="mt-3 text-blue-100 max-w-2xl">
                        Pilih karyawan, isi judul, deskripsi, dan tanggal tugas.
                    </p>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 sm:p-8 animate-fade-up" style="animation-delay: .15s;">
                <form method="POST" action="{{ route('manager.tasks.store') }}">
                    @csrf

                    <div class="mb-5 animate-fade-up" style="animation-delay: .2s;">
                        <label class="block mb-2 text-sm font-bold text-gray-700 dark:text-gray-200">
                            Karyawan
                        </label>

                        <select name="employee_id"
                                class="w-full rounded-2xl border-gray-300 dark:bg-gray-900 dark:text-gray-200 focus:border-blue-500 focus:ring-blue-500"
                                required>
                            <option value="">
                                Pilih karyawan
                            </option>

                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->name }} - {{ $employee->email }}
                                </option>
                            @endforeach
                        </select>

                        @error('employee_id')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="mb-5 animate-fade-up" style="animation-delay: .25s;">
                        <label class="block mb-2 text-sm font-bold text-gray-700 dark:text-gray-200">
                            Judul Tugas
                        </label>

                        <input type="text"
                               name="title"
                               value="{{ old('title') }}"
                               class="w-full rounded-2xl border-gray-300 dark:bg-gray-900 dark:text-gray-200 focus:border-blue-500 focus:ring-blue-500"
                               placeholder="Contoh: Cek stok barang"
                               required>

                        @error('title')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="mb-5 animate-fade-up" style="animation-delay: .3s;">
                        <label class="block mb-2 text-sm font-bold text-gray-700 dark:text-gray-200">
                            Deskripsi
                        </label>

                        <textarea name="description"
                                  rows="6"
                                  class="w-full rounded-2xl border-gray-300 dark:bg-gray-900 dark:text-gray-200 focus:border-blue-500 focus:ring-blue-500"
                                  placeholder="Tulis instruksi tugas dengan jelas..."
                                  required>{{ old('description') }}</textarea>

                        @error('description')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="mb-6 animate-fade-up" style="animation-delay: .35s;">
                        <label class="block mb-2 text-sm font-bold text-gray-700 dark:text-gray-200">
                            Tanggal Tugas
                        </label>

                        <input type="date"
                               name="task_date"
                               value="{{ old('task_date', now()->toDateString()) }}"
                               class="w-full rounded-2xl border-gray-300 dark:bg-gray-900 dark:text-gray-200 focus:border-blue-500 focus:ring-blue-500"
                               required>

                        @error('task_date')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 animate-fade-up" style="animation-delay: .4s;">
                        <button type="submit"
                                class="w-full sm:w-auto px-6 py-3 rounded-xl bg-blue-600 text-white font-bold hover:bg-blue-700 hover:-translate-y-1 hover:shadow-lg transition duration-300">
                            Simpan Tugas
                        </button>

                        <a href="{{ route('manager.tasks.index') }}"
                           class="w-full sm:w-auto inline-flex justify-center px-6 py-3 rounded-xl bg-gray-100 text-gray-700 font-bold hover:bg-gray-200 transition duration-300">
                            Batal
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>