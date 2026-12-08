<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="animate-fade-up">
            <div class="flex flex-wrap items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="font-medium text-teal-600 hover:underline">Dashboard</a>
                <span>/</span>
                <span>Data Master</span>
                <span>/</span>
                <span>Guru</span>
            </div>
            <h1 class="mt-3 font-display text-3xl font-bold text-navy-800 dark:text-white">Data Guru</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Kelola data guru, status kepegawaian, dan registrasi wajah.</p>
        </div>

        <a href="<?php echo e(route('admin.teachers.create')); ?>" class="btn btn-md btn-primary animate-fade-up stagger-1" wire:navigate aria-label="Tambah data guru baru">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Guru
        </a>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card-hover p-5 animate-fade-up stagger-1">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Guru</p>
            <p class="mt-2 font-display text-3xl font-bold text-navy-800 dark:text-white"><?php echo e(number_format($totalGuru, 0, ',', '.')); ?></p>
        </div>
        <div class="card-hover p-5 animate-fade-up stagger-2">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Guru Aktif</p>
            <p class="mt-2 font-display text-3xl font-bold text-emerald-600 dark:text-emerald-300"><?php echo e(number_format($totalAktif, 0, ',', '.')); ?></p>
        </div>
        <div class="card-hover p-5 animate-fade-up stagger-3">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Wajah Terdaftar</p>
            <p class="mt-2 font-display text-3xl font-bold text-teal-600 dark:text-teal-300"><?php echo e(number_format($totalWajah, 0, ',', '.')); ?></p>
        </div>
        <div class="card-hover p-5 animate-fade-up stagger-4">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">PNS</p>
            <p class="mt-2 font-display text-3xl font-bold text-blue-600 dark:text-blue-300"><?php echo e(number_format($totalPns, 0, ',', '.')); ?></p>
        </div>
    </div>

    <div class="card p-5 animate-fade-up stagger-2">
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <label for="cari" class="label">Cari guru</label>
                <div class="relative">
                    <input id="cari" type="text" wire:model.live.debounce.400ms="cari" class="input pl-10" placeholder="Cari NIP, nama, atau email...">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" />
                        </svg>
                    </span>
                </div>
                <div wire:loading wire:target="cari" class="mt-2 inline-flex items-center gap-1 text-xs text-teal-500">
                    <svg class="h-3 w-3 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                    Memuat...
                </div>
            </div>

            <div class="lg:col-span-2">
                <label for="tipeFilter" class="label">Tipe</label>
                <select id="tipeFilter" wire:model.live="tipeFilter" class="input">
                    <option value="">Semua Tipe</option>
                    <option value="pns">PNS</option>
                    <option value="honorer">Honorer</option>
                    <option value="kontrak">Kontrak</option>
                </select>
            </div>

            <div class="lg:col-span-2">
                <label for="wajahFilter" class="label">Status Wajah</label>
                <select id="wajahFilter" wire:model.live="wajahFilter" class="input">
                    <option value="">Semua</option>
                    <option value="yes">Terdaftar</option>
                    <option value="no">Belum Terdaftar</option>
                </select>
            </div>

            <div class="lg:col-span-2">
                <label for="statusFilter" class="label">Status</label>
                <select id="statusFilter" wire:model.live="statusFilter" class="input">
                    <option value="">Semua</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Tidak Aktif</option>
                </select>
            </div>

            <div class="lg:col-span-1">
                <label for="perHalaman" class="label">Baris</label>
                <select id="perHalaman" wire:model.live="perHalaman" class="input">
                    <option value="10">10</option>
                    <option value="15">15</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
            </div>

            <div class="flex items-end lg:col-span-1">
                <button type="button" wire:click="resetFilter" wire:loading.attr="disabled" wire:target="resetFilter" class="btn btn-md btn-ghost w-full" aria-label="Reset filter guru">
                    Reset
                </button>
            </div>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($dipilih) > 0): ?>
        <div class="card border-teal-200 bg-teal-50 p-4 animate-slide-down dark:border-teal-700/50 dark:bg-teal-900/20">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm font-semibold text-teal-800 dark:text-teal-100"><?php echo e(count($dipilih)); ?> guru dipilih</p>
                <button type="button" wire:click="bulkHapus" wire:confirm="Yakin ingin menghapus semua guru yang dipilih?" wire:loading.attr="disabled" wire:target="bulkHapus" class="btn btn-sm btn-danger" aria-label="Hapus guru terpilih">
                    <svg wire:loading wire:target="bulkHapus" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                    <span wire:loading.remove wire:target="bulkHapus">Hapus Terpilih</span>
                    <span wire:loading wire:target="bulkHapus">Menghapus...</span>
                </button>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="card relative overflow-hidden animate-fade-up stagger-3">
        <div wire:loading.flex class="absolute inset-0 z-10 items-center justify-center bg-white/70 backdrop-blur-sm dark:bg-navy-900/70">
            <svg class="h-8 w-8 animate-spin text-teal-500" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px]">
                <thead class="bg-slate-50 dark:bg-navy-900/60">
                    <tr>
                        <th class="th w-12">
                            <input type="checkbox" wire:model.live="pilihSemua" class="rounded border-slate-300 text-teal-500 focus:ring-teal-500" aria-label="Pilih semua guru">
                        </th>
                        <th class="th cursor-pointer select-none" wire:click="sortKolom('name')">Guru <?php echo e($urutkan === 'name' ? ($arahUrut === 'asc' ? '↑' : '↓') : '↕'); ?></th>
                        <th class="th cursor-pointer select-none" wire:click="sortKolom('nip')">NIP <?php echo e($urutkan === 'nip' ? ($arahUrut === 'asc' ? '↑' : '↓') : '↕'); ?></th>
                        <th class="th">Mata Pelajaran</th>
                        <th class="th">Tipe</th>
                        <th class="th">Wali Kelas</th>
                        <th class="th">Wajah</th>
                        <th class="th">Status</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr class="tr-hover" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'guru-'.e($teacher->id).''; ?>wire:key="guru-<?php echo e($teacher->id); ?>">
                            <td class="td">
                                <input type="checkbox" wire:model.live="dipilih" value="<?php echo e($teacher->id); ?>" class="rounded border-slate-300 text-teal-500 focus:ring-teal-500" aria-label="Pilih <?php echo e($teacher->name); ?>">
                            </td>
                            <td class="td">
                                <div class="flex items-center gap-3">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($teacher->face_photo && Illuminate\Support\Facades\Storage::exists($teacher->face_photo)): ?>
                                        <img src="<?php echo e(Illuminate\Support\Facades\Storage::url($teacher->face_photo)); ?>" alt="Foto <?php echo e($teacher->name); ?>" class="h-11 w-11 rounded-full object-cover">
                                    <?php else: ?>
                                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-teal-100 text-teal-700 dark:bg-teal-900/30 dark:text-teal-300">
                                            <span class="text-sm font-bold"><?php echo e(strtoupper(substr($teacher->name, 0, 1))); ?></span>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-slate-800 dark:text-white"><?php echo e($teacher->name); ?></p>
                                        <p class="text-xs text-slate-400"><?php echo e($teacher->email ?? $teacher->phone ?? '-'); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="td font-mono"><?php echo e($teacher->nip ?? '-'); ?></td>
                            <td class="td"><?php echo e($teacher->subject); ?></td>
                            <td class="td">
                                <span class="badge <?php echo e($teacher->employee_type === 'pns' ? 'badge-izin' : ($teacher->employee_type === 'honorer' ? 'badge-terlambat' : 'badge-sakit')); ?>"><?php echo e($teacher->employee_type_label); ?></span>
                            </td>
                            <td class="td">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($teacher->homeroomClass): ?>
                                    <span class="inline-flex items-center gap-1 rounded-full bg-teal-50 px-2.5 py-0.5 text-xs font-semibold text-teal-700 dark:bg-teal-900/30 dark:text-teal-300">
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        <?php echo e($teacher->homeroomClass->name); ?>

                                    </span>
                                <?php else: ?>
                                    <span class="text-slate-400">—</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="td">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($teacher->has_face_registered): ?>
                                    <span class="badge badge-aktif">Terdaftar</span>
                                <?php else: ?>
                                    <span class="badge badge-terlambat">Belum</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="td">
                                <span class="badge <?php echo e($teacher->status === 'active' ? 'badge-aktif' : 'badge-nonaktif'); ?>"><?php echo e($teacher->status_label); ?></span>
                            </td>
                            <td class="td">
                                <div class="flex items-center justify-end gap-1.5">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$teacher->has_face_registered): ?>
                                        <a href="<?php echo e(route('admin.teachers.face-registration', $teacher->id)); ?>" class="btn btn-xs btn-outline" wire:navigate aria-label="Registrasi wajah <?php echo e($teacher->name); ?>">Wajah</a>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <a href="<?php echo e(route('admin.teachers.show', $teacher->id)); ?>" class="btn btn-xs btn-ghost" wire:navigate aria-label="Lihat detail <?php echo e($teacher->name); ?>">Detail</a>
                                    <a href="<?php echo e(route('admin.teachers.edit', $teacher->id)); ?>" class="btn btn-xs btn-ghost" wire:navigate aria-label="Edit <?php echo e($teacher->name); ?>">Edit</a>
                                    <button type="button" wire:click="hapus(<?php echo e($teacher->id); ?>)" wire:confirm="Yakin ingin menghapus guru ini?" wire:loading.attr="disabled" wire:target="hapus(<?php echo e($teacher->id); ?>)" class="btn btn-xs btn-danger" aria-label="Hapus <?php echo e($teacher->name); ?>">
                                        <span wire:loading.remove wire:target="hapus(<?php echo e($teacher->id); ?>)">Hapus</span>
                                        <span wire:loading wire:target="hapus(<?php echo e($teacher->id); ?>)">...</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="9">
                                <div class="flex flex-col items-center justify-center px-8 py-16 text-center">
                                    <svg class="mb-4 h-16 w-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <h3 class="text-lg font-semibold text-navy-700 dark:text-white">Tidak ada guru ditemukan</h3>
                                    <p class="mt-1 text-sm text-slate-400">Coba ubah filter atau tambahkan data guru baru.</p>
                                    <button type="button" wire:click="resetFilter" class="btn btn-md btn-primary mt-5">Reset Filter</button>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($teachers->hasPages()): ?>
            <div class="border-t border-slate-100 px-5 py-4 dark:border-navy-700/50">
                <?php echo e($teachers->links()); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php /**PATH C:\laragon\www\smartabsen\resources\views/livewire/guru/index.blade.php ENDPATH**/ ?>