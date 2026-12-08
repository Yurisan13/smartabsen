<div class="space-y-6"
    x-data="{
        confirmModal: false,
        confirmNisn: null,
        confirmName: '',
        isBulk: false,
        openConfirm(nisn, name) {
            this.confirmNisn = nisn;
            this.confirmName = name;
            this.isBulk = false;
            this.confirmModal = true;
        },
        openBulkConfirm() {
            this.isBulk = true;
            this.confirmModal = true;
        },
        closeConfirm() {
            this.confirmModal = false;
            this.confirmNisn = null;
            this.confirmName = '';
            this.isBulk = false;
        }
    }"
>
    
    <div
        x-show="confirmModal"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-[300] flex items-center justify-center bg-black/50 backdrop-blur-sm px-4"
        style="display:none"
        @keydown.escape.window="closeConfirm()"
    >
        <div
            x-show="confirmModal"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="w-full max-w-sm rounded-2xl bg-white shadow-2xl p-6 dark:bg-navy-800"
            @click.stop
        >
            <div class="flex items-center justify-center w-12 h-12 mx-auto rounded-full bg-red-100 dark:bg-red-900/30 mb-4">
                <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </div>
            <h3 class="text-center text-lg font-bold text-slate-800 dark:text-white mb-2">Konfirmasi Hapus</h3>
            <p class="text-center text-sm text-slate-500 dark:text-slate-400 mb-6">
                <span x-show="!isBulk">Yakin ingin menghapus siswa <strong x-text="confirmName" class="text-slate-700 dark:text-white"></strong>? Tindakan ini tidak dapat dibatalkan.</span>
                <span x-show="isBulk">Yakin ingin menghapus semua siswa yang dipilih? Tindakan ini tidak dapat dibatalkan.</span>
            </p>
            <div class="flex gap-3">
                <button
                    type="button"
                    @click="closeConfirm()"
                    class="flex-1 btn btn-md btn-ghost"
                >
                    Batal
                </button>
                <button
                    type="button"
                    id="confirm-hapus-btn"
                    @click="
                        if (isBulk) {
                            $wire.bulkHapus();
                        } else {
                            $wire.hapus(confirmNisn);
                        }
                        closeConfirm();
                    "
                    class="flex-1 btn btn-md btn-danger"
                >
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>

    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="animate-fade-up">
            <div class="flex flex-wrap items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="font-medium text-teal-600 hover:underline">Dashboard</a>
                <span>/</span>
                <span>Data Master</span>
                <span>/</span>
                <span>Siswa</span>
            </div>
            <h1 class="mt-3 font-display text-3xl font-bold text-navy-800 dark:text-white">Data Siswa</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Kelola data siswa, status aktif, dan registrasi wajah.</p>
        </div>

        <div class="flex items-center gap-2 flex-wrap animate-fade-up stagger-1">
            <a
                href="<?php echo e(route('admin.students.template-excel')); ?>"
                class="btn btn-md btn-outline text-emerald-600 border-emerald-300 hover:bg-emerald-50 dark:text-emerald-300 dark:border-emerald-700 dark:hover:bg-emerald-900/30"
                aria-label="Download template Excel import siswa"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Template
            </a>
            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('siswa.import-siswa', []);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3964208745-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>
            <a href="<?php echo e(route('admin.students.create')); ?>" class="btn btn-md btn-primary" wire:navigate aria-label="Tambah data siswa baru">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Siswa
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="card-hover p-5 animate-fade-up stagger-1">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Siswa</p>
            <p class="mt-2 font-display text-3xl font-bold text-navy-800 dark:text-white"><?php echo e(number_format($totalSiswa, 0, ',', '.')); ?></p>
        </div>
        <div class="card-hover p-5 animate-fade-up stagger-2">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Siswa Aktif</p>
            <p class="mt-2 font-display text-3xl font-bold text-emerald-600 dark:text-emerald-300"><?php echo e(number_format($totalAktif, 0, ',', '.')); ?></p>
        </div>
        <div class="card-hover p-5 animate-fade-up stagger-3">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Wajah Terdaftar</p>
            <p class="mt-2 font-display text-3xl font-bold text-teal-600 dark:text-teal-300"><?php echo e(number_format($totalWajah, 0, ',', '.')); ?></p>
        </div>
    </div>

    <div class="card p-5 animate-fade-up stagger-2">
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <label for="cari" class="label">Cari siswa</label>
                <div class="relative">
                    <input id="cari" type="text" wire:model.live.debounce.400ms="cari" class="input pl-10" placeholder="Cari NISN atau nama siswa...">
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
                <label for="kelasFilter" class="label">Kelas</label>
                <select id="kelasFilter" wire:model.live="kelasFilter" class="input">
                    <option value="">Semua Kelas</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <option value="<?php echo e($class->id); ?>"><?php echo e($class->name); ?></option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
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
                <button type="button" wire:click="resetFilter" wire:loading.attr="disabled" wire:target="resetFilter" class="btn btn-md btn-ghost w-full" aria-label="Reset filter siswa">
                    Reset
                </button>
            </div>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($dipilih) > 0): ?>
        <div class="card border-teal-200 bg-teal-50 p-4 animate-slide-down dark:border-teal-700/50 dark:bg-teal-900/20">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm font-semibold text-teal-800 dark:text-teal-100"><?php echo e(count($dipilih)); ?> siswa dipilih</p>
                <button
                    type="button"
                    @click="openBulkConfirm()"
                    wire:loading.attr="disabled"
                    wire:target="bulkHapus"
                    class="btn btn-sm btn-danger"
                    aria-label="Hapus siswa terpilih"
                >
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
                            <input type="checkbox" wire:model.live="pilihSemua" class="rounded border-slate-300 text-teal-500 focus:ring-teal-500" aria-label="Pilih semua siswa">
                        </th>
                        <th class="th cursor-pointer select-none" wire:click="sortKolom('name')">Nama <?php echo e($urutkan === 'name' ? ($arahUrut === 'asc' ? '↑' : '↓') : '↕'); ?></th>
                        <th class="th cursor-pointer select-none" wire:click="sortKolom('nisn')">NISN <?php echo e($urutkan === 'nisn' ? ($arahUrut === 'asc' ? '↑' : '↓') : '↕'); ?></th>
                        <th class="th">Kelas</th>
                        <th class="th">Jenis Kelamin</th>
                        <th class="th">Wajah</th>
                        <th class="th">Status</th>
                        <th class="th">Grade</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr class="tr-hover" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'siswa-'.e($student->nisn).''; ?>wire:key="siswa-<?php echo e($student->nisn); ?>">
                            <td class="td">
                                <input type="checkbox" wire:model.live="dipilih" value="<?php echo e($student->nisn); ?>" class="rounded border-slate-300 text-teal-500 focus:ring-teal-500" aria-label="Pilih <?php echo e($student->name); ?>">
                            </td>
                            <td class="td">
                                <div class="flex items-center gap-3">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($student->face_photo && Illuminate\Support\Facades\Storage::exists($student->face_photo)): ?>
                                        <img src="<?php echo e(Illuminate\Support\Facades\Storage::url($student->face_photo)); ?>" alt="Foto <?php echo e($student->name); ?>" class="h-11 w-11 rounded-full object-cover">
                                    <?php else: ?>
                                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-teal-100 text-teal-700 dark:bg-teal-900/30 dark:text-teal-300">
                                            <span class="text-sm font-bold"><?php echo e(strtoupper(substr($student->name, 0, 1))); ?></span>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-slate-800 dark:text-white"><?php echo e($student->name); ?></p>
                                        <p class="text-xs text-slate-400"><?php echo e($student->parent_phone ?? '-'); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="td font-mono"><?php echo e($student->nisn); ?></td>
                            <td class="td"><?php echo e($student->class->name ?? '-'); ?></td>
                            <td class="td"><?php echo e($student->gender_label); ?></td>
                            <td class="td">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($student->has_face_registered): ?>
                                    <span class="badge badge-aktif">Terdaftar</span>
                                <?php else: ?>
                                    <span class="badge badge-terlambat">Belum</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="td">
                                <span class="badge <?php echo e($student->status === 'active' ? 'badge-aktif' : 'badge-nonaktif'); ?>"><?php echo e($student->status_label); ?></span>
                            </td>
                            <td class="td">
                                <?php
                                    $g = $student->getAttendanceGrade(now()->month, now()->year);
                                    $gradeBadgeClass = match($g['grade']) {
                                        'A' => 'bg-amber-100 text-amber-700 border-amber-300 dark:bg-amber-900/30 dark:text-amber-300',
                                        'B' => 'bg-slate-100 text-slate-600 border-slate-300 dark:bg-slate-700 dark:text-slate-300',
                                        'C' => 'bg-orange-100 text-orange-700 border-orange-300 dark:bg-orange-900/30 dark:text-orange-300',
                                        'D' => 'bg-red-100 text-red-700 border-red-300 dark:bg-red-900/30 dark:text-red-300',
                                        default => 'bg-slate-100 text-slate-500',
                                    };
                                    $gradeEmoji = match($g['grade']) {
                                        'A' => '🏆', 'B' => '🥈', 'C' => '🥉', 'D' => '📉',
                                        default => '',
                                    };
                                ?>
                                <span
                                    title="<?php echo e($g['label']); ?> — <?php echo e($g['percentage']); ?>%"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full border text-xs font-bold <?php echo e($gradeBadgeClass); ?>"
                                >
                                    <?php echo e($gradeEmoji); ?> <?php echo e($g['grade']); ?>

                                    <span class="opacity-70 font-normal"><?php echo e($g['percentage']); ?>%</span>
                                </span>
                            </td>
                            <td class="td">
                                <div class="flex items-center justify-end gap-1.5">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$student->has_face_registered): ?>
                                        <a href="<?php echo e(route('admin.students.face-registration', $student->nisn)); ?>" class="btn btn-xs btn-outline" wire:navigate aria-label="Registrasi wajah <?php echo e($student->name); ?>">Wajah</a>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <a href="<?php echo e(route('admin.students.show', $student->nisn)); ?>" class="btn btn-xs btn-ghost" wire:navigate aria-label="Lihat detail <?php echo e($student->name); ?>">Detail</a>
                                    <a href="<?php echo e(route('admin.students.edit', $student->nisn)); ?>" class="btn btn-xs btn-ghost" wire:navigate aria-label="Edit <?php echo e($student->name); ?>">Edit</a>
                                    <button
                                        type="button"
                                        @click="openConfirm('<?php echo e($student->nisn); ?>', '<?php echo e(addslashes($student->name)); ?>')"
                                        class="btn btn-xs btn-danger"
                                        aria-label="Hapus <?php echo e($student->name); ?>"
                                        id="btn-hapus-<?php echo e($student->nisn); ?>"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="9">
                                <div class="flex flex-col items-center justify-center px-8 py-16 text-center">
                                    <svg class="mb-4 h-16 w-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293L6.293 13.293A1 1 0 005.586 13H3" />
                                    </svg>
                                    <h3 class="text-lg font-semibold text-navy-700 dark:text-white">Tidak ada siswa ditemukan</h3>
                                    <p class="mt-1 text-sm text-slate-400">Coba ubah filter atau tambahkan data siswa baru.</p>
                                    <button type="button" wire:click="resetFilter" class="btn btn-md btn-primary mt-5">Reset Filter</button>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($students->hasPages()): ?>
            <div class="border-t border-slate-100 px-5 py-4 dark:border-navy-700/50">
                <?php echo e($students->links()); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php /**PATH C:\laragon\www\smartabsen\resources\views/livewire/siswa/index.blade.php ENDPATH**/ ?>