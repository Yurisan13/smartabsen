<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="animate-fade-up">
            <div class="flex flex-wrap items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
                <a href="{{ route('admin.dashboard') }}" class="font-medium text-teal-600 hover:underline">Dashboard</a>
                <span>/</span>
                <span>Laporan</span>
                <span>/</span>
                <span>Siswa</span>
            </div>
            <h1 class="mt-3 font-display text-3xl font-bold text-navy-800 dark:text-white">Laporan Absensi Siswa</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Rekap kehadiran siswa berdasarkan periode.</p>
        </div>

        <div class="flex items-center gap-2 animate-fade-up stagger-1">
            <a href="{{ route('admin.reports.student.excel', $this->exportParams()) }}" class="btn btn-md btn-outline text-emerald-600 border-emerald-300 hover:bg-emerald-50 dark:text-emerald-300 dark:border-emerald-700">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                Excel
            </a>
            <a href="{{ route('admin.reports.student.pdf', $this->exportParams()) }}" class="btn btn-md btn-outline text-red-600 border-red-300 hover:bg-red-50 dark:text-red-300 dark:border-red-700">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                PDF
            </a>
        </div>
    </div>

    <div class="card p-5 animate-fade-up stagger-2">
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
            <div class="lg:col-span-3">
                <label for="tanggalMulai" class="label">Tanggal Mulai</label>
                <input id="tanggalMulai" type="date" wire:model.live="tanggalMulai" class="input">
            </div>
            <div class="lg:col-span-3">
                <label for="tanggalSelesai" class="label">Tanggal Selesai</label>
                <input id="tanggalSelesai" type="date" wire:model.live="tanggalSelesai" class="input">
            </div>
            <div class="lg:col-span-2">
                <label for="kelasFilter" class="label">Kelas</label>
                <select id="kelasFilter" wire:model.live="kelasFilter" class="input">
                    <option value="">Semua Kelas</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-2">
                <label for="statusFilter" class="label">Status</label>
                <select id="statusFilter" wire:model.live="statusFilter" class="input">
                    <option value="">Semua Status</option>
                    <option value="hadir">Hadir</option>
                    <option value="terlambat">Terlambat</option>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                    <option value="alpha">Alpha</option>
                </select>
            </div>
            <div class="flex items-end lg:col-span-2 gap-2">
                <button type="button" wire:click="resetFilter" class="btn btn-md btn-ghost flex-1">Reset</button>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 xl:grid-cols-6">
        <div class="card-hover p-4 text-center animate-fade-up stagger-1">
            <p class="font-display text-2xl font-bold text-navy-800 dark:text-white">{{ number_format($stats['total'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-400">Total</p>
        </div>
        <div class="card-hover p-4 text-center animate-fade-up stagger-2">
            <p class="font-display text-2xl font-bold text-emerald-600 dark:text-emerald-300">{{ number_format($stats['hadir'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-400">Hadir</p>
        </div>
        <div class="card-hover p-4 text-center animate-fade-up stagger-3">
            <p class="font-display text-2xl font-bold text-amber-600 dark:text-amber-300">{{ number_format($stats['terlambat'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-400">Terlambat</p>
        </div>
        <div class="card-hover p-4 text-center animate-fade-up stagger-4">
            <p class="font-display text-2xl font-bold text-blue-600 dark:text-blue-300">{{ number_format($stats['izin'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-400">Izin</p>
        </div>
        <div class="card-hover p-4 text-center animate-fade-up stagger-5">
            <p class="font-display text-2xl font-bold text-blue-600 dark:text-blue-300">{{ number_format($stats['sakit'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-400">Sakit</p>
        </div>
        <div class="card-hover p-4 text-center animate-fade-up stagger-6">
            <p class="font-display text-2xl font-bold text-red-600 dark:text-red-300">{{ number_format($stats['alpha'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-400">Alpha</p>
        </div>
    </div>

    <div class="card relative overflow-hidden animate-fade-up stagger-3">
        <div wire:loading.flex class="absolute inset-0 z-10 items-center justify-center bg-white/70 backdrop-blur-sm dark:bg-navy-900/70">
            <svg class="h-8 w-8 animate-spin text-teal-500" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px]">
                <thead class="bg-slate-50 dark:bg-navy-900/60">
                    <tr>
                        <th class="th">Tanggal</th>
                        <th class="th">NISN</th>
                        <th class="th">Nama</th>
                        <th class="th">Kelas</th>
                        <th class="th">Jam Masuk</th>
                        <th class="th">Status</th>
                        <th class="th">Terlambat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $attendance)
                        <tr class="tr-hover" wire:key="lap-siswa-{{ $attendance->id }}">
                            <td class="td text-sm">{{ $attendance->formatted_date }}</td>
                            <td class="td font-mono text-sm">{{ $attendance->nisn }}</td>
                            <td class="td font-semibold text-slate-800 dark:text-white">{{ $attendance->student?->name ?? '-' }}</td>
                            <td class="td text-sm">{{ $attendance->student?->class?->name ?? '-' }}</td>
                            <td class="td text-sm">{{ $attendance->formatted_check_in }}</td>
                            <td class="td">
                                <span class="badge badge-{{ $attendance->status }}">{{ $attendance->status_label }}</span>
                            </td>
                            <td class="td text-sm {{ $attendance->late_minutes > 0 ? 'text-amber-600 font-semibold dark:text-amber-300' : '' }}">
                                {{ $attendance->late_minutes ? $attendance->late_minutes . ' menit' : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="flex flex-col items-center justify-center px-8 py-16 text-center">
                                    <svg class="mb-4 h-16 w-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                    <h3 class="text-lg font-semibold text-navy-700 dark:text-white">Tidak ada data</h3>
                                    <p class="mt-1 text-sm text-slate-400">Tidak ada data absensi untuk periode ini.</p>
                                    <button type="button" wire:click="resetFilter" class="btn btn-md btn-primary mt-5">Reset Filter</button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($attendances->hasPages())
            <div class="border-t border-slate-100 px-5 py-4 dark:border-navy-700/50">
                {{ $attendances->links() }}
            </div>
        @endif
    </div>
</div>
