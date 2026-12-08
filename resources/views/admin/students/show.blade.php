@extends('layouts.app')

@section('title', 'Detail Siswa - ' . $student->name)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.students.index') }}" class="p-2 hover:bg-slate-100 rounded-lg transition">
            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <div class="flex-1">
            <h1 class="text-2xl font-bold text-slate-800">{{ $student->name }}</h1>
            <p class="text-slate-500 mt-1">NISN: {{ $student->nisn }}</p>
        </div>
        <div class="flex gap-2">
            @if($student->has_face_registered)
                <form method="POST" action="{{ route('admin.students.delete-face', $student->nisn) }}" onsubmit="return confirm('Hapus data wajah?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 text-red-600 border border-red-200 rounded-xl hover:bg-red-50 transition">
                        Hapus Wajah
                    </button>
                </form>
            @else
                <a href="{{ route('admin.students.face-registration', $student->nisn) }}" class="px-4 py-2 bg-primary text-white rounded-xl hover:bg-blue-700 transition">
                    Registrasi Wajah
                </a>
            @endif
            <a href="{{ route('admin.students.edit', $student->nisn) }}" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-xl hover:bg-slate-200 transition">
                Edit
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Student Info -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Profile Card -->
            <div class="bg-white rounded-xl shadow-sm p-6 text-center">
                @if($student->face_photo && Storage::exists($student->face_photo))
                    <img src="{{ Storage::url($student->face_photo) }}" alt="{{ $student->name }}" class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-slate-100">
                @else
                    <div class="w-32 h-32 rounded-full mx-auto bg-primary/10 flex items-center justify-center border-4 border-slate-100">
                        <span class="text-4xl font-bold text-primary">{{ strtoupper(substr($student->name, 0, 1)) }}</span>
                    </div>
                @endif
                <h2 class="mt-4 text-xl font-bold text-slate-800">{{ $student->name }}</h2>
                <p class="text-slate-500">{{ $student->class->name ?? '-' }}</p>
                <div class="mt-3">
                    <span class="px-3 py-1 text-sm font-medium rounded-full {{ $student->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $student->status_label }}
                    </span>
                    @if($student->has_face_registered)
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
                        <span class="text-slate-500">NISN</span>
                        <span class="text-slate-800 font-mono">{{ $student->nisn }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Jenis Kelamin</span>
                        <span class="text-slate-800">{{ $student->gender_label }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Tanggal Lahir</span>
                        <span class="text-slate-800">{{ $student->birth_date->format('d/m/Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Usia</span>
                        <span class="text-slate-800">{{ $student->age }} tahun</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">No. HP Ortu</span>
                        <span class="text-slate-800">{{ $student->parent_phone ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">No. HP Siswa</span>
                        <span class="text-slate-800">{{ $student->student_phone ?? '-' }}</span>
                    </div>
                    <div class="pt-2 border-t border-slate-100">
                        <span class="text-slate-500">Alamat</span>
                        <p class="text-slate-800 mt-1">{{ $student->address ?? '-' }}</p>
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

            <!-- Grade Card (Admin View) -->
            @php
                $gradeMap = [
                    'A' => ['bg'=>'from-amber-400 to-yellow-500','badge'=>'bg-amber-100 text-amber-700 border-amber-300','bar'=>'bg-amber-400','icon'=>'🏆','label'=>'Sempurna'],
                    'B' => ['bg'=>'from-slate-400 to-slate-500','badge'=>'bg-slate-100 text-slate-700 border-slate-300','bar'=>'bg-slate-400','icon'=>'🥈','label'=>'Baik'],
                    'C' => ['bg'=>'from-amber-600 to-amber-700','badge'=>'bg-orange-100 text-orange-700 border-orange-300','bar'=>'bg-amber-500','icon'=>'🥉','label'=>'Cukup'],
                    'D' => ['bg'=>'from-red-400 to-rose-500','badge'=>'bg-red-100 text-red-700 border-red-300','bar'=>'bg-red-400','icon'=>'📉','label'=>'Perlu Peningkatan'],
                ];
                $gm = $gradeMap[$gradeThisMonth['grade']] ?? $gradeMap['D'];
            @endphp
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="bg-gradient-to-r {{ $gm['bg'] }} px-5 py-3 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-white/80">Grade Bulan Ini</p>
                        <p class="text-sm font-semibold text-white">{{ now()->locale('id')->isoFormat('MMMM Y') }}</p>
                    </div>
                    <span class="text-3xl">{{ $gm['icon'] }}</span>
                </div>
                <div class="p-5">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-16 h-16 rounded-xl flex-shrink-0 flex flex-col items-center justify-center border-2 {{ $gm['badge'] }} font-black text-3xl">
                            {{ $gradeThisMonth['grade'] }}
                        </div>
                        <div class="flex-1">
                            <p class="font-bold text-slate-800">{{ $gm['label'] }}</p>
                            <p class="text-sm text-slate-500">{{ $gradeThisMonth['present'] }}/{{ $gradeThisMonth['schoolDays'] }} hari sekolah</p>
                            <div class="mt-2">
                                <div class="flex justify-between text-xs mb-1">
                                    <span class="text-slate-400">Kehadiran</span>
                                    <span class="font-bold text-slate-700">{{ $gradeThisMonth['percentage'] }}%</span>
                                </div>
                                <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full {{ $gm['bar'] }} rounded-full" style="width:{{ $gradeThisMonth['percentage'] }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if(count($yearlyGrades) > 0)
                    <div class="border-t border-slate-100 pt-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Riwayat Grade {{ now()->year }}</p>
                        <div class="grid grid-cols-3 gap-1.5">
                            @foreach($yearlyGrades as $mName => $mGrade)
                                @php $mgm = $gradeMap[$mGrade['grade']] ?? $gradeMap['D']; @endphp
                                <div class="flex items-center gap-1.5 p-1.5 rounded-lg border border-slate-100">
                                    <span class="w-6 h-6 rounded flex items-center justify-center text-xs font-black border {{ $mgm['badge'] }}">{{ $mGrade['grade'] }}</span>
                                    <div class="min-w-0">
                                        <p class="text-xs font-medium text-slate-600 truncate">{{ $mName }}</p>
                                        <p class="text-xs text-slate-400">{{ $mGrade['percentage'] }}%</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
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
                    @if($student->attendances->count() > 0)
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
                                @foreach($student->attendances as $attendance)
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
