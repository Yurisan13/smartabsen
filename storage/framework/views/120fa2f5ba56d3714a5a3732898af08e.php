<div wire:poll.30s="loadData" class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="animate-fade-up">
            <div class="flex flex-wrap items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="font-medium text-teal-600 hover:underline">Dashboard</a>
                <span>/</span>
                <span>Ringkasan</span>
            </div>
            <h1 class="mt-3 font-display text-3xl font-bold text-navy-800 dark:text-white">
                Selamat <?php echo e(now()->hour < 11 ? 'pagi' : (now()->hour < 15 ? 'siang' : (now()->hour < 18 ? 'sore' : 'malam'))); ?>, <?php echo e(auth()->user()->name); ?>

            </h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400"><?php echo e($tanggal); ?></p>
        </div>

        <div class="card flex items-center justify-between gap-5 p-4 animate-fade-up stagger-1 sm:min-w-80">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Waktu Sekolah</p>
                <div x-data="{
                    jam: '',
                    init() {
                        const update = () => {
                            this.jam = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                        };
                        update();
                        setInterval(update, 1000);
                    }
                }" class="mt-1 font-mono text-2xl font-bold tabular-nums text-navy-800 dark:text-white" x-text="jam"></div>
            </div>
            <div class="flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                <span class="relative flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                </span>
                Live
            </div>
        </div>
    </div>

    <div wire:loading.flex wire:target="loadData" class="fixed inset-x-0 top-0 z-[180] items-center justify-center bg-teal-500 py-2 text-sm font-semibold text-white shadow-teal">
        Memperbarui data dashboard...
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card-hover p-6 animate-fade-up stagger-1">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Siswa</p>
                    <p class="mt-2 font-display text-3xl font-bold text-navy-800 dark:text-white"><?php echo e(number_format($stats['totalStudents'] ?? 0, 0, ',', '.')); ?></p>
                    <p class="mt-1 text-xs text-slate-400"><?php echo e($stats['studentsWithFace'] ?? 0); ?> wajah terdaftar</p>
                </div>
                <div class="rounded-2xl bg-navy-100 p-3 text-navy-600 dark:bg-navy-700/60 dark:text-navy-100">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" /></svg>
                </div>
            </div>
        </div>

        <div class="card-hover p-6 animate-fade-up stagger-2">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Guru</p>
                    <p class="mt-2 font-display text-3xl font-bold text-navy-800 dark:text-white"><?php echo e(number_format($stats['totalTeachers'] ?? 0, 0, ',', '.')); ?></p>
                    <p class="mt-1 text-xs text-slate-400"><?php echo e($stats['teachersWithFace'] ?? 0); ?> wajah terdaftar</p>
                </div>
                <div class="rounded-2xl bg-teal-100 p-3 text-teal-600 dark:bg-teal-900/30 dark:text-teal-300">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                </div>
            </div>
        </div>

        <div class="card-hover p-6 animate-fade-up stagger-3">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Hadir Hari Ini</p>
                    <p class="mt-2 font-display text-3xl font-bold text-navy-800 dark:text-white"><?php echo e(number_format($stats['totalPresentToday'] ?? 0, 0, ',', '.')); ?></p>
                    <p class="mt-1 text-xs text-amber-500"><?php echo e($stats['totalLateToday'] ?? 0); ?> terlambat</p>
                </div>
                <div class="rounded-2xl bg-emerald-100 p-3 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-300">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
            </div>
        </div>

        <div class="card-hover p-6 animate-fade-up stagger-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Status Absensi</p>
                    <p class="mt-2 font-display text-2xl font-bold <?php echo e($attendanceEnabled ? 'text-emerald-600 dark:text-emerald-300' : 'text-red-600 dark:text-red-300'); ?>">
                        <?php echo e($attendanceEnabled ? 'AKTIF' : 'NONAKTIF'); ?>

                    </p>
                    <p class="mt-1 text-xs text-slate-400">Radius: <?php echo e($geofenceRadius); ?>m</p>
                </div>
                <div class="rounded-2xl <?php echo e($attendanceEnabled ? 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-300' : 'bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-300'); ?> p-3">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622z" /></svg>
                </div>
            </div>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($stats['totalPendingPermissions'] ?? 0) > 0): ?>
        <div class="card border-amber-200 bg-amber-50 p-4 animate-fade-up dark:border-amber-700/50 dark:bg-amber-900/20">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-amber-100 text-amber-600 dark:bg-amber-900/50 dark:text-amber-300">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    </div>
                    <div>
                        <p class="font-semibold text-amber-900 dark:text-amber-100">Ada permohonan izin menunggu persetujuan</p>
                        <p class="text-sm text-amber-700 dark:text-amber-200"><?php echo e($stats['pendingStudentPermissions'] ?? 0); ?> siswa dan <?php echo e($stats['pendingTeacherPermissions'] ?? 0); ?> guru menunggu.</p>
                    </div>
                </div>
                <a href="<?php echo e(route('admin.permissions.index', ['type' => 'student'])); ?>" class="btn btn-sm btn-navy" wire:navigate>Lihat Permohonan</a>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <div class="card p-6 animate-fade-up stagger-1">
                <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="font-display text-lg font-bold text-navy-800 dark:text-white">Tren Kehadiran 7 Hari Terakhir</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Perbandingan kehadiran siswa dan guru.</p>
                    </div>
                    <div class="flex items-center gap-1.5 text-xs text-slate-400">
                        <span class="relative flex h-2 w-2"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-teal-400 opacity-75"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-teal-500"></span></span>
                        Update tiap 30 detik
                    </div>
                </div>
                <?php
                    $maxValue = max(collect($weeklyTrend)->max('students') ?? 0, collect($weeklyTrend)->max('teachers') ?? 0, 1);
                ?>
                <div class="flex h-40 items-end gap-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $weeklyTrend; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php
                            $studentHeight = $day['students'] > 0 ? ($day['students'] / $maxValue * 100) : 4;
                            $teacherHeight = $day['teachers'] > 0 ? ($day['teachers'] / $maxValue * 100) : 4;
                        ?>
                        <div class="flex flex-1 flex-col items-center gap-2" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'trend-'.e($index).''; ?>wire:key="trend-<?php echo e($index); ?>">
                            <div class="flex h-28 w-full items-end gap-1 rounded-xl bg-slate-50 p-1 dark:bg-navy-900/60">
                                <div class="flex-1 rounded-t-lg bg-navy-500 transition-all duration-700" style="height: <?php echo e($studentHeight); ?>%"></div>
                                <div class="flex-1 rounded-t-lg bg-teal-500 transition-all duration-700" style="height: <?php echo e($teacherHeight); ?>%"></div>
                            </div>
                            <span class="text-xs font-medium text-slate-400"><?php echo e($day['date']); ?></span>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
                <div class="mt-5 flex items-center justify-center gap-6 text-xs text-slate-500 dark:text-slate-400">
                    <span class="inline-flex items-center gap-2"><span class="h-3 w-3 rounded bg-navy-500"></span>Siswa</span>
                    <span class="inline-flex items-center gap-2"><span class="h-3 w-3 rounded bg-teal-500"></span>Guru</span>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 2xl:grid-cols-2">
                <?php echo $__env->make('livewire.dashboard.partials.recent-list', ['title' => 'Absensi Siswa Hari Ini', 'items' => $recentStudentAttendances, 'total' => $stats['totalStudents'] ?? 0, 'present' => $stats['studentsPresentToday'] ?? 0, 'href' => route('admin.students.index'), 'type' => 'student'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php echo $__env->make('livewire.dashboard.partials.recent-list', ['title' => 'Absensi Guru Hari Ini', 'items' => $recentTeacherAttendances, 'total' => $stats['totalTeachers'] ?? 0, 'present' => $stats['teachersPresentToday'] ?? 0, 'href' => route('admin.teachers.index'), 'type' => 'teacher'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card p-6 animate-fade-up stagger-2">
                <h2 class="mb-4 font-display text-lg font-bold text-navy-800 dark:text-white">Kehadiran per Kelas</h2>
                <div class="space-y-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $attendanceByClass; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $className => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php ($percent = $data['total'] > 0 ? round($data['present'] / $data['total'] * 100) : 0); ?>
                        <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'class-'.e($className).''; ?>wire:key="class-<?php echo e($className); ?>">
                            <div class="mb-1.5 flex items-center justify-between text-sm">
                                <span class="font-medium text-slate-700 dark:text-slate-300"><?php echo e($className); ?></span>
                                <span class="text-slate-400"><?php echo e($data['present']); ?>/<?php echo e($data['total']); ?></span>
                            </div>
                            <div class="h-2.5 overflow-hidden rounded-full bg-slate-100 dark:bg-navy-700">
                                <div class="h-full rounded-full bg-teal-500 transition-all duration-700" style="width: <?php echo e($percent); ?>%"></div>
                            </div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <p class="text-sm text-slate-400">Belum ada data kelas.</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <div class="card p-6 animate-fade-up stagger-3">
                <h2 class="mb-4 font-display text-lg font-bold text-navy-800 dark:text-white">Statistik Bulan Ini</h2>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Siswa' => $studentAttendanceThisMonth, 'Guru' => $teacherAttendanceThisMonth]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $summary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="<?php echo e($loop->first ? 'mb-5' : ''); ?>">
                        <p class="mb-2 text-sm font-semibold text-slate-600 dark:text-slate-300"><?php echo e($label); ?></p>
                        <div class="grid grid-cols-5 gap-2 text-center">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['hadir' => 'H', 'terlambat' => 'T', 'izin' => 'I', 'sakit' => 'S', 'alpha' => 'A']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status => $short): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <div class="rounded-xl bg-slate-50 p-2 dark:bg-navy-900/60" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'month-'.e($label).'-'.e($status).''; ?>wire:key="month-<?php echo e($label); ?>-<?php echo e($status); ?>">
                                    <p class="text-sm font-bold text-navy-800 dark:text-white"><?php echo e($summary[$status] ?? 0); ?></p>
                                    <p class="mt-1 text-xs text-slate-400"><?php echo e($short); ?></p>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>

            <div class="card p-6 animate-fade-up stagger-4">
                <h2 class="mb-4 font-display text-lg font-bold text-navy-800 dark:text-white">Aksi Cepat</h2>
                <div class="space-y-2">
                    <a href="<?php echo e(route('admin.settings.edit')); ?>" wire:navigate class="flex items-center gap-3 rounded-xl p-3 transition hover:bg-slate-50 dark:hover:bg-navy-700/40">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-navy-100 text-navy-600 dark:bg-navy-700 dark:text-white">⚙</span>
                        <span class="text-sm font-semibold text-slate-700 dark:text-slate-200">Pengaturan Sekolah</span>
                    </a>
                    <a href="<?php echo e(route('admin.permissions.index', ['type' => 'student'])); ?>" wire:navigate class="flex items-center gap-3 rounded-xl p-3 transition hover:bg-slate-50 dark:hover:bg-navy-700/40">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-600 dark:bg-amber-900/30 dark:text-amber-300">!</span>
                        <span class="flex-1 text-sm font-semibold text-slate-700 dark:text-slate-200">Permohonan Izin</span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($stats['totalPendingPermissions'] ?? 0) > 0): ?>
                            <span class="rounded-full bg-red-500 px-2 py-0.5 text-xs font-bold text-white"><?php echo e($stats['totalPendingPermissions']); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </a>
                    <a href="<?php echo e(route('admin.classes.index')); ?>" wire:navigate class="flex items-center gap-3 rounded-xl p-3 transition hover:bg-slate-50 dark:hover:bg-navy-700/40">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-100 text-teal-600 dark:bg-teal-900/30 dark:text-teal-300">▦</span>
                        <span class="text-sm font-semibold text-slate-700 dark:text-slate-200">Kelola Kelas</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\smartabsen\resources\views/livewire/dashboard/stats.blade.php ENDPATH**/ ?>