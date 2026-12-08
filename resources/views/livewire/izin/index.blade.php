<div x-data="{ modal: false, modalType: '' }" class="space-y-6">
    <div class="animate-fade-up">
        <div class="flex flex-wrap items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
            <a href="{{ route('admin.dashboard') }}" class="font-medium text-teal-600 hover:underline">Dashboard</a>
            <span>/</span>
            <span>Permohonan Izin</span>
        </div>
        <h1 class="mt-3 font-display text-3xl font-bold text-navy-800 dark:text-white">Permohonan Izin/Sakit</h1>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Kelola permohonan izin dan sakit siswa & guru.</p>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card-hover p-5 animate-fade-up stagger-1">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Siswa Menunggu</p>
            <p class="mt-2 font-display text-3xl font-bold text-amber-600 dark:text-amber-300">{{ number_format($pendingSiswa, 0, ',', '.') }}</p>
        </div>
        <div class="card-hover p-5 animate-fade-up stagger-2">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Guru Menunggu</p>
            <p class="mt-2 font-display text-3xl font-bold text-amber-600 dark:text-amber-300">{{ number_format($pendingGuru, 0, ',', '.') }}</p>
        </div>
        <div class="card-hover p-5 animate-fade-up stagger-3">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Menunggu</p>
            <p class="mt-2 font-display text-3xl font-bold text-red-600 dark:text-red-300">{{ number_format($pendingSiswa + $pendingGuru, 0, ',', '.') }}</p>
        </div>
        <div class="card-hover p-5 animate-fade-up stagger-4">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Tipe Aktif</p>
            <p class="mt-2 font-display text-2xl font-bold {{ $tipe === 'student' ? 'text-navy-800 dark:text-white' : 'text-teal-600 dark:text-teal-300' }}">{{ $tipe === 'student' ? 'Siswa' : 'Guru' }}</p>
        </div>
    </div>

    <div class="card p-5 animate-fade-up stagger-2">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div class="flex gap-2">
                <button type="button" wire:click="setTipe('student')" class="btn btn-md {{ $tipe === 'student' ? 'btn-primary' : 'btn-ghost' }}" wire:loading.attr="disabled" wire:target="setTipe">
                    Siswa
                    @if($pendingSiswa > 0)
                        <span class="ml-1.5 rounded-full bg-red-500 px-1.5 py-0.5 text-xs font-bold text-white">{{ $pendingSiswa }}</span>
                    @endif
                </button>
                <button type="button" wire:click="setTipe('teacher')" class="btn btn-md {{ $tipe === 'teacher' ? 'btn-primary' : 'btn-ghost' }}" wire:loading.attr="disabled" wire:target="setTipe">
                    Guru
                    @if($pendingGuru > 0)
                        <span class="ml-1.5 rounded-full bg-red-500 px-1.5 py-0.5 text-xs font-bold text-white">{{ $pendingGuru }}</span>
                    @endif
                </button>
            </div>

            <div class="grid flex-1 grid-cols-1 gap-4 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <div class="relative">
                        <input type="text" wire:model.live.debounce.400ms="cari" class="input pl-10" placeholder="Cari nama atau {{ $tipe === 'student' ? 'NISN' : 'NIP' }}...">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" /></svg>
                        </span>
                    </div>
                </div>
                <div class="lg:col-span-2">
                    <select wire:model.live="statusFilter" class="input">
                        <option value="">Semua Status</option>
                        <option value="pending">Menunggu</option>
                        <option value="approved">Disetujui</option>
                        <option value="rejected">Ditolak</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <select wire:model.live="jenisFilter" class="input">
                        <option value="">Semua Tipe</option>
                        <option value="izin">Izin</option>
                        <option value="sakit">Sakit</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <select wire:model.live="perHalaman" class="input">
                        <option value="10">10</option>
                        <option value="15">15</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <button type="button" wire:click="resetFilter" class="btn btn-md btn-ghost w-full">Reset</button>
                </div>
            </div>
        </div>
    </div>

    <div class="card relative overflow-hidden animate-fade-up stagger-3">
        <div wire:loading.flex class="absolute inset-0 z-10 items-center justify-center bg-white/70 backdrop-blur-sm dark:bg-navy-900/70">
            <svg class="h-8 w-8 animate-spin text-teal-500" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px]">
                <thead class="bg-slate-50 dark:bg-navy-900/60">
                    <tr>
                        <th class="th">Pemohon</th>
                        <th class="th">Tipe</th>
                        <th class="th">Tanggal</th>
                        <th class="th">Durasi</th>
                        <th class="th">Alasan</th>
                        <th class="th">Status</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($permissions as $permission)
                        <tr class="tr-hover" wire:key="izin-{{ $tipe }}-{{ $permission->id }}">
                            <td class="td">
                                @if($tipe === 'student')
                                    <p class="font-semibold text-slate-800 dark:text-white">{{ $permission->student?->name ?? '-' }}</p>
                                    <p class="text-xs text-slate-400">{{ $permission->student?->nisn ?? '-' }} · {{ $permission->student?->class?->name ?? '-' }}</p>
                                @else
                                    <p class="font-semibold text-slate-800 dark:text-white">{{ $permission->teacher?->name ?? '-' }}</p>
                                    <p class="text-xs text-slate-400">{{ $permission->teacher?->nip ?? 'Honorer' }} · {{ $permission->teacher?->subject ?? '-' }}</p>
                                @endif
                            </td>
                            <td class="td">
                                <span class="badge {{ $permission->type === 'izin' ? 'badge-izin' : 'badge-sakit' }}">{{ $permission->type_label }}</span>
                            </td>
                            <td class="td text-sm">{{ $permission->formatted_date_range }}</td>
                            <td class="td text-sm">{{ $permission->duration_days }} hari</td>
                            <td class="td max-w-[200px] truncate text-sm">{{ $permission->reason }}</td>
                            <td class="td">
                                @if($permission->status === 'pending')
                                    <span class="badge badge-terlambat">Menunggu</span>
                                @elseif($permission->status === 'approved')
                                    <span class="badge badge-hadir">Disetujui</span>
                                @else
                                    <span class="badge badge-alpha">Ditolak</span>
                                @endif
                            </td>
                            <td class="td">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" wire:click="bukaDetail({{ $permission->id }})" class="btn btn-xs btn-ghost" aria-label="Detail permohonan">Detail</button>
                                    @if($permission->isPending())
                                        <button type="button" wire:click="bukaSetujui({{ $permission->id }})" class="btn btn-xs btn-outline text-emerald-600 border-emerald-300 hover:bg-emerald-50 dark:text-emerald-300 dark:border-emerald-700 dark:hover:bg-emerald-900/20" aria-label="Setujui permohonan">Setujui</button>
                                        <button type="button" wire:click="bukaTolak({{ $permission->id }})" class="btn btn-xs btn-danger" aria-label="Tolak permohonan">Tolak</button>
                                    @endif
                                    <button type="button" wire:click="hapus({{ $permission->id }})" wire:confirm="Yakin ingin menghapus permohonan ini?" class="btn btn-xs btn-ghost text-red-500 hover:text-red-700" aria-label="Hapus permohonan">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="flex flex-col items-center justify-center px-8 py-16 text-center">
                                    <svg class="mb-4 h-16 w-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                    <h3 class="text-lg font-semibold text-navy-700 dark:text-white">Tidak ada permohonan</h3>
                                    <p class="mt-1 text-sm text-slate-400">Coba ubah filter atau tipe pemohon.</p>
                                    <button type="button" wire:click="resetFilter" class="btn btn-md btn-primary mt-5">Reset Filter</button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($permissions->hasPages())
            <div class="border-t border-slate-100 px-5 py-4 dark:border-navy-700/50">
                {{ $permissions->links() }}
            </div>
        @endif
    </div>

    @if($detailPermission)
        <div x-show="$wire.modalDetail" x-cloak
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0" style="display:none;"
             x-on:keydown.escape.window="$wire.tutupModal()">
            <div class="fixed inset-0 bg-black/50" x-on:click="$wire.tutupModal()"></div>
            <div class="relative mb-6 w-full sm:mx-auto sm:max-w-2xl bg-white dark:bg-navy-900 rounded-2xl p-6 shadow-card-hover"
                 x-show="$wire.modalDetail"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95">
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="font-display text-lg font-bold text-navy-800 dark:text-white">Detail Permohonan #{{ $detailPermission->id }}</h2>
                    <button type="button" wire:click="tutupModal" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600 dark:hover:bg-navy-700" aria-label="Tutup">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="rounded-xl bg-slate-50 p-4 dark:bg-navy-800">
                            <p class="text-xs text-slate-400">Pemohon</p>
                            @if($tipe === 'student')
                                <p class="mt-1 font-semibold text-slate-800 dark:text-white">{{ $detailPermission->student?->name }}</p>
                                <p class="text-xs text-slate-400">{{ $detailPermission->student?->nisn }} · {{ $detailPermission->student?->class?->name }}</p>
                            @else
                                <p class="mt-1 font-semibold text-slate-800 dark:text-white">{{ $detailPermission->teacher?->name }}</p>
                                <p class="text-xs text-slate-400">{{ $detailPermission->teacher?->nip ?? 'Honorer' }} · {{ $detailPermission->teacher?->subject }}</p>
                            @endif
                        </div>
                        <div class="rounded-xl bg-slate-50 p-4 dark:bg-navy-800">
                            <p class="text-xs text-slate-400">Tipe & Status</p>
                            <div class="mt-1 flex items-center gap-2">
                                <span class="badge {{ $detailPermission->type === 'izin' ? 'badge-izin' : 'badge-sakit' }}">{{ $detailPermission->type_label }}</span>
                                @if($detailPermission->status === 'pending')
                                    <span class="badge badge-terlambat">Menunggu</span>
                                @elseif($detailPermission->status === 'approved')
                                    <span class="badge badge-hadir">Disetujui</span>
                                @else
                                    <span class="badge badge-alpha">Ditolak</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div class="rounded-xl bg-slate-50 p-4 dark:bg-navy-800">
                            <p class="text-xs text-slate-400">Tanggal Mulai</p>
                            <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-white">{{ $detailPermission->start_date->locale('id')->isoFormat('D MMMM Y') }}</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-4 dark:bg-navy-800">
                            <p class="text-xs text-slate-400">Tanggal Selesai</p>
                            <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-white">{{ $detailPermission->end_date->locale('id')->isoFormat('D MMMM Y') }}</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-4 dark:bg-navy-800">
                            <p class="text-xs text-slate-400">Durasi</p>
                            <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-white">{{ $detailPermission->duration_days }} hari</p>
                        </div>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4 dark:bg-navy-800">
                        <p class="text-xs text-slate-400">Alasan</p>
                        <p class="mt-1 text-sm text-slate-700 dark:text-slate-200">{{ $detailPermission->reason }}</p>
                    </div>

                    @if($detailPermission->rejection_reason)
                        <div class="rounded-xl border border-red-200 bg-red-50 p-4 dark:border-red-700/50 dark:bg-red-900/20">
                            <p class="text-xs text-red-500">Alasan Penolakan</p>
                            <p class="mt-1 text-sm text-red-700 dark:text-red-300">{{ $detailPermission->rejection_reason }}</p>
                        </div>
                    @endif

                    @if($detailPermission->approver)
                        <div class="rounded-xl bg-slate-50 p-4 dark:bg-navy-800">
                            <p class="text-xs text-slate-400">Diproses oleh</p>
                            <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-white">{{ $detailPermission->approver?->name }}</p>
                        </div>
                    @endif
                </div>

                @if($detailPermission->isPending())
                    <div class="mt-5 flex items-center justify-end gap-3">
                        <button type="button" wire:click="bukaSetujui({{ $detailPermission->id }})" class="btn btn-md btn-outline text-emerald-600 border-emerald-300 hover:bg-emerald-50 dark:text-emerald-300 dark:border-emerald-700">Setujui</button>
                        <button type="button" wire:click="bukaTolak({{ $detailPermission->id }})" class="btn btn-md btn-danger">Tolak</button>
                    </div>
                @endif
            </div>
        </div>
    @endif

    @if($modalSetujui)
        <div x-show="true" x-cloak
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0" style="display:block;"
             x-on:keydown.escape.window="$wire.tutupModal()">
            <div class="fixed inset-0 bg-black/50" x-on:click="$wire.tutupModal()"></div>
            <div class="relative mb-6 w-full sm:mx-auto sm:max-w-md bg-white dark:bg-navy-900 rounded-2xl p-6 shadow-card-hover">
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="font-display text-lg font-bold text-emerald-700 dark:text-emerald-300">Setujui Permohonan</h2>
                    <button type="button" wire:click="tutupModal" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 dark:hover:bg-navy-700" aria-label="Tutup">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <form wire:submit.prevent="setujui" class="space-y-4">
                    <div>
                        <label for="catatan" class="label">Catatan (opsional)</label>
                        <textarea id="catatan" wire:model="catatan" rows="3" class="input" placeholder="Catatan persetujuan..."></textarea>
                        @error('catatan') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex items-center justify-end gap-3">
                        <button type="button" wire:click="tutupModal" class="btn btn-md btn-ghost">Batal</button>
                        <button type="submit" class="btn btn-md btn-primary" wire:loading.attr="disabled" wire:target="setujui">
                            <svg wire:loading wire:target="setujui" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                            <span wire:loading.remove wire:target="setujui">Konfirmasi Persetujuan</span>
                            <span wire:loading wire:target="setujui">Memproses...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if($modalTolak)
        <div x-show="true" x-cloak
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0" style="display:block;"
             x-on:keydown.escape.window="$wire.tutupModal()">
            <div class="fixed inset-0 bg-black/50" x-on:click="$wire.tutupModal()"></div>
            <div class="relative mb-6 w-full sm:mx-auto sm:max-w-md bg-white dark:bg-navy-900 rounded-2xl p-6 shadow-card-hover">
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="font-display text-lg font-bold text-red-700 dark:text-red-300">Tolak Permohonan</h2>
                    <button type="button" wire:click="tutupModal" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 dark:hover:bg-navy-700" aria-label="Tutup">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <form wire:submit.prevent="tolak" class="space-y-4">
                    <div>
                        <label for="alasanTolak" class="label">Alasan Penolakan <span class="text-red-500">*</span></label>
                        <textarea id="alasanTolak" wire:model="alasanTolak" rows="3" class="input" placeholder="Alasan penolakan..." required></textarea>
                        @error('alasanTolak') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex items-center justify-end gap-3">
                        <button type="button" wire:click="tutupModal" class="btn btn-md btn-ghost">Batal</button>
                        <button type="submit" class="btn btn-md btn-danger" wire:loading.attr="disabled" wire:target="tolak">
                            <svg wire:loading wire:target="tolak" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                            <span wire:loading.remove wire:target="tolak">Konfirmasi Penolakan</span>
                            <span wire:loading wire:target="tolak">Memproses...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
