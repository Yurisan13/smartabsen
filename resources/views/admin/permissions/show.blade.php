@extends('layouts.app')

@section('title', 'Detail Permohonan')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.permissions.index', ['type' => $type]) }}" class="p-2 hover:bg-slate-100 rounded-lg transition">
            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <div class="flex-1">
            <h1 class="text-2xl font-bold text-slate-800">Detail Permohonan</h1>
            <p class="text-slate-500 mt-1">Permohonan #{{ $permission->id }}</p>
        </div>
        <div class="flex gap-2">
            @if($permission->isPending())
                <button type="button" onclick="document.getElementById('approveForm').classList.toggle('hidden')" 
                        class="px-4 py-2 bg-green-600 text-white rounded-xl hover:bg-green-700 transition">
                    Setujui
                </button>
                <button type="button" onclick="document.getElementById('rejectForm').classList.toggle('hidden')" 
                        class="px-4 py-2 bg-red-600 text-white rounded-xl hover:bg-red-700 transition">
                    Tolak
                </button>
            @endif
        </div>
    </div>

    <!-- Approve Form -->
    <div id="approveForm" class="hidden bg-green-50 rounded-xl p-6 border border-green-200">
        <h3 class="font-semibold text-green-800 mb-4">Setujui Permohonan</h3>
        <form method="POST" action="{{ route('admin.permissions.approve', [$permission->id, 'type' => $type]) }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-green-700 mb-2">Catatan (opsional)</label>
                <textarea name="note" rows="3" class="w-full px-4 py-3 border border-green-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500" placeholder="Catatan persetujuan..."></textarea>
            </div>
            <button type="submit" class="px-6 py-3 bg-green-600 text-white font-semibold rounded-xl hover:bg-green-700 transition">
                Konfirmasi Persetujuan
            </button>
        </form>
    </div>

    <!-- Reject Form -->
    <div id="rejectForm" class="hidden bg-red-50 rounded-xl p-6 border border-red-200">
        <h3 class="font-semibold text-red-800 mb-4">Tolak Permohonan</h3>
        <form method="POST" action="{{ route('admin.permissions.reject', [$permission->id, 'type' => $type]) }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-red-700 mb-2">Alasan Penolakan <span class="text-red-500">*</span></label>
                <textarea name="rejection_reason" rows="3" class="w-full px-4 py-3 border border-red-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500" placeholder="Alasan penolakan..." required></textarea>
            </div>
            <button type="submit" class="px-6 py-3 bg-red-600 text-white font-semibold rounded-xl hover:bg-red-700 transition">
                Konfirmasi Penolakan
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Request Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Applicant Card -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-semibold text-slate-800 mb-4">Informasi Pemohon</h3>
                @if($type === 'student')
                    <div class="flex items-center gap-4 mb-4">
                        @if($permission->student->face_photo && \Illuminate\Support\Facades\Storage::exists($permission->student->face_photo))
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($permission->student->face_photo) }}" alt="{{ $permission->student->name }}" class="w-16 h-16 rounded-full object-cover">
                        @else
                            <div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center">
                                <span class="text-xl font-bold text-primary">{{ strtoupper(substr($permission->student->name, 0, 1)) }}</span>
                            </div>
                        @endif
                        <div>
                            <p class="font-semibold text-slate-800 text-lg">{{ $permission->student->name }}</p>
                            <p class="text-slate-500">{{ $permission->student->nisn }}</p>
                            <p class="text-sm text-slate-400">{{ $permission->student->class->name ?? '-' }}</p>
                        </div>
                    </div>
                @else
                    <div class="flex items-center gap-4 mb-4">
                        @if($permission->teacher->face_photo && \Illuminate\Support\Facades\Storage::exists($permission->teacher->face_photo))
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($permission->teacher->face_photo) }}" alt="{{ $permission->teacher->name }}" class="w-16 h-16 rounded-full object-cover">
                        @else
                            <div class="w-16 h-16 rounded-full bg-secondary/10 flex items-center justify-center">
                                <span class="text-xl font-bold text-secondary">{{ strtoupper(substr($permission->teacher->name, 0, 1)) }}</span>
                            </div>
                        @endif
                        <div>
                            <p class="font-semibold text-slate-800 text-lg">{{ $permission->teacher->name }}</p>
                            <p class="text-slate-500">{{ $permission->teacher->nip ?? 'Honorer' }}</p>
                            <p class="text-sm text-slate-400">{{ $permission->teacher->subject }}</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Request Details -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-semibold text-slate-800 mb-4">Detail Permohonan</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center py-3 border-b border-slate-100">
                        <span class="text-slate-500">Tipe</span>
                        <span class="px-3 py-1 rounded-full text-sm font-medium {{ $permission->type === 'izin' ? 'bg-blue-100 text-blue-700' : 'bg-red-100 text-red-700' }}">
                            {{ $permission->type_label }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-slate-100">
                        <span class="text-slate-500">Tanggal</span>
                        <span class="text-slate-800 font-medium">{{ $permission->formatted_date_range }}</span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-slate-100">
                        <span class="text-slate-500">Durasi</span>
                        <span class="text-slate-800 font-medium">{{ $permission->duration_days }} hari</span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-slate-100">
                        <span class="text-slate-500">Status</span>
                        <span class="px-3 py-1 rounded-full text-sm font-medium 
                            {{ $permission->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $permission->status === 'approved' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $permission->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}">
                            {{ $permission->status_label }}
                        </span>
                    </div>
                    <div class="py-3">
                        <span class="text-slate-500 block mb-2">Alasan</span>
                        <p class="text-slate-800 bg-slate-50 rounded-xl p-4">{{ $permission->reason }}</p>
                    </div>
                    @if($permission->attachment)
                    <div class="py-3">
                        <span class="text-slate-500 block mb-2">Lampiran</span>
                        <a href="{{ \Illuminate\Support\Facades\Storage::url($permission->attachment) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 text-slate-700 rounded-xl hover:bg-slate-200 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                            </svg>
                            Lihat Lampiran
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Status Card -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-semibold text-slate-800 mb-4">Status Permohonan</h3>
                
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $permission->status !== 'pending' ? 'bg-green-100' : 'bg-yellow-100' }}">
                            @if($permission->status !== 'pending')
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            @else
                                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            @endif
                        </div>
                        <div>
                            <p class="font-medium text-slate-800">Diajukan</p>
                            <p class="text-xs text-slate-400">{{ $permission->created_at->locale('id')->isoFormat('D MMM Y, H:mm') }}</p>
                        </div>
                    </div>

                    @if($permission->isApproved())
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-medium text-slate-800">Disetujui</p>
                                <p class="text-xs text-slate-400">oleh {{ $permission->approver->name ?? '-' }}</p>
                            </div>
                        </div>
                    @elseif($permission->isRejected())
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-medium text-slate-800">Ditolak</p>
                                <p class="text-xs text-slate-400">oleh {{ $permission->approver->name ?? '-' }}</p>
                            </div>
                        </div>
                        @if($permission->rejection_reason)
                        <div class="mt-2 p-3 bg-red-50 rounded-lg">
                            <p class="text-sm text-red-700"><strong>Alasan:</strong> {{ $permission->rejection_reason }}</p>
                        </div>
                        @endif
                    @else
                        <div class="flex items-center gap-3 opacity-50">
                            <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-medium text-slate-400">Menunggu</p>
                                <p class="text-xs text-slate-300">Persetujuan admin</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
