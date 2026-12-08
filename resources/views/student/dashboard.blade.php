<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Siswa - {{ $settings->school_name }}</title>
    @vite(['resources/css/app.css'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'DM Sans', sans-serif; }

        /* Grade Badge Animations */
        @keyframes grade-pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(251,191,36,0.4); }
            50% { box-shadow: 0 0 0 14px rgba(251,191,36,0); }
        }
        @keyframes grade-pulse-silver {
            0%, 100% { box-shadow: 0 0 0 0 rgba(148,163,184,0.4); }
            50% { box-shadow: 0 0 0 14px rgba(148,163,184,0); }
        }
        @keyframes grade-pulse-bronze {
            0%, 100% { box-shadow: 0 0 0 0 rgba(180,120,60,0.4); }
            50% { box-shadow: 0 0 0 14px rgba(180,120,60,0); }
        }
        @keyframes grade-pulse-red {
            0%, 100% { box-shadow: 0 0 0 0 rgba(239,68,68,0.4); }
            50% { box-shadow: 0 0 0 14px rgba(239,68,68,0); }
        }
        @keyframes shine {
            0% { transform: translateX(-100%) skewX(-15deg); }
            100% { transform: translateX(300%) skewX(-15deg); }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
        }
        .grade-badge-A { background: linear-gradient(135deg,#f59e0b,#fbbf24,#d97706); animation: grade-pulse 2s infinite; }
        .grade-badge-B { background: linear-gradient(135deg,#94a3b8,#cbd5e1,#64748b); animation: grade-pulse-silver 2s infinite; }
        .grade-badge-C { background: linear-gradient(135deg,#b47c3c,#d4a05a,#8b5e2a); animation: grade-pulse-bronze 2s infinite; }
        .grade-badge-D { background: linear-gradient(135deg,#ef4444,#f87171,#dc2626); animation: grade-pulse-red 2s infinite; }
        .badge-float { animation: float 3s ease-in-out infinite; }
        .shine-effect { position: relative; overflow: hidden; }
        .shine-effect::after {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 40%; height: 100%;
            background: linear-gradient(to right, transparent, rgba(255,255,255,0.25), transparent);
            animation: shine 3s infinite 1s;
        }
        .progress-bar-animated {
            transition: width 1.2s cubic-bezier(.4,0,.2,1);
        }
        .grade-row-A { background: linear-gradient(90deg, rgba(251,191,36,0.08), transparent); }
        .grade-row-B { background: linear-gradient(90deg, rgba(148,163,184,0.08), transparent); }
        .grade-row-C { background: linear-gradient(90deg, rgba(180,120,60,0.08), transparent); }
        .grade-row-D { background: linear-gradient(90deg, rgba(239,68,68,0.08), transparent); }
    </style>
</head>
<body class="min-h-screen bg-slate-100">
    <div class="max-w-4xl mx-auto px-4 py-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Dashboard Siswa</h1>
                <p class="text-slate-500">{{ $settings->school_name }}</p>
            </div>
            <a href="{{ route('student.login') }}" class="text-sm text-slate-500 hover:text-slate-700">
                ← Ganti Siswa
            </a>
        </div>

        <!-- Student Info Card -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <div class="flex items-center gap-4">
                @if($student->face_photo && \Illuminate\Support\Facades\Storage::exists($student->face_photo))
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($student->face_photo) }}" alt="{{ $student->name }}" class="w-16 h-16 rounded-full object-cover">
                @else
                    <div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center">
                        <span class="text-xl font-bold text-primary">{{ strtoupper(substr($student->name, 0, 1)) }}</span>
                    </div>
                @endif
                <div class="flex-1">
                    <h2 class="text-xl font-bold text-slate-800">{{ $student->name }}</h2>
                    <p class="text-slate-500">{{ $student->nisn }} - {{ $student->class->name ?? '-' }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-slate-400">NISN</p>
                    <p class="text-lg font-mono font-semibold text-slate-800">{{ $student->nisn }}</p>
                </div>
            </div>
        </div>

        <!-- Today Status -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">Status Hari Ini</h3>
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-slate-500">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</p>
                    @if($todayAttendance)
                        {{-- Status badge --}}
                        <div class="flex items-center gap-2 mt-1 flex-wrap">
                            <p class="text-2xl font-bold 
                                {{ $todayAttendance->status === 'hadir' ? 'text-green-600' : '' }}
                                {{ $todayAttendance->status === 'terlambat' ? 'text-yellow-600' : '' }}
                                {{ $todayAttendance->status === 'izin' ? 'text-blue-600' : '' }}
                                {{ $todayAttendance->status === 'sakit' ? 'text-blue-600' : '' }}
                                {{ $todayAttendance->status === 'alpha' ? 'text-red-600' : '' }}">
                                {{ $todayAttendance->status_label }}
                            </p>
                            @if($todayAttendance->hasCheckedOut())
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-green-100 text-green-700 text-xs font-semibold rounded-full">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Sudah Pulang
                                </span>
                            @endif
                        </div>

                        {{-- Check-in info --}}
                        @if($todayAttendance->check_in)
                        <div class="mt-2 space-y-1">
                            <p class="text-sm text-slate-500 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                </svg>
                                <span>Masuk: <strong class="text-slate-700">{{ $todayAttendance->formatted_check_in }}</strong>
                                @if($todayAttendance->isLate())
                                    <span class="text-yellow-600 font-normal">({{ $todayAttendance->late_minutes }} mnt terlambat)</span>
                                @endif
                                </span>
                            </p>

                            {{-- Check-out info --}}
                            @if($todayAttendance->hasCheckedOut())
                            <p class="text-sm text-slate-500 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                <span>Pulang: <strong class="text-slate-700">{{ $todayAttendance->formatted_check_out }}</strong></span>
                            </p>
                            @else
                            <p class="text-sm text-orange-500 flex items-center gap-1.5">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Belum absen pulang
                            </p>
                            @endif
                        </div>
                        @endif
                    @else
                        <p class="text-2xl font-bold text-slate-400 mt-1">Belum Absen</p>
                    @endif
                </div>
                <div class="ml-4 shrink-0">
                    @if($todayAttendance)
                        <div class="w-16 h-16 rounded-full flex items-center justify-center
                            {{ $todayAttendance->hasCheckedOut() ? 'bg-green-100' : '' }}
                            {{ (!$todayAttendance->hasCheckedOut() && $todayAttendance->status === 'hadir') ? 'bg-green-100' : '' }}
                            {{ (!$todayAttendance->hasCheckedOut() && $todayAttendance->status === 'terlambat') ? 'bg-yellow-100' : '' }}
                            {{ $todayAttendance->status === 'izin' ? 'bg-blue-100' : '' }}
                            {{ $todayAttendance->status === 'sakit' ? 'bg-blue-100' : '' }}
                            {{ $todayAttendance->status === 'alpha' ? 'bg-red-100' : '' }}">
                            @if($todayAttendance->hasCheckedOut())
                                {{-- Sudah check-out = selesai --}}
                                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            @elseif($todayAttendance->status === 'hadir' || $todayAttendance->status === 'terlambat')
                                <svg class="w-8 h-8 {{ $todayAttendance->status === 'hadir' ? 'text-green-500' : 'text-yellow-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            @else
                                <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            @endif
                        </div>
                    @else
                        <a href="{{ route('attendance.student.index') }}" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-indigo-600 transition text-sm font-medium">
                            Absen Sekarang
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Grade Reward Card -->
        @php
            $gradeColors = [
                'A' => ['bg'=>'from-amber-400 to-yellow-500', 'text'=>'text-amber-900', 'light'=>'bg-amber-50 border-amber-200', 'bar'=>'bg-amber-400', 'icon'=>'🏆'],
                'B' => ['bg'=>'from-slate-400 to-slate-500', 'text'=>'text-slate-900', 'light'=>'bg-slate-50 border-slate-200', 'bar'=>'bg-slate-400', 'icon'=>'🥈'],
                'C' => ['bg'=>'from-amber-700 to-amber-800', 'text'=>'text-amber-100', 'light'=>'bg-orange-50 border-orange-200', 'bar'=>'bg-amber-600', 'icon'=>'🥉'],
                'D' => ['bg'=>'from-red-400 to-rose-500', 'text'=>'text-red-900', 'light'=>'bg-red-50 border-red-200', 'bar'=>'bg-red-400', 'icon'=>'📉'],
            ];
            $gc = $gradeColors[$gradeThisMonth['grade']] ?? $gradeColors['D'];
            $monthName = now()->locale('id')->isoFormat('MMMM Y');
        @endphp
        <div class="rounded-2xl border-2 {{ $gc['light'] }} shadow-lg overflow-hidden mb-6">
            <!-- Header ribbon -->
            <div class="bg-gradient-to-r {{ $gc['bg'] }} px-6 py-4 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest opacity-80 {{ $gradeThisMonth['grade'] === 'C' ? 'text-amber-100' : ($gradeThisMonth['grade'] === 'D' ? 'text-red-100' : 'text-white') }}">Grade Kehadiran</p>
                    <p class="text-sm font-semibold mt-0.5 {{ $gradeThisMonth['grade'] === 'C' ? 'text-amber-100' : ($gradeThisMonth['grade'] === 'D' ? 'text-red-100' : 'text-white') }} opacity-90">{{ $monthName }}</p>
                </div>
                <div class="badge-float text-5xl">{{ $gc['icon'] }}</div>
            </div>

            <div class="p-6">
                <div class="flex items-center gap-6">
                    <!-- Big grade badge -->
                    <div class="shine-effect grade-badge-{{ $gradeThisMonth['grade'] }} flex-shrink-0 w-24 h-24 rounded-2xl flex flex-col items-center justify-center shadow-lg">
                        <span class="text-4xl font-black text-white leading-none">{{ $gradeThisMonth['grade'] }}</span>
                        <span class="text-xs font-bold text-white/80 mt-1 uppercase tracking-wide">Grade</span>
                    </div>

                    <!-- Info -->
                    <div class="flex-1 min-w-0">
                        <p class="text-lg font-bold text-slate-800">{{ $gradeThisMonth['label'] }}</p>
                        <p class="text-sm text-slate-500 mt-0.5">{{ $gradeThisMonth['present'] }} dari {{ $gradeThisMonth['schoolDays'] }} hari sekolah</p>

                        <!-- Progress bar -->
                        <div class="mt-3">
                            <div class="flex justify-between text-xs font-semibold mb-1">
                                <span class="text-slate-500">Persentase Kehadiran</span>
                                <span class="font-bold text-slate-800">{{ $gradeThisMonth['percentage'] }}%</span>
                            </div>
                            <div class="h-3 bg-slate-100 rounded-full overflow-hidden">
                                <div
                                    class="h-full {{ $gc['bar'] }} rounded-full progress-bar-animated"
                                    style="width: {{ $gradeThisMonth['percentage'] }}%"
                                ></div>
                            </div>
                        </div>

                        <!-- Grade scale legend -->
                        <div class="flex gap-2 mt-3 flex-wrap">
                            @foreach(['A'=>['≥90%','text-amber-600','bg-amber-100'], 'B'=>['75–89%','text-slate-600','bg-slate-100'], 'C'=>['60–74%','text-orange-700','bg-orange-100'], 'D'=>['<60%','text-red-600','bg-red-100']] as $g => [$range, $tc, $bgc])
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold {{ $bgc }} {{ $tc }} {{ $gradeThisMonth['grade'] === $g ? 'ring-2 ring-offset-1 ring-current' : 'opacity-60' }}">
                                    {{ $g }}: {{ $range }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            @if(count($yearlyGrades) > 1)
            <!-- Yearly grade history -->
            <div class="border-t border-current/10 px-6 pb-6">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3 mt-4">Riwayat Grade Tahun Ini</p>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2">
                    @foreach($yearlyGrades as $mName => $mGrade)
                        @php
                            $mgc = $gradeColors[$mGrade['grade']] ?? $gradeColors['D'];
                        @endphp
                        <div class="grade-row-{{ $mGrade['grade'] }} flex items-center gap-2 p-2 rounded-xl border border-slate-100">
                            <div class="grade-badge-{{ $mGrade['grade'] }} w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0">
                                <span class="text-sm font-black text-white">{{ $mGrade['grade'] }}</span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-slate-700 truncate">{{ $mName }}</p>
                                <p class="text-xs text-slate-400">{{ $mGrade['percentage'] }}%</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-xl shadow-sm p-4 text-center">
                <p class="text-2xl font-bold text-green-600">{{ $statsThisMonth['hadir'] }}</p>
                <p class="text-sm text-slate-500">Hadir</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 text-center">
                <p class="text-2xl font-bold text-yellow-600">{{ $statsThisMonth['terlambat'] }}</p>
                <p class="text-sm text-slate-500">Terlambat</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 text-center">
                <p class="text-2xl font-bold text-blue-600">{{ $statsThisMonth['izin'] + $statsThisMonth['sakit'] }}</p>
                <p class="text-sm text-slate-500">Izin/Sakit</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 text-center">
                <p class="text-2xl font-bold text-primary">{{ $attendanceRate }}%</p>
                <p class="text-sm text-slate-500">Kehadiran</p>
            </div>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Recent Attendance -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Riwayat Absensi</h3>
                <div class="space-y-3">
                    @forelse($recentAttendances->take(10) as $attendance)
                    <div class="flex items-center justify-between py-2 border-b border-slate-100">
                        <div>
                            <p class="text-sm font-medium text-slate-800">{{ $attendance->formatted_date }}</p>
                            <p class="text-xs text-slate-400">{{ $attendance->formatted_check_in }}</p>
                        </div>
                        <span class="px-2 py-1 text-xs font-medium rounded-full 
                            {{ $attendance->status === 'hadir' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $attendance->status === 'terlambat' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $attendance->status === 'izin' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ $attendance->status === 'sakit' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ $attendance->status === 'alpha' ? 'bg-red-100 text-red-700' : '' }}">
                            {{ $attendance->status_label }}
                        </span>
                    </div>
                    @empty
                    <p class="text-sm text-slate-400 text-center py-4">Belum ada riwayat absensi</p>
                    @endforelse
                </div>
            </div>

            <!-- Permission Requests -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-slate-800">Permohonan Izin</h3>
                    <a href="{{ route('student.permission.create', ['nisn' => $student->nisn]) }}" 
                       class="px-3 py-1.5 bg-primary text-white text-sm font-medium rounded-lg hover:bg-indigo-600 transition">
                        + Ajukan Izin
                    </a>
                </div>
                
                @if($pendingRequests->count() > 0)
                <div class="mb-4 p-3 bg-yellow-50 rounded-lg">
                    <p class="text-sm text-yellow-700">
                        <strong>{{ $pendingRequests->count() }}</strong> permohonan menunggu persetujuan
                    </p>
                </div>
                @endif

                <div class="space-y-3">
                    @forelse($recentRequests as $request)
                    <div class="py-2 border-b border-slate-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-800">{{ $request->type_label }}</p>
                                <p class="text-xs text-slate-400">{{ $request->formatted_date_range }}</p>
                            </div>
                            <span class="px-2 py-1 text-xs font-medium rounded-full 
                                {{ $request->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $request->status === 'approved' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $request->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}">
                                {{ $request->status_label }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">{{ $request->reason }}</p>
                    </div>
                    @empty
                    <p class="text-sm text-slate-400 text-center py-4">Belum ada permohonan izin</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-8 text-center">
            <a href="{{ route('attendance.student.index') }}" class="text-sm text-primary hover:underline">
                Kembali ke Halaman Absensi
            </a>
        </div>
    </div>
</body>
</html>
