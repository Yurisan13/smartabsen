<div class="min-h-screen overflow-hidden bg-gradient-to-br from-cyan-500 to-blue-600 text-white">
    <div class="absolute inset-0 bg-grid-dots bg-[length:24px_24px]"></div>
    <div class="relative mx-auto grid min-h-screen max-w-7xl grid-cols-1 lg:grid-cols-2">
        <section class="hidden flex-col justify-between px-10 py-12 lg:flex">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-500 shadow-teal">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <div>
                    <p class="font-display text-2xl font-bold">SmartAbsen</p>
                    <p class="text-sm text-teal-100">Sistem Absensi Sekolah</p>
                </div>
            </div>

            <div class="max-w-xl animate-fade-up">
                <h1 class="font-display text-5xl font-extrabold leading-tight tracking-tight">
                    Kelola absensi dengan wajah, data real-time, dan laporan rapi.
                </h1>
                <p class="mt-6 text-lg leading-8 text-slate-200">
                    Masuk sebagai administrator atau operator untuk memantau kehadiran siswa dan guru, mengelola data master, serta mengunduh laporan absensi.
                </p>
            </div>

            <div class="grid grid-cols-3 gap-4 text-sm text-slate-100">
                <div class="bg-white/20 backdrop-blur-md rounded-2xl border border-white/30 p-4">
                    <p class="text-2xl font-bold text-white">QR</p>
                    <p class="mt-1">Absensi cepat</p>
                </div>
                <div class="bg-white/20 backdrop-blur-md rounded-2xl border border-white/30 p-4">
                    <p class="text-2xl font-bold text-white">Face</p>
                    <p class="mt-1">Pengenalan wajah</p>
                </div>
                <div class="bg-white/20 backdrop-blur-md rounded-2xl border border-white/30 p-4">
                    <p class="text-2xl font-bold text-white">PDF</p>
                    <p class="mt-1">Laporan siap cetak</p>
                </div>
            </div>
        </section>

        <section class="flex min-h-screen items-center justify-center px-5 py-10 sm:px-8 lg:px-12">
            <div class="w-full max-w-md animate-fade-up stagger-2" data-shakeable>
                <div class="mb-8 text-center lg:hidden">
                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-teal-500 shadow-teal">
                        <svg class="h-9 w-9" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h1 class="font-display text-3xl font-bold">SmartAbsen</h1>
                    <p class="mt-2 text-sm text-teal-100">Sistem Absensi Wajah Sekolah</p>
                </div>

                <div class="bg-white p-6 shadow-2xl rounded-3xl sm:p-8">
                    <div class="mb-7">
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-teal-600">Masuk Panel</p>
                        <h2 class="mt-2 font-display text-3xl font-bold text-slate-800">Selamat datang</h2>
                        <p class="mt-2 text-sm text-slate-500">Gunakan akun admin atau operator untuk melanjutkan.</p>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('status')): ?>
                        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                            <?php echo e(session('status')); ?>

                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <form wire:submit.prevent="login" method="POST" action="<?php echo e(route('login')); ?>" class="space-y-5">
                        <?php echo csrf_field(); ?>
                        <div>
                            <label for="email" class="label text-slate-700 label-required">Email</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12H8m8 0l-8 5V7l8 5zm5-7H3a2 2 0 00-2 2v10a2 2 0 002 2h18a2 2 0 002-2V7a2 2 0 00-2-2z" />
                                    </svg>
                                </span>
                                <input id="email" name="email" type="email" wire:model="email" class="input pl-12" autocomplete="username" placeholder="admin@smartabsen.sch.id" autofocus>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="error-msg"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div>
                            <label for="password" class="label text-slate-700 label-required">Password</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </span>
                                <input id="password" name="password" type="<?php echo e($showPass ? 'text' : 'password'); ?>" wire:model="password" class="input pl-12 pr-12" autocomplete="current-password" placeholder="Masukkan password">
                                <button type="button" wire:click="togglePass" class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 transition hover:text-teal-500" aria-label="Tampilkan atau sembunyikan password">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showPass): ?>
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 012.085-3.368m3.255-2.179A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.543 7a9.971 9.971 0 01-4.132 5.411M15 12a3 3 0 11-6 0 3 3 0 016 0zm6 9L3 3" />
                                        </svg>
                                    <?php else: ?>
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </button>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="error-msg"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <label for="remember" class="inline-flex items-center gap-2 text-sm text-slate-600">
                                <input id="remember" name="remember" type="checkbox" wire:model.live="remember" class="rounded border-slate-300 text-teal-500 focus:ring-teal-500">
                                <span>Ingat saya</span>
                            </label>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('password.request')): ?>
                                <a class="text-sm font-semibold text-teal-600 transition hover:text-teal-800 hover:underline" href="<?php echo e(route('password.request')); ?>">
                                    Lupa password?
                                </a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <button type="submit" wire:loading.attr="disabled" wire:target="login" class="btn btn-xl btn-primary w-full" aria-label="Masuk ke dashboard SmartAbsen">
                            <svg wire:loading wire:target="login" class="h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                            <span wire:loading.remove wire:target="login">Masuk</span>
                            <span wire:loading wire:target="login">Memproses...</span>
                        </button>
                    </form>
                </div>

                <p class="mt-6 text-center text-sm text-slate-300">
                    &copy; <?php echo e(date('Y')); ?> SmartAbsen. Semua hak dilindungi.
                </p>
            </div>
        </section>
    </div>
</div>
<?php /**PATH C:\laragon\www\smartabsen\resources\views/livewire/auth/login-form.blade.php ENDPATH**/ ?>