<div x-data="{ modal: $wire.entangle('modalBuka') }" class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="animate-fade-up">
            <div class="flex flex-wrap items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
                <a href="{{ route('admin.dashboard') }}" class="font-medium text-teal-600 hover:underline">Dashboard</a>
                <span>/</span>
                <span>Data Master</span>
                <span>/</span>
                <span>Kelas</span>
            </div>
            <h1 class="mt-3 font-display text-3xl font-bold text-navy-800 dark:text-white">Data Kelas</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Kelola data kelas, tingkat, jurusan, tahun ajaran, dan wali kelas.</p>
        </div>

        <button type="button" wire:click="openModalTambah" class="btn btn-md btn-primary animate-fade-up stagger-1" aria-label="Tambah data kelas baru">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Kelas
        </button>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="card-hover p-5 animate-fade-up stagger-1">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Kelas</p>
            <p class="mt-2 font-display text-3xl font-bold text-navy-800 dark:text-white">{{ number_format($totalKelas, 0, ',', '.') }}</p>
        </div>
        <div class="card-hover p-5 animate-fade-up stagger-2">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Kelas Aktif</p>
            <p class="mt-2 font-display text-3xl font-bold text-emerald-600 dark:text-emerald-300">{{ number_format($totalAktif, 0, ',', '.') }}</p>
        </div>
        <div class="card-hover p-5 animate-fade-up stagger-3">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Siswa</p>
            <p class="mt-2 font-display text-3xl font-bold text-teal-600 dark:text-teal-300">{{ number_format($totalSiswa, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="card p-5 animate-fade-up stagger-2">
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <label for="cari" class="label">Cari kelas</label>
                <div class="relative">
                    <input id="cari" type="text" wire:model.live.debounce.400ms="cari" class="input pl-10" placeholder="Cari nama kelas...">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" />
                        </svg>
                    </span>
                </div>
            </div>

            <div class="lg:col-span-2">
                <label for="tingkatFilter" class="label">Tingkat</label>
                <select id="tingkatFilter" wire:model.live="tingkatFilter" class="input">
                    <option value="">Semua</option>
                    <option value="X">X</option>
                    <option value="XI">XI</option>
                    <option value="XII">XII</option>
                </select>
            </div>

            <div class="lg:col-span-2">
                <label for="jurusanFilter" class="label">Jurusan</label>
                <select id="jurusanFilter" wire:model.live="jurusanFilter" class="input">
                    <option value="">Semua</option>
                    @foreach($jurusans as $jur)
                        <option value="{{ $jur }}">{{ $jur }}</option>
                    @endforeach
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

            <div class="flex items-end lg:col-span-2">
                <button type="button" wire:click="resetFilter" class="btn btn-md btn-ghost w-full" aria-label="Reset filter kelas">Reset Filter</button>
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
                        <th class="th w-12">No</th>
                        <th class="th cursor-pointer select-none" wire:click="sortKolom('name')">Nama {{ $urutkan === 'name' ? ($arahUrut === 'asc' ? '↑' : '↓') : '↕' }}</th>
                        <th class="th cursor-pointer select-none" wire:click="sortKolom('grade')">Tingkat {{ $urutkan === 'grade' ? ($arahUrut === 'asc' ? '↑' : '↓') : '↕' }}</th>
                        <th class="th">Jurusan</th>
                        <th class="th">Tahun Ajaran</th>
                        <th class="th">Wali Kelas</th>
                        <th class="th cursor-pointer select-none" wire:click="sortKolom('students_count')">Jml Siswa {{ $urutkan === 'students_count' ? ($arahUrut === 'asc' ? '↑' : '↓') : '↕' }}</th>
                        <th class="th">Status</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($classes as $index => $class)
                        <tr class="tr-hover" wire:key="kelas-{{ $class->id }}">
                            <td class="td">{{ $index + 1 }}</td>
                            <td class="td font-semibold text-slate-800 dark:text-white">{{ $class->name }}</td>
                            <td class="td">
                                <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-navy-100 text-xs font-bold text-navy-700 dark:bg-navy-700 dark:text-white">{{ $class->grade }}</span>
                            </td>
                            <td class="td">{{ $class->major ?? '-' }}</td>
                            <td class="td">{{ $class->academic_year }}</td>
                            <td class="td">
                                @if($class->homeroomTeacher)
                                    <div class="flex items-center gap-2">
                                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-teal-100 dark:bg-teal-900/40">
                                            <span class="text-xs font-bold text-teal-700 dark:text-teal-300">
                                                {{ strtoupper(substr($class->homeroomTeacher->name, 0, 1)) }}
                                            </span>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-medium text-slate-800 dark:text-white">{{ $class->homeroomTeacher->name }}</p>
                                            @if($class->homeroomTeacher->subject)
                                                <p class="truncate text-xs text-slate-400">{{ $class->homeroomTeacher->subject }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-600 dark:bg-amber-900/30 dark:text-amber-400">
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Belum ditentukan
                                    </span>
                                @endif
                            </td>
                            <td class="td">
                                <span class="font-semibold {{ $class->students_count > 0 ? 'text-teal-600 dark:text-teal-300' : 'text-slate-400' }}">{{ $class->students_count }}</span>
                            </td>
                            <td class="td">
                                <span class="badge {{ $class->status === 'active' ? 'badge-aktif' : 'badge-nonaktif' }}">{{ $class->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}</span>
                            </td>
                            <td class="td">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" wire:click="openModalEdit({{ $class->id }})" class="btn btn-xs btn-ghost" aria-label="Edit kelas {{ $class->name }}">Edit</button>
                                    <button type="button" wire:click="hapus({{ $class->id }})" wire:confirm="Yakin ingin menghapus kelas ini?" class="btn btn-xs btn-danger" aria-label="Hapus kelas {{ $class->name }}">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="flex flex-col items-center justify-center px-8 py-16 text-center">
                                    <svg class="mb-4 h-16 w-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    <h3 class="text-lg font-semibold text-navy-700 dark:text-white">Tidak ada kelas ditemukan</h3>
                                    <p class="mt-1 text-sm text-slate-400">Coba ubah filter atau tambahkan data kelas baru.</p>
                                    <button type="button" wire:click="resetFilter" class="btn btn-md btn-primary mt-5">Reset Filter</button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Tambah / Edit --}}
    <div x-show="modal" x-cloak
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0" style="display:none;"
         x-on:keydown.escape.window="modal = false">
        <div class="fixed inset-0 bg-black/50" x-on:click="modal = false"></div>
        <div class="relative mb-6 w-full sm:mx-auto sm:max-w-lg bg-white dark:bg-navy-900 rounded-2xl p-6 shadow-card-hover"
             x-show="modal"
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95">
            <div class="mb-5 flex items-center justify-between">
                <h2 class="font-display text-lg font-bold text-navy-800 dark:text-white">{{ $modeEdit ? 'Edit Kelas' : 'Tambah Kelas' }}</h2>
                <button type="button" x-on:click="modal = false" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600 dark:hover:bg-navy-700" aria-label="Tutup modal">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <form wire:submit.prevent="simpan" class="space-y-5">
                <div>
                    <label for="nama" class="label">Nama Kelas <span class="text-red-500">*</span></label>
                    <input id="nama" type="text" wire:model="nama" class="input" placeholder="Contoh: X RPL 1" required>
                    @error('nama') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="tingkat" class="label">Tingkat <span class="text-red-500">*</span></label>
                        <select id="tingkat" wire:model="tingkat" class="input" required>
                            <option value="X">X</option>
                            <option value="XI">XI</option>
                            <option value="XII">XII</option>
                        </select>
                        @error('tingkat') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="jurusan" class="label">Jurusan</label>
                        <input id="jurusan" type="text" wire:model="jurusan" class="input" placeholder="Contoh: RPL">
                        @error('jurusan') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="tahunAjaran" class="label">Tahun Ajaran <span class="text-red-500">*</span></label>
                    <input id="tahunAjaran" type="text" wire:model="tahunAjaran" class="input" placeholder="2024/2025" required>
                    @error('tahunAjaran') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Wali Kelas --}}
                <div>
                    <label for="waliKelasId" class="label">Wali Kelas</label>
                    <select id="waliKelasId" wire:model="waliKelasId" class="input">
                        <option value="">— Pilih Wali Kelas (opsional) —</option>
                        @foreach($guruAktif as $guru)
                            <option value="{{ $guru->id }}">
                                {{ $guru->name }}{{ $guru->subject ? ' — ' . $guru->subject : '' }}{{ $guru->nip ? ' (' . $guru->nip . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('waliKelasId') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    <p class="mt-1 text-xs text-slate-400">Hanya guru aktif yang ditampilkan. Satu guru hanya bisa menjadi wali kelas di satu kelas.</p>
                </div>

                <div>
                    <label for="statusKelas" class="label">Status <span class="text-red-500">*</span></label>
                    <select id="statusKelas" wire:model="statusKelas" class="input" required>
                        <option value="active">Aktif</option>
                        <option value="inactive">Tidak Aktif</option>
                    </select>
                    @error('statusKelas') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" wire:click="tutupModal" class="btn btn-md btn-ghost" wire:loading.attr="disabled">Batal</button>
                    <button type="submit" class="btn btn-md btn-primary" wire:loading.attr="disabled" wire:target="simpan">
                        <svg wire:loading wire:target="simpan" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                        <span wire:loading.remove wire:target="simpan">{{ $modeEdit ? 'Perbarui' : 'Simpan' }}</span>
                        <span wire:loading wire:target="simpan">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
