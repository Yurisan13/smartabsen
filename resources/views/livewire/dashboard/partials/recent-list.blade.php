<div class="card overflow-hidden animate-fade-up">
    <div class="border-b border-slate-100 p-5 dark:border-navy-700/50">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h2 class="font-display text-lg font-bold text-navy-800 dark:text-white">{{ $title }}</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $present }}/{{ $total }} hadir hari ini</p>
            </div>
            <a href="{{ $href }}" wire:navigate class="text-sm font-semibold text-teal-600 hover:underline dark:text-teal-300">Lihat semua</a>
        </div>
    </div>

    <div class="p-5">
        @if(count($items) > 0)
            <div class="space-y-3">
                @foreach($items as $item)
                    <div class="rounded-2xl border border-slate-100 p-4 transition hover:border-teal-200 hover:bg-teal-50/30 dark:border-navy-700/50 dark:hover:border-teal-700/50 dark:hover:bg-teal-900/10" wire:key="recent-{{ $type }}-{{ $item['id'] }}">
                        <div class="flex items-start gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $type === 'student' ? 'bg-navy-100 text-navy-600 dark:bg-navy-700 dark:text-white' : 'bg-teal-100 text-teal-600 dark:bg-teal-900/30 dark:text-teal-300' }}">
                                <span class="text-sm font-bold">{{ strtoupper(substr($item['name'], 0, 1)) }}</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-slate-800 dark:text-white">{{ $item['name'] }}</p>
                                        <p class="text-xs text-slate-400">
                                            {{ $item['identifier'] }} · {{ $type === 'student' ? $item['class'] : $item['subject'] }}
                                        </p>
                                    </div>
                                    <span class="badge badge-{{ $item['status'] }} shrink-0">{{ $item['status_label'] }}</span>
                                </div>
                                <div class="mt-3 grid grid-cols-2 gap-2 text-xs text-slate-500 dark:text-slate-400 sm:grid-cols-4">
                                    <div>
                                        <span class="block text-slate-400">Masuk</span>
                                        <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $item['check_in'] }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-slate-400">Pulang</span>
                                        <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $item['check_out'] }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-slate-400">Terlambat</span>
                                        <span class="font-semibold {{ $item['late_minutes'] > 0 ? 'text-amber-600 dark:text-amber-300' : 'text-slate-700 dark:text-slate-200' }}">
                                            {{ $item['late_minutes'] > 0 ? $item['late_minutes'].' menit' : '-' }}
                                        </span>
                                    </div>
                                    <div>
                                        <span class="block text-slate-400">Metode</span>
                                        <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $item['method'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="flex flex-col items-center justify-center py-10 text-center text-slate-400">
                <svg class="mb-3 h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <p class="font-medium">Belum ada data absensi hari ini</p>
            </div>
        @endif
    </div>
</div>
