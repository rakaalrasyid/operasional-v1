<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-100">
                    Report Kerja
                </h2>

                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Kirim foto hasil kerja dan deskripsi pekerjaan.
                </p>
            </div>

            <a href="<?php echo e(route('employee.dashboard')); ?>"
               class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition">
                Kembali
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 px-4">

            <?php if(session('success')): ?>
                <div class="mb-5 p-4 bg-green-100 text-green-700 rounded-2xl border border-green-200">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-600 via-indigo-700 to-slate-950 p-8 text-white shadow-xl animate-fade-up">
                <div class="absolute -top-24 -right-24 w-72 h-72 bg-cyan-400 rounded-full blur-3xl opacity-30 animate-float-soft"></div>
                <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-indigo-400 rounded-full blur-3xl opacity-30 animate-float-soft"></div>

                <div class="relative">
                    <p class="text-sm text-blue-100">
                        OPERASIONAL V1
                    </p>

                    <h1 class="mt-2 text-3xl font-extrabold">
                        Kirim Report Kerja
                    </h1>

                    <p class="mt-3 text-blue-100 max-w-2xl">
                        Pilih maksimal 100 foto, lalu tulis deskripsi pekerjaan.
                    </p>
                </div>
            </div>

            <div class="mt-6 bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 sm:p-8"
                 x-data="{
                    previews: [],
                    fileNames: [],
                    totalFiles: 0,
                    maxPreview: 12,

                    handleFiles(event) {
                        this.previews = [];
                        this.fileNames = [];

                        const files = Array.from(event.target.files);
                        this.totalFiles = files.length;

                        files.slice(0, this.maxPreview).forEach(file => {
                            this.fileNames.push(file.name);

                            const reader = new FileReader();

                            reader.onload = e => {
                                this.previews.push(e.target.result);
                            };

                            reader.readAsDataURL(file);
                        });
                    }
                 }">

                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                        Form Report
                    </h3>

                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Upload foto hasil kerja. Maksimal 100 foto, 5 MB per foto.
                    </p>
                </div>

                <form method="POST" action="<?php echo e(route('employee.reports.store')); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>

                    <div class="mb-6">
                        <label class="block mb-2 text-sm font-bold text-gray-700 dark:text-gray-200">
                            Foto Report
                        </label>

                        <label class="block rounded-3xl border-2 border-dashed border-gray-300 dark:border-gray-700 p-6 cursor-pointer hover:border-blue-500 hover:bg-blue-50 dark:hover:bg-gray-900 transition">
                            <input type="file"
                                   name="photos[]"
                                   accept="image/*"
                                   multiple
                                   class="hidden"
                                   required
                                   x-on:change="handleFiles($event)">

                            <template x-if="totalFiles === 0">
                                <div class="text-center">
                                    <div class="mx-auto w-16 h-16 rounded-3xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center">
                                        <svg class="w-8 h-8 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5V6.75A2.25 2.25 0 0 1 5.25 4.5h13.5A2.25 2.25 0 0 1 21 6.75v10.5A2.25 2.25 0 0 1 18.75 19.5H5.25A2.25 2.25 0 0 1 3 17.25v-.75Zm3.75-6 2.25 2.25 3.75-4.5 4.5 6H6.75Z" />
                                        </svg>
                                    </div>

                                    <p class="mt-4 font-bold text-gray-900 dark:text-gray-100">
                                        Klik untuk memilih foto
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                        Bisa pilih banyak foto sekaligus.
                                    </p>
                                </div>
                            </template>

                            <template x-if="totalFiles > 0">
                                <div>
                                    <div class="mb-5 rounded-2xl bg-blue-50 dark:bg-blue-900/30 p-4">
                                        <p class="text-sm font-bold text-blue-700 dark:text-blue-300">
                                            <span x-text="totalFiles"></span> foto dipilih
                                        </p>

                                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                            Preview hanya menampilkan 12 foto pertama agar halaman tetap rapi.
                                        </p>
                                    </div>

                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                        <template x-for="(preview, index) in previews" :key="index">
                                            <div class="rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900">
                                                <img x-bind:src="preview"
                                                     alt="Preview Foto"
                                                     class="w-full h-32 object-cover">

                                                <div class="p-3">
                                                    <p class="text-xs font-semibold text-gray-700 dark:text-gray-200 truncate"
                                                       x-text="fileNames[index]"></p>
                                                </div>
                                            </div>
                                        </template>
                                    </div>

                                    <template x-if="totalFiles > maxPreview">
                                        <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">
                                            Dan <strong x-text="totalFiles - maxPreview"></strong> foto lainnya.
                                        </p>
                                    </template>

                                    <p class="mt-4 text-sm text-blue-600 font-semibold">
                                        Klik area ini untuk mengganti pilihan foto.
                                    </p>
                                </div>
                            </template>
                        </label>

                        <?php $__errorArgs = ['photos'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600">
                                <?php echo e($message); ?>

                            </p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                        <?php $__errorArgs = ['photos.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600">
                                <?php echo e($message); ?>

                            </p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-6">
                        <label class="block mb-2 text-sm font-bold text-gray-700 dark:text-gray-200">
                            Deskripsi Kerja
                        </label>

                        <textarea name="description"
                                  rows="6"
                                  class="w-full rounded-2xl border-gray-300 dark:bg-gray-900 dark:text-gray-200 focus:border-blue-500 focus:ring-blue-500"
                                  placeholder="Tulis pekerjaan yang sudah dilakukan..."
                                  required><?php echo e(old('description')); ?></textarea>

                        <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600">
                                <?php echo e($message); ?>

                            </p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <button type="submit"
                            class="w-full px-5 py-3 rounded-xl bg-blue-600 text-white font-bold hover:bg-blue-700 transition">
                        Kirim Report
                    </button>
                </form>
            </div>

        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\Users\rakaa\Herd\operasional-v1\resources\views/employee/reports/index.blade.php ENDPATH**/ ?>