<nav x-data="{ open: false }">
    <?php
        $user = Auth::user();

        $pendingVerificationCount = 0;

        if ($user && $user->role === 'admin') {
            $pendingVerificationCount = \App\Models\User::where('role', 'karyawan')
                ->where('account_status', 'pending')
                ->count();
        }

        $adminMenuItems = [
            [
                'label' => 'Dashboard',
                'route' => 'admin.dashboard',
                'active' => 'admin.dashboard',
                'icon' => '🏠',
            ],
            [
                'label' => 'Kelola Users',
                'route' => 'admin.users.index',
                'active' => 'admin.users.*',
                'icon' => '👥',
            ],
            [
                'label' => 'Verifikasi Akun',
                'route' => 'admin.account-verifications.index',
                'active' => 'admin.account-verifications.*',
                'icon' => '🔔',
                'badge' => $pendingVerificationCount,
            ],
            [
                'label' => 'Lokasi Kantor',
                'route' => 'admin.office-location.edit',
                'active' => 'admin.office-location.*',
                'icon' => '📍',
            ],
            [
                'label' => 'Tugas',
                'route' => 'manager.tasks.index',
                'active' => 'manager.tasks.*',
                'icon' => '📋',
            ],
            [
                'label' => 'Report',
                'route' => 'manager.reports.index',
                'active' => 'manager.reports.*',
                'icon' => '📝',
            ],
            [
                'label' => 'Absensi',
                'route' => 'manager.attendances.index',
                'active' => 'manager.attendances.*',
                'icon' => '🕒',
            ],
            [
                'label' => 'Data Karyawan',
                'route' => 'manager.employees.index',
                'active' => 'manager.employees.*',
                'icon' => '🧑‍💼',
            ],
        ];

        $managerMenuItems = [
            [
                'label' => 'Dashboard',
                'route' => 'manager.dashboard',
                'active' => 'manager.dashboard',
                'icon' => '🏠',
            ],
            [
                'label' => 'Kelola Tugas',
                'route' => 'manager.tasks.index',
                'active' => 'manager.tasks.*',
                'icon' => '📋',
            ],
            [
                'label' => 'Report Karyawan',
                'route' => 'manager.reports.index',
                'active' => 'manager.reports.*',
                'icon' => '📝',
            ],
            [
                'label' => 'Absensi Karyawan',
                'route' => 'manager.attendances.index',
                'active' => 'manager.attendances.*',
                'icon' => '📍',
            ],
            [
                'label' => 'Data Karyawan',
                'route' => 'manager.employees.index',
                'active' => 'manager.employees.*',
                'icon' => '👥',
            ],
        ];

        $employeeMenuItems = [
            [
                'label' => 'Dashboard',
                'route' => 'employee.dashboard',
                'active' => 'employee.dashboard',
                'icon' => '🏠',
            ],
            [
                'label' => 'Tugas Hari Ini',
                'route' => 'employee.tasks.index',
                'active' => 'employee.tasks.*',
                'icon' => '📋',
            ],
            [
                'label' => 'Absensi',
                'route' => 'employee.attendances.index',
                'active' => 'employee.attendances.*',
                'icon' => '📍',
            ],
            [
                'label' => 'Report Kerja',
                'route' => 'employee.reports.index',
                'active' => 'employee.reports.*',
                'icon' => '📝',
            ],
        ];

        $topMenuItems = [];

        if ($user && $user->role === 'manager') {
            $topMenuItems = $managerMenuItems;
        }

        if ($user && $user->role === 'karyawan') {
            $topMenuItems = $employeeMenuItems;
        }

        $roleLabel = '-';

        if ($user && $user->role === 'manager') {
            $roleLabel = 'Manager';
        }

        if ($user && $user->role === 'karyawan') {
            $roleLabel = 'Karyawan';
        }

        if ($user && $user->role === 'admin') {
            $roleLabel = 'Admin';
        }
    ?>

    <?php if($user && $user->role === 'admin'): ?>
        <aside class="hidden lg:flex fixed inset-y-0 left-0 z-40 w-72 bg-slate-950 text-white border-r border-slate-800 flex-col">
            <div class="h-20 px-6 flex items-center border-b border-slate-800">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center font-extrabold shadow-lg shadow-blue-600/30">
                        OP
                    </div>

                    <div>
                        <h1 class="font-extrabold text-lg leading-tight">
                            OPERASIONAL V1
                        </h1>

                        <p class="text-xs text-slate-400">
                            Admin Panel
                        </p>
                    </div>
                </a>
            </div>

            <div class="px-6 py-6 border-b border-slate-800">
                <div class="rounded-3xl bg-slate-900 border border-slate-800 p-5">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center font-extrabold text-xl">
                            <?php echo e(strtoupper(substr($user->name ?? 'A', 0, 1))); ?>

                        </div>

                        <div class="min-w-0">
                            <p class="font-extrabold text-white truncate">
                                <?php echo e($user->name ?? 'Admin'); ?>

                            </p>

                            <p class="text-xs text-slate-400 truncate">
                                <?php echo e($user->email ?? '-'); ?>

                            </p>

                            <span class="mt-2 inline-flex px-3 py-1 rounded-full bg-blue-600/20 text-blue-300 text-xs font-bold">
                                Admin
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto px-4 py-5">
                <div class="space-y-2">
                    <?php $__currentLoopData = $adminMenuItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route($item['route'])); ?>"
                           class="group flex items-center justify-between gap-3 px-4 py-3 rounded-2xl text-sm font-bold transition
                                  <?php echo e(request()->routeIs($item['active'])
                                      ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                                      : 'text-slate-300 hover:bg-slate-900 hover:text-white'); ?>">

                            <span class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl flex items-center justify-center
                                             <?php echo e(request()->routeIs($item['active'])
                                                 ? 'bg-white/20'
                                                 : 'bg-slate-900 group-hover:bg-slate-800'); ?>">
                                    <?php echo e($item['icon']); ?>

                                </span>

                                <span>
                                    <?php echo e($item['label']); ?>

                                </span>
                            </span>

                            <?php if(isset($item['badge']) && $item['badge'] > 0): ?>
                                <span class="inline-flex items-center justify-center min-w-6 h-6 px-2 rounded-full bg-red-500 text-white text-xs font-extrabold">
                                    <?php echo e($item['badge']); ?>

                                </span>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <div class="px-4 py-5 border-t border-slate-800 space-y-2">
                <a href="<?php echo e(route('profile.edit')); ?>"
                   class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-bold text-slate-300 hover:bg-slate-900 hover:text-white transition">
                    <span class="w-9 h-9 rounded-xl bg-slate-900 flex items-center justify-center">
                        ⚙️
                    </span>

                    Profile
                </a>

                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>

                    <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-bold text-red-300 hover:bg-red-500/10 hover:text-red-200 transition">
                        <span class="w-9 h-9 rounded-xl bg-red-500/10 flex items-center justify-center">
                            🚪
                        </span>

                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="lg:hidden bg-slate-950 border-b border-slate-800 text-white">
            <div class="px-4 h-16 flex items-center justify-between">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-blue-600 text-white flex items-center justify-center font-extrabold">
                        OP
                    </div>

                    <div>
                        <h1 class="font-extrabold text-sm leading-tight">
                            OPERASIONAL V1
                        </h1>

                        <p class="text-xs text-slate-400">
                            Admin Panel
                        </p>
                    </div>
                </a>

                <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-xl text-slate-200 hover:bg-slate-800 transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': ! open }"
                              class="inline-flex"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />

                        <path :class="{ 'hidden': ! open, 'inline-flex': open }"
                              class="hidden"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div :class="{ 'block': open, 'hidden': ! open }" class="hidden border-t border-slate-800">
                <div class="px-4 py-4 space-y-2">
                    <?php $__currentLoopData = $adminMenuItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route($item['route'])); ?>"
                           class="flex items-center justify-between gap-3 px-4 py-3 rounded-2xl text-sm font-bold transition
                                  <?php echo e(request()->routeIs($item['active'])
                                      ? 'bg-blue-600 text-white'
                                      : 'text-slate-300 hover:bg-slate-900 hover:text-white'); ?>">

                            <span class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-slate-900 flex items-center justify-center">
                                    <?php echo e($item['icon']); ?>

                                </span>

                                <?php echo e($item['label']); ?>

                            </span>

                            <?php if(isset($item['badge']) && $item['badge'] > 0): ?>
                                <span class="inline-flex items-center justify-center min-w-6 h-6 px-2 rounded-full bg-red-500 text-white text-xs font-extrabold">
                                    <?php echo e($item['badge']); ?>

                                </span>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="px-4 py-4 border-t border-slate-800">
                    <div class="mb-4">
                        <p class="font-bold text-white">
                            <?php echo e($user->name ?? 'Admin'); ?>

                        </p>

                        <p class="text-sm text-slate-400">
                            <?php echo e($user->email ?? '-'); ?>

                        </p>
                    </div>

                    <a href="<?php echo e(route('profile.edit')); ?>"
                       class="block px-4 py-3 rounded-2xl text-sm font-bold text-slate-300 hover:bg-slate-900 hover:text-white">
                        Profile
                    </a>

                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="mt-2">
                        <?php echo csrf_field(); ?>

                        <button type="submit"
                                class="w-full text-left px-4 py-3 rounded-2xl text-sm font-bold text-red-300 hover:bg-red-500/10">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="sticky top-0 z-40 bg-white/85 dark:bg-slate-950/85 backdrop-blur-xl border-b border-slate-200/80 dark:border-slate-800/80 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="h-20 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-3">
                            <div class="relative">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 text-white flex items-center justify-center font-extrabold shadow-lg shadow-blue-600/25">
                                    OP
                                </div>

                                <span class="absolute -right-1 -bottom-1 w-4 h-4 rounded-full bg-green-500 border-2 border-white dark:border-slate-950"></span>
                            </div>

                            <div class="hidden sm:block">
                                <h1 class="font-extrabold text-lg text-slate-900 dark:text-white leading-tight">
                                    OPERASIONAL V1
                                </h1>

                                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">
                                    <?php echo e($roleLabel); ?> Workspace
                                </p>
                            </div>
                        </a>
                    </div>

                    <div class="hidden xl:flex items-center justify-center flex-1">
                        <div class="inline-flex items-center gap-2 p-2 rounded-3xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
                            <?php $__currentLoopData = $topMenuItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(route($item['route'])); ?>"
                                   class="inline-flex items-center gap-2 px-4 py-3 rounded-2xl text-sm font-extrabold transition duration-200
                                          <?php echo e(request()->routeIs($item['active'])
                                              ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                                              : 'text-slate-600 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-800 hover:text-blue-600 dark:hover:text-white'); ?>">
                                    <span>
                                        <?php echo e($item['icon']); ?>

                                    </span>

                                    <span>
                                        <?php echo e($item['label']); ?>

                                    </span>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    <div class="hidden sm:flex items-center gap-3">
                        <?php if($user && $user->role === 'karyawan'): ?>
                            <a href="<?php echo e(route('employee.attendances.index')); ?>"
                               class="hidden lg:inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-orange-500 text-white text-sm font-extrabold hover:bg-orange-600 transition duration-200 hover:-translate-y-0.5 shadow-lg shadow-orange-500/20">
                                <span>📍</span>
                                Absensi
                            </a>
                        <?php endif; ?>

                        <?php if (isset($component)) { $__componentOriginaldf8083d4a852c446488d8d384bbc7cbe = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldf8083d4a852c446488d8d384bbc7cbe = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dropdown','data' => ['align' => 'right','width' => '56']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dropdown'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'right','width' => '56']); ?>
                             <?php $__env->slot('trigger', null, []); ?> 
                                <button class="inline-flex items-center gap-3 px-3 py-2 rounded-2xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:bg-slate-200 dark:hover:bg-slate-800 transition">
                                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center font-extrabold">
                                        <?php echo e(strtoupper(substr($user->name ?? 'U', 0, 1))); ?>

                                    </div>

                                    <div class="hidden lg:block text-left">
                                        <p class="text-sm font-extrabold text-slate-900 dark:text-white leading-tight">
                                            <?php echo e($user->name ?? 'User'); ?>

                                        </p>

                                        <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 leading-tight">
                                            <?php echo e($roleLabel); ?>

                                        </p>
                                    </div>

                                    <svg class="h-4 w-4 text-slate-500 dark:text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" />
                                    </svg>
                                </button>
                             <?php $__env->endSlot(); ?>

                             <?php $__env->slot('content', null, []); ?> 
                                <div class="px-4 py-4 border-b border-slate-100 dark:border-slate-700">
                                    <p class="font-extrabold text-slate-900 dark:text-white">
                                        <?php echo e($user->name ?? 'User'); ?>

                                    </p>

                                    <p class="text-sm text-slate-500 dark:text-slate-400">
                                        <?php echo e($user->email ?? '-'); ?>

                                    </p>

                                    <span class="mt-3 inline-flex px-3 py-1 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-200 text-xs font-bold">
                                        <?php echo e($roleLabel); ?>

                                    </span>
                                </div>

                                <?php if (isset($component)) { $__componentOriginal68cb1971a2b92c9735f83359058f7108 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal68cb1971a2b92c9735f83359058f7108 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dropdown-link','data' => ['href' => route('profile.edit')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dropdown-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('profile.edit'))]); ?>
                                    Profile
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal68cb1971a2b92c9735f83359058f7108)): ?>
<?php $attributes = $__attributesOriginal68cb1971a2b92c9735f83359058f7108; ?>
<?php unset($__attributesOriginal68cb1971a2b92c9735f83359058f7108); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal68cb1971a2b92c9735f83359058f7108)): ?>
<?php $component = $__componentOriginal68cb1971a2b92c9735f83359058f7108; ?>
<?php unset($__componentOriginal68cb1971a2b92c9735f83359058f7108); ?>
<?php endif; ?>

                                <form method="POST" action="<?php echo e(route('logout')); ?>">
                                    <?php echo csrf_field(); ?>

                                    <?php if (isset($component)) { $__componentOriginal68cb1971a2b92c9735f83359058f7108 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal68cb1971a2b92c9735f83359058f7108 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dropdown-link','data' => ['href' => route('logout'),'onclick' => 'event.preventDefault(); this.closest(\'form\').submit();']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dropdown-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('logout')),'onclick' => 'event.preventDefault(); this.closest(\'form\').submit();']); ?>
                                        Logout
                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal68cb1971a2b92c9735f83359058f7108)): ?>
<?php $attributes = $__attributesOriginal68cb1971a2b92c9735f83359058f7108; ?>
<?php unset($__attributesOriginal68cb1971a2b92c9735f83359058f7108); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal68cb1971a2b92c9735f83359058f7108)): ?>
<?php $component = $__componentOriginal68cb1971a2b92c9735f83359058f7108; ?>
<?php unset($__componentOriginal68cb1971a2b92c9735f83359058f7108); ?>
<?php endif; ?>
                                </form>
                             <?php $__env->endSlot(); ?>
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldf8083d4a852c446488d8d384bbc7cbe)): ?>
<?php $attributes = $__attributesOriginaldf8083d4a852c446488d8d384bbc7cbe; ?>
<?php unset($__attributesOriginaldf8083d4a852c446488d8d384bbc7cbe); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldf8083d4a852c446488d8d384bbc7cbe)): ?>
<?php $component = $__componentOriginaldf8083d4a852c446488d8d384bbc7cbe; ?>
<?php unset($__componentOriginaldf8083d4a852c446488d8d384bbc7cbe); ?>
<?php endif; ?>
                    </div>

                    <div class="flex items-center gap-2 xl:hidden">
                        <button @click="open = ! open"
                                class="inline-flex items-center justify-center p-3 rounded-2xl text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-900 hover:bg-slate-200 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800 transition">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path :class="{ 'hidden': open, 'inline-flex': ! open }"
                                      class="inline-flex"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M4 6h16M4 12h16M4 18h16" />

                                <path :class="{ 'hidden': ! open, 'inline-flex': open }"
                                      class="hidden"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div :class="{ 'block': open, 'hidden': ! open }" class="hidden xl:hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 space-y-3">
                    <?php $__currentLoopData = $topMenuItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route($item['route'])); ?>"
                           class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-extrabold transition
                                  <?php echo e(request()->routeIs($item['active'])
                                      ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                                      : 'text-slate-700 dark:text-slate-300 bg-slate-100 dark:bg-slate-900 hover:bg-slate-200 dark:hover:bg-slate-800'); ?>">
                            <span class="w-10 h-10 rounded-xl flex items-center justify-center
                                         <?php echo e(request()->routeIs($item['active'])
                                             ? 'bg-white/20'
                                             : 'bg-white dark:bg-slate-800'); ?>">
                                <?php echo e($item['icon']); ?>

                            </span>

                            <span>
                                <?php echo e($item['label']); ?>

                            </span>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <div class="pt-4 border-t border-slate-200 dark:border-slate-800">
                        <div class="flex items-center gap-4 px-4 py-3 rounded-2xl bg-slate-100 dark:bg-slate-900">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center font-extrabold">
                                <?php echo e(strtoupper(substr($user->name ?? 'U', 0, 1))); ?>

                            </div>

                            <div class="min-w-0">
                                <p class="font-extrabold text-slate-900 dark:text-white truncate">
                                    <?php echo e($user->name ?? 'User'); ?>

                                </p>

                                <p class="text-sm text-slate-500 dark:text-slate-400 truncate">
                                    <?php echo e($user->email ?? '-'); ?>

                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3 mt-3">
                            <a href="<?php echo e(route('profile.edit')); ?>"
                               class="inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-slate-100 dark:bg-slate-900 text-slate-700 dark:text-slate-300 text-sm font-extrabold hover:bg-slate-200 dark:hover:bg-slate-800 transition">
                                Profile
                            </a>

                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>

                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-200 text-sm font-extrabold hover:bg-red-100 dark:hover:bg-red-900/40 transition">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</nav><?php /**PATH C:\Users\rakaa\Herd\operasional-v1\resources\views/layouts/navigation.blade.php ENDPATH**/ ?>