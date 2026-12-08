<div
    x-data="{ open: <?php if ((object) ('showModal') instanceof \Livewire\WireDirective) : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('showModal'->value()); ?>')<?php echo e('showModal'->hasModifier('live') ? '.live' : ''); ?><?php else : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('showModal'); ?>')<?php endif; ?>.live }"
>
    
    <button
        type="button"
        wire:click="openModal"
        id="btn-import-siswa"
        class="btn btn-md btn-outline text-teal-600 border-teal-300 hover:bg-teal-50 dark:text-teal-300 dark:border-teal-700 dark:hover:bg-teal-900/30"
        aria-label="Import data siswa dari Excel"
    >
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
        </svg>
        Import Excel
    </button>

    
    <template x-teleport="<?php echo e('body'); ?>">
        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            x-on:keydown.escape.window="open = false; $wire.closeModal()"
            class="fixed inset-0 flex items-center justify-center p-4"
            style="z-index: 99999; display: none;"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-import-title"
        >
            
            <div
                class="absolute inset-0 bg-black/60 backdrop-blur-sm"
                x-on:click="open = false; $wire.closeModal()"
                aria-hidden="true"
            ></div>

            
            <div
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="relative w-full max-w-lg rounded-2xl bg-white shadow-2xl dark:bg-navy-800"
                style="z-index: 1;"
            >
                
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4 dark:border-navy-700">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-100 dark:bg-teal-900/30">
                            <svg class="h-5 w-5 text-teal-600 dark:text-teal-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                        </div>
                        <div>
                            <h2 id="modal-import-title" class="font-display text-lg font-semibold text-navy-800 dark:text-white">Import Data Siswa</h2>
                            <p class="text-xs text-slate-400">Upload file Excel (.xlsx / .xls / .csv)</p>
                        </div>
                    </div>
                    <button
                        type="button"
                        wire:click="closeModal"
                        class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600 dark:hover:bg-navy-700"
                        aria-label="Tutup modal"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                
                <div class="px-6 py-5 space-y-4">

                    
                    <div class="rounded-xl border border-blue-200 bg-blue-50 p-4 dark:border-blue-800/50 dark:bg-blue-900/20">
                        <div class="flex gap-3">
                            <svg class="mt-0.5 h-5 w-5 flex-shrink-0 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20A10 10 0 0012 2z"/>
                            </svg>
                            <div>
                                <p class="text-sm font-medium text-blue-800 dark:text-blue-300">Petunjuk Import</p>
                                <ul class="mt-1 space-y-1 text-xs text-blue-700 dark:text-blue-400">
                                    <li>• Gunakan template resmi agar format kolom sesuai</li>
                                    <li>• Kolom <strong>NISN</strong>, <strong>Nama</strong>, dan <strong>Kelas</strong> wajib diisi</li>
                                    <li>• Nama kelas harus sesuai dengan data kelas di sistem</li>
                                    <li>• Data yang sudah ada akan diperbarui (tidak duplikat)</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    
                    <form wire:submit.prevent="import" id="form-import-siswa" enctype="multipart/form-data">
                        <div class="space-y-3">
                            <label class="label" for="import-file-input">Pilih File Excel</label>

                            
                            <label
                                for="import-file-input"
                                class="group flex cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 px-6 py-8 transition-colors hover:border-teal-400 hover:bg-teal-50 dark:border-navy-600 dark:bg-navy-700/30 dark:hover:border-teal-500 dark:hover:bg-teal-900/10 <?php echo e($file ? 'border-teal-400 bg-teal-50 dark:border-teal-500 dark:bg-teal-900/10' : ''); ?>"
                            >
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($file): ?>
                                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-teal-100 dark:bg-teal-900/30">
                                        <svg class="h-6 w-6 text-teal-600 dark:text-teal-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                    <div class="text-center">
                                        <p class="text-sm font-semibold text-teal-700 dark:text-teal-300"><?php echo e($file->getClientOriginalName()); ?></p>
                                        <p class="text-xs text-slate-400"><?php echo e(number_format($file->getSize() / 1024, 1)); ?> KB</p>
                                    </div>
                                    <p class="text-xs text-slate-400">Klik untuk ganti file</p>
                                <?php else: ?>
                                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 transition-colors group-hover:bg-teal-100 dark:bg-navy-600 dark:group-hover:bg-teal-900/30">
                                        <svg class="h-6 w-6 text-slate-400 transition-colors group-hover:text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                        </svg>
                                    </div>
                                    <div class="text-center">
                                        <p class="text-sm font-medium text-slate-700 dark:text-slate-300">Klik untuk memilih file</p>
                                        <p class="text-xs text-slate-400">atau drag &amp; drop ke sini</p>
                                    </div>
                                    <p class="text-xs text-slate-400">.xlsx · .xls · .csv · maks. 5 MB</p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <input
                                    id="import-file-input"
                                    type="file"
                                    wire:model="file"
                                    accept=".xlsx,.xls,.csv"
                                    class="sr-only"
                                >
                            </label>

                            
                            <div wire:loading wire:target="file" class="flex items-center gap-2 text-xs text-teal-600 dark:text-teal-400">
                                <svg class="h-3 w-3 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                </svg>
                                Mengunggah file...
                            </div>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-500"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </form>

                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($successMessage): ?>
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 dark:border-emerald-800/50 dark:bg-emerald-900/20">
                            <div class="flex gap-3">
                                <svg class="mt-0.5 h-5 w-5 flex-shrink-0 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-emerald-800 dark:text-emerald-300"><?php echo e($successMessage); ?></p>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($skippedCount > 0): ?>
                                        <p class="mt-0.5 text-xs text-emerald-600 dark:text-emerald-400"><?php echo e($skippedCount); ?> baris dilewati.</p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errorMessage): ?>
                        <div class="rounded-xl border border-red-200 bg-red-50 p-4 dark:border-red-800/50 dark:bg-red-900/20">
                            <div class="flex gap-3">
                                <svg class="mt-0.5 h-5 w-5 flex-shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                <p class="text-sm font-medium text-red-800 dark:text-red-300"><?php echo e($errorMessage); ?></p>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($validationErrors) > 0): ?>
                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 dark:border-amber-800/50 dark:bg-amber-900/20">
                            <p class="mb-2 text-xs font-semibold text-amber-800 dark:text-amber-300">Detail baris yang dilewati:</p>
                            <ul class="max-h-32 space-y-1 overflow-y-auto">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $validationErrors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <li class="text-xs text-amber-700 dark:text-amber-400">• <?php echo e($err); ?></li>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </ul>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </div>

                
                <div class="flex items-center justify-end gap-3 border-t border-slate-100 px-6 py-4 dark:border-navy-700">
                    <button
                        type="button"
                        wire:click="closeModal"
                        class="btn btn-md btn-ghost"
                        aria-label="Batal import"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        form="form-import-siswa"
                        wire:loading.attr="disabled"
                        wire:target="import"
                        id="btn-submit-import"
                        class="btn btn-md btn-primary"
                        aria-label="Mulai proses import"
                    >
                        <svg wire:loading wire:target="import" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                        <span wire:loading.remove wire:target="import">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            Import Sekarang
                        </span>
                        <span wire:loading wire:target="import">Mengimport...</span>
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>
<?php /**PATH C:\laragon\www\smartabsen\resources\views/livewire/siswa/import-siswa.blade.php ENDPATH**/ ?>