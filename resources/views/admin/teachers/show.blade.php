@extends('layouts.app')

@section('title', 'Detail Guru - ' . $teacher->name)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.teachers.index') }}" class="p-2 hover:bg-slate-100 rounded-lg transition">
            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <div class="flex-1">
            <h1 class="text-2xl font-bold text-slate-800">{{ $teacher->name }}</h1>
            <p class="text-slate-500 mt-1">{{ $teacher->nip ?? 'Honorer' }} - {{ $teacher->subject }}</p>
        </div>
        <div class="flex gap-2">
            @if($teacher->has_face_registered)
                <form method="POST" action="{{ route('admin.teachers.delete-face', $teacher->id) }}" onsubmit="return confirm('Hapus data wajah?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 text-red-600 border border-red-200 rounded-xl hover:bg-red-50 transition">
                        Hapus Wajah
                    </button>
                </form>
            @else
                <a href="{{ route('admin.teachers.face-registration', $teacher->id) }}" class="px-4 py-2 bg-secondary text-white rounded-xl hover:bg-cyan-600 transition">
                    Registrasi Wajah
                </a>
            @endif
            <a href="{{ route('admin.teachers.edit', $teacher->id) }}" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-xl hover:bg-slate-200 transition">
                Edit
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Teacher Info -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Profile Card -->
            <div class="bg-white rounded-xl shadow-sm p-6 text-center">
                @if($teacher->face_photo && Storage::exists($teacher->face_photo))
                    <img src="{{ Storage::url($teacher->face_photo) }}" alt="{{ $teacher->name }}" class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-slate-100">
                @else
                    <div class="w-32 h-32 rounded-full mx-auto bg-secondary/10 flex items-center justify-center border-4 border-slate-100">
                        <span class="text-4xl font-bold text-secondary">{{ strtoupper(substr($teacher->name, 0, 1)) }}</span>
                    </div>
                @endif
                <h2 class="mt-4 text-xl font-bold text-slate-800">{{ $teacher->name }}</h2>
                <p class="text-slate-500">{{ $teacher->subject }}</p>
                <div class="mt-3 flex flex-wrap justify-center gap-2">
                    <span class="px-3 py-1 text-sm font-medium rounded-full {{ $teacher->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $teacher->status_label }}
                    </span>
                    <span class="px-3 py-1 text-sm font-medium rounded-full 
                        {{ $teacher->employee_type === 'pns' ? 'bg-blue-100 text-blue-700' : '' }}
                        {{ $teacher->employee_type === 'honorer' ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $teacher->employee_type === 'kontrak' ? 'bg-purple-100 text-purple-700' : '' }}">
                        {{ $teacher->employee_type_label }}
                    </span>
                    @if($teacher->has_face_registered)
                        <span class="px-3 py-1 text-sm font-medium rounded-full bg-green-100 text-green-700">
                            Wajah Terdaftar
                        </span>
                    @endif
                </div>
            </div>

            <!-- Details -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-semibold text-slate-800 mb-4">Informasi Pribadi</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-500">NIP</span>
                        <span class="text-slate-800 font-mono">{{ $teacher->nip ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Email</span>
                        <span class="text-slate-800">{{ $teacher->email ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">No. HP</span>
                        <span class="text-slate-800">{{ $teacher->phone ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Jenis Kelamin</span>
                        <span class="text-slate-800">{{ $teacher->gender_label }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Tanggal Lahir</span>
                        <span class="text-slate-800">{{ $teacher->birth_date->format('d/m/Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Usia</span>
                        <span class="text-slate-800">{{ $teacher->age }} tahun</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Tanggal Bergabung</span>
                        <span class="text-slate-800">{{ $teacher->join_date->format('d/m/Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Masa Kerja</span>
                        <span class="text-slate-800">{{ $teacher->service_years }} tahun</span>
                    </div>
                    <div class="pt-2 border-t border-slate-100">
                        <span class="text-slate-500">Alamat</span>
                        <p class="text-slate-800 mt-1">{{ $teacher->address ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Attendance Stats -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-semibold text-slate-800 mb-4">Statistik Kehadiran</h3>
                <div class="grid grid-cols-5 gap-2 text-center">
                    <div class="p-2 bg-green-50 rounded-lg">
                        <p class="text-lg font-bold text-green-700">{{ $attendanceStats['hadir'] ?? 0 }}</p>
                        <p class="text-xs text-green-600">H</p>
                    </div>
                    <div class="p-2 bg-yellow-50 rounded-lg">
                        <p class="text-lg font-bold text-yellow-700">{{ $attendanceStats['terlambat'] ?? 0 }}</p>
                        <p class="text-xs text-yellow-600">T</p>
                    </div>
                    <div class="p-2 bg-blue-50 rounded-lg">
                        <p class="text-lg font-bold text-blue-700">{{ $attendanceStats['izin'] ?? 0 }}</p>
                        <p class="text-xs text-blue-600">I</p>
                    </div>
                    <div class="p-2 bg-blue-50 rounded-lg">
                        <p class="text-lg font-bold text-blue-700">{{ $attendanceStats['sakit'] ?? 0 }}</p>
                        <p class="text-xs text-blue-600">S</p>
                    </div>
                    <div class="p-2 bg-red-50 rounded-lg">
                        <p class="text-lg font-bold text-red-700">{{ $attendanceStats['alpha'] ?? 0 }}</p>
                        <p class="text-xs text-red-600">A</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance History -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm">
                <div class="p-6 border-b border-slate-100">
                    <h3 class="font-semibold text-slate-800">Riwayat Absensi</h3>
                </div>
                <div class="overflow-x-auto">
                    @if($teacher->attendances->count() > 0)
                        <table class="w-full">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Jam Masuk</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Jam Pulang</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($teacher->attendances as $attendance)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4 text-slate-800">{{ $attendance->formatted_date }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $attendance->formatted_check_in ?? '-' }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $attendance->formatted_check_out ?? '-' }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 text-xs font-medium rounded-full 
                                            {{ $attendance->status === 'hadir' ? 'bg-green-100 text-green-700' : '' }}
                                            {{ $attendance->status === 'terlambat' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                            {{ $attendance->status === 'izin' ? 'bg-blue-100 text-blue-700' : '' }}
                                            {{ $attendance->status === 'sakit' ? 'bg-blue-100 text-blue-700' : '' }}
                                            {{ $attendance->status === 'alpha' ? 'bg-red-100 text-red-700' : '' }}">
                                            {{ $attendance->status_label }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="p-12 text-center text-slate-400">
                            <p>Belum ada data absensi</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
