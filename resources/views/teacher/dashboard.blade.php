<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Guru - {{ $settings->school_name }}</title>
    @vite(['resources/css/app.css'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .tab-btn { @apply px-4 py-2 text-sm font-medium rounded-lg transition; }
        .tab-btn.active { @apply bg-cyan-600 text-white; }
        .tab-btn:not(.active) { @apply text-slate-600 hover:bg-slate-100; }
    </style>
</head>
<body class="min-h-screen bg-slate-100">
    <div class="max-w-5xl mx-auto px-4 py-6">

        {{-- Flash Messages --}}
        @if(session('success'))
        <div id="flash-success" class="mb-4 flex items-center gap-3 rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-green-700">
            <svg class="h-5 w-5 shrink-0 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <p class="text-sm font-medium">{{ session('success') }}</p>
        </div>
        @endif
        @if($errors->any())
        <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-red-700">
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
            </ul>
        </div>
        @endif

        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Dashboard Guru</h1>
                <p class="text-slate-500">{{ $settings->school_name }}</p>
            </div>
            <a href="{{ route('teacher.login') }}" class="text-sm text-slate-500 hover:text-slate-700">← Ganti Guru</a>
        </div>

        {{-- Teacher Info Card --}}
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <div class="flex items-center gap-4">
                @if($teacher->face_photo && \Illuminate\Support\Facades\Storage::exists($teacher->face_photo))
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($teacher->face_photo) }}" alt="{{ $teacher->name }}" class="w-16 h-16 rounded-full object-cover">
                @else
                    <div class="w-16 h-16 rounded-full bg-cyan-100 flex items-center justify-center">
                        <span class="text-xl font-bold text-cyan-600">{{ strtoupper(substr($teacher->name, 0, 1)) }}</span>
                    </div>
                @endif
                <div class="flex-1">
                    <h2 class="text-xl font-bold text-slate-800">{{ $teacher->name }}</h2>
                    <p class="text-slate-500">{{ $teacher->nip ?? 'Honorer' }} — {{ $teacher->subject }}</p>
                    @if($homeroomClass)
                    <span class="mt-1 inline-flex items-center gap-1 rounded-full bg-teal-100 px-2.5 py-0.5 text-xs font-semibold text-teal-700">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        Wali Kelas {{ $homeroomClass->name }}
                    </span>
                    @endif
                </div>
                <div class="text-right">
                    <p class="text-sm text-slate-400">{{ $teacher->employee_type_label }}</p>
                    <p class="text-sm text-slate-500">{{ $teacher->nip ?? 'NIP tidak tersedia' }}</p>
                </div>
            </div>
        </div>

        {{-- Today Status --}}
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">Status Hari Ini</h3>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-500">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</p>
                    @if($todayAttendance)
                        <p class="text-2xl font-bold text-slate-800 mt-1">{{ $todayAttendance->status_label }}</p>
                        @if($todayAttendance->check_in)
                        <p class="text-sm text-slate-400 mt-1">
                            Jam Masuk: {{ $todayAttendance->formatted_check_in }}
                            @if($todayAttendance->isLate())
                            <span class="text-yellow-600">({{ $todayAttendance->late_minutes }} menit terlambat)</span>
                            @endif
                        </p>
                        @endif
                    @else
                        <p class="text-2xl font-bold text-slate-400 mt-1">Belum Absen</p>
                    @endif
                </div>
                <div>
                    @if($todayAttendance)
                        <div class="w-16 h-16 rounded-full flex items-center justify-center
                            {{ $todayAttendance->status === 'hadir' ? 'bg-green-100' : '' }}
                            {{ $todayAttendance->status === 'terlambat' ? 'bg-yellow-100' : '' }}
                            {{ in_array($todayAttendance->status, ['izin','sakit']) ? 'bg-blue-100' : '' }}
                            {{ $todayAttendance->status === 'alpha' ? 'bg-red-100' : '' }}">
                            @if($todayAttendance->status === 'hadir')
                                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            @elseif($todayAttendance->status === 'terlambat')
                                <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @else
                                <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            @endif
                        </div>
                    @else
                        <a href="{{ route('attendance.teacher.index') }}" class="px-4 py-2 bg-cyan-600 text-white rounded-lg hover:bg-cyan-700 transition text-sm font-medium">Absen Sekarang</a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Stats Cards --}}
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
                <p class="text-2xl font-bold text-cyan-600">{{ $attendanceRate }}%</p>
                <p class="text-sm text-slate-500">Kehadiran</p>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════════════════ --}}
        {{-- PANEL WALI KELAS (hanya muncul jika guru adalah wali kelas)   --}}
        {{-- ══════════════════════════════════════════════════════════════ --}}
        @if($homeroomClass)
        @php $activeTab = session('success_tab', 'siswa'); @endphp
        <div class="bg-white rounded-xl shadow-sm mb-6 overflow-hidden" id="panel-wali-kelas">
            {{-- Panel Header --}}
            <div class="bg-gradient-to-r from-teal-600 to-cyan-600 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-white">Panel Wali Kelas</h3>
                        <p class="text-teal-100 text-sm">Kelas {{ $homeroomClass->name }} — {{ $homeroomClass->academic_year }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-2xl font-bold text-white">{{ $homeroomStudents->count() }}</p>
                        <p class="text-teal-100 text-xs">Siswa</p>
                    </div>
                </div>
            </div>

            {{-- Tab Navigation --}}
            <div class="border-b border-slate-100 px-6 pt-4 pb-0 flex gap-2 flex-wrap" id="wk-tabs">
                <button type="button" onclick="switchTab('siswa')" id="tab-siswa"
                    class="tab-wk px-4 py-2 text-sm font-medium rounded-t-lg border-b-2 transition {{ $activeTab === 'siswa' ? 'border-teal-600 text-teal-700 bg-teal-50' : 'border-transparent text-slate-600 hover:text-teal-600' }}">
                    📋 Daftar Siswa ({{ $homeroomStudents->count() }})
                </button>
                <button type="button" onclick="switchTab('tambah')" id="tab-tambah"
                    class="tab-wk px-4 py-2 text-sm font-medium rounded-t-lg border-b-2 transition {{ $activeTab === 'tambah' ? 'border-teal-600 text-teal-700 bg-teal-50' : 'border-transparent text-slate-600 hover:text-teal-600' }}">
                    ➕ Tambah Siswa
                </button>
                <button type="button" onclick="switchTab('import')" id="tab-import"
                    class="tab-wk px-4 py-2 text-sm font-medium rounded-t-lg border-b-2 transition {{ $activeTab === 'import' ? 'border-teal-600 text-teal-700 bg-teal-50' : 'border-transparent text-slate-600 hover:text-teal-600' }}">
                    📥 Import Excel
                </button>
                <button type="button" onclick="switchTab('izin')" id="tab-izin"
                    class="tab-wk px-4 py-2 text-sm font-medium rounded-t-lg border-b-2 transition {{ $activeTab === 'izin' ? 'border-teal-600 text-teal-700 bg-teal-50' : 'border-transparent text-slate-600 hover:text-teal-600' }}">
                    📝 Izin Siswa
                    @if($pendingStudentPerms->count() > 0)
                    <span class="ml-1 inline-flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-xs font-bold text-white">{{ $pendingStudentPerms->count() }}</span>
                    @endif
                </button>
            </div>

            {{-- ── Tab: Daftar Siswa ─────────────────────────────────── --}}
            <div id="content-siswa" class="p-6 {{ $activeTab !== 'siswa' ? 'hidden' : '' }}">
                @if($homeroomStudents->isEmpty())
                    <div class="text-center py-10">
                        <svg class="mx-auto h-12 w-12 text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <p class="text-slate-500 font-medium">Belum ada siswa di kelas ini</p>
                        <p class="text-slate-400 text-sm mt-1">Tambah siswa melalui tab "Tambah Siswa" atau "Import Excel"</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[600px] text-sm">
                            <thead>
                                <tr class="bg-slate-50">
                                    <th class="px-3 py-2 text-left text-xs font-semibold text-slate-500 uppercase">No</th>
                                    <th class="px-3 py-2 text-left text-xs font-semibold text-slate-500 uppercase">NISN</th>
                                    <th class="px-3 py-2 text-left text-xs font-semibold text-slate-500 uppercase">Nama</th>
                                    <th class="px-3 py-2 text-left text-xs font-semibold text-slate-500 uppercase">L/P</th>
                                    <th class="px-3 py-2 text-left text-xs font-semibold text-slate-500 uppercase">No HP Ortu</th>
                                    <th class="px-3 py-2 text-left text-xs font-semibold text-slate-500 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($homeroomStudents as $i => $s)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-3 py-2.5 text-slate-500">{{ $i + 1 }}</td>
                                    <td class="px-3 py-2.5 font-mono text-slate-700">{{ $s->nisn }}</td>
                                    <td class="px-3 py-2.5 font-medium text-slate-800">{{ $s->name }}</td>
                                    <td class="px-3 py-2.5">
                                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full text-xs font-bold {{ $s->gender === 'L' ? 'bg-blue-100 text-blue-700' : 'bg-pink-100 text-pink-700' }}">{{ $s->gender }}</span>
                                    </td>
                                    <td class="px-3 py-2.5 text-slate-500">{{ $s->parent_phone ?? '-' }}</td>
                                    <td class="px-3 py-2.5">
                                        <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-semibold {{ $s->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-500' }}">{{ $s->status === 'active' ? 'Aktif' : 'Nonaktif' }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- ── Tab: Tambah Siswa ─────────────────────────────────── --}}
            <div id="content-tambah" class="p-6 {{ $activeTab !== 'tambah' ? 'hidden' : '' }}">
                <h4 class="text-base font-semibold text-slate-800 mb-4">Tambah Siswa ke Kelas {{ $homeroomClass->name }}</h4>
                <form method="POST" action="{{ route('teacher.homeroom.student.store', ['id' => $teacher->id]) }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">NISN <span class="text-red-500">*</span></label>
                            <input type="text" name="nisn" value="{{ old('nisn') }}" maxlength="10"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500"
                                placeholder="10 digit NISN" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500"
                                placeholder="Nama lengkap siswa" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                            <select name="gender" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500" required>
                                <option value="">— Pilih —</option>
                                <option value="L" {{ old('gender') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('gender') === 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Lahir</label>
                            <input type="date" name="birth_date" value="{{ old('birth_date') }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">No HP Orang Tua</label>
                            <input type="text" name="parent_phone" value="{{ old('parent_phone') }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500"
                                placeholder="08xx...">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">No HP Siswa</label>
                            <input type="text" name="student_phone" value="{{ old('student_phone') }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500"
                                placeholder="08xx...">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
                        <textarea name="address" rows="2"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500"
                            placeholder="Alamat lengkap siswa">{{ old('address') }}</textarea>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700 transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Tambah Siswa
                        </button>
                    </div>
                </form>
            </div>

            {{-- ── Tab: Import Excel ─────────────────────────────────── --}}
            <div id="content-import" class="p-6 {{ $activeTab !== 'import' ? 'hidden' : '' }}">
                <div class="mb-4 flex items-start gap-3 rounded-xl bg-blue-50 border border-blue-200 p-4">
                    <svg class="h-5 w-5 shrink-0 text-blue-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div class="text-sm text-blue-700">
                        <p class="font-semibold mb-1">Petunjuk Import Excel</p>
                        <ul class="list-disc list-inside space-y-0.5 text-blue-600">
                            <li>Download template terlebih dahulu</li>
                            <li>Isi data mulai baris ke-6</li>
                            <li>Kolom <strong>NISN</strong>, <strong>Nama</strong>, dan <strong>Kelas</strong> wajib diisi</li>
                            <li>Nama kelas harus sesuai dengan yang terdaftar (misal: <strong>{{ $homeroomClass->name }}</strong>)</li>
                            <li>Format file: .xlsx atau .xls, maksimal 5MB</li>
                        </ul>
                    </div>
                </div>

                <div class="mb-5">
                    <a href="{{ route('teacher.homeroom.student.template', ['id' => $teacher->id]) }}"
                        class="inline-flex items-center gap-2 rounded-lg border border-teal-600 px-4 py-2 text-sm font-semibold text-teal-600 hover:bg-teal-50 transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Download Template Excel
                    </a>
                </div>

                <form method="POST" action="{{ route('teacher.homeroom.student.import', ['id' => $teacher->id]) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Upload File Excel <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input type="file" name="file" id="import-file" accept=".xlsx,.xls"
                                class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-teal-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-teal-700 border border-slate-300 rounded-lg p-1" required>
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700 transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                            Import Sekarang
                        </button>
                    </div>
                </form>
            </div>

            {{-- ── Tab: Izin Siswa ───────────────────────────────────── --}}
            <div id="content-izin" class="p-6 {{ $activeTab !== 'izin' ? 'hidden' : '' }}">
                @if($pendingStudentPerms->isEmpty())
                    <div class="text-center py-10">
                        <svg class="mx-auto h-12 w-12 text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-slate-500 font-medium">Tidak ada pengajuan izin yang menunggu</p>
                        <p class="text-slate-400 text-sm mt-1">Semua izin siswa sudah diproses</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($pendingStudentPerms as $perm)
                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="font-semibold text-slate-800">{{ $perm->student->name }}</span>
                                        <span class="text-xs text-slate-400">{{ $perm->student->nisn }}</span>
                                        <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-semibold {{ $perm->type === 'izin' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700' }}">
                                            {{ $perm->type_label }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-slate-600">{{ $perm->formatted_date_range }}</p>
                                    <p class="text-sm text-slate-500 mt-1">{{ $perm->reason }}</p>
                                    <p class="text-xs text-slate-400 mt-1">Diajukan: {{ $perm->created_at->locale('id')->diffForHumans() }}</p>
                                </div>
                                <div class="flex flex-col gap-2 shrink-0">
                                    {{-- Approve --}}
                                    <form method="POST" action="{{ route('teacher.homeroom.permission.approve', ['id' => $teacher->id, 'permId' => $perm->id]) }}">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-green-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-green-700 transition w-full justify-center">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            Setujui
                                        </button>
                                    </form>
                                    {{-- Reject --}}
                                    <button type="button" onclick="toggleReject({{ $perm->id }})"
                                        class="inline-flex items-center gap-1 rounded-lg border border-red-300 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50 transition w-full justify-center">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        Tolak
                                    </button>
                                </div>
                            </div>
                            {{-- Reject Form (hidden by default) --}}
                            <div id="reject-form-{{ $perm->id }}" class="hidden mt-3 border-t border-amber-200 pt-3">
                                <form method="POST" action="{{ route('teacher.homeroom.permission.reject', ['id' => $teacher->id, 'permId' => $perm->id]) }}">
                                    @csrf
                                    <div class="flex gap-2">
                                        <input type="text" name="rejection_reason" placeholder="Alasan penolakan (wajib diisi)..."
                                            class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-red-400 focus:outline-none focus:ring-1 focus:ring-red-400" required>
                                        <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700 transition">Kirim</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
        @endif
        {{-- ── END PANEL WALI KELAS ─────────────────────────────────── --}}

        {{-- Main Content: Attendance History + Own Permission --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Recent Attendance --}}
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

            {{-- Own Permission Requests --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-slate-800">Permohonan Izin Saya</h3>
                    <a href="{{ route('teacher.permission.create', ['id' => $teacher->id]) }}"
                       class="px-3 py-1.5 bg-cyan-600 text-white text-sm font-medium rounded-lg hover:bg-cyan-700 transition">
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
                    @forelse($recentRequests as $req)
                    <div class="py-2 border-b border-slate-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-800">{{ $req->type_label }}</p>
                                <p class="text-xs text-slate-400">{{ $req->formatted_date_range }}</p>
                            </div>
                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                {{ $req->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $req->status === 'approved' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $req->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}">
                                {{ $req->status_label }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">{{ $req->reason }}</p>
                    </div>
                    @empty
                    <p class="text-sm text-slate-400 text-center py-4">Belum ada permohonan izin</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="mt-8 text-center">
            <a href="{{ route('attendance.teacher.index') }}" class="text-sm text-cyan-600 hover:underline">
                Kembali ke Halaman Absensi
            </a>
        </div>
    </div>

    <script>
        // Tab switching
        function switchTab(tab) {
            const tabs    = ['siswa', 'tambah', 'import', 'izin'];
            const active  = 'border-teal-600 text-teal-700 bg-teal-50';
            const inactive= 'border-transparent text-slate-600 hover:text-teal-600';

            tabs.forEach(t => {
                const btn     = document.getElementById('tab-' + t);
                const content = document.getElementById('content-' + t);
                if (!btn || !content) return;
                if (t === tab) {
                    btn.className     = btn.className.replace(inactive, '').trim() + ' ' + active;
                    content.classList.remove('hidden');
                } else {
                    btn.className     = btn.className.replace(active, '').trim() + ' ' + inactive;
                    content.classList.add('hidden');
                }
            });
        }

        // Toggle reject form
        function toggleReject(permId) {
            const form = document.getElementById('reject-form-' + permId);
            if (form) form.classList.toggle('hidden');
        }

        // Auto-dismiss flash message
        setTimeout(() => {
            const flash = document.getElementById('flash-success');
            if (flash) flash.style.display = 'none';
        }, 4000);

        // Scroll to panel wali kelas if success_tab is set
        @if(session('success_tab'))
        document.addEventListener('DOMContentLoaded', function() {
            switchTab('{{ session('success_tab') }}');
            const panel = document.getElementById('panel-wali-kelas');
            if (panel) panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
        @endif
    </script>
</body>
</html>
