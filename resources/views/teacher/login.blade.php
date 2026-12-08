<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Guru - {{ $settings->school_name }}</title>
    @vite(['resources/css/app.css'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .gradient-bg {
            background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center bg-slate-100">
    <div class="w-full max-w-lg px-4">
        <!-- Logo & Title -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl gradient-bg mb-4">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-slate-800">{{ $settings->school_name }}</h1>
            <p class="text-slate-500 mt-2">Portal Guru</p>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <h2 class="text-xl font-bold text-slate-800 mb-2 text-center">Lihat Dashboard</h2>
            <p class="text-slate-500 text-center mb-6">Masukkan NIP untuk melihat riwayat absensi</p>

            <!-- Form -->
            <form method="POST" action="{{ route('teacher.verify') }}">
                @csrf

                <div class="mb-6">
                    <label for="nip" class="block text-sm font-medium text-slate-700 mb-2">
                        Nomor Induk Pegawai (NIP)
                    </label>
                    <input type="text" id="nip" name="nip" value="{{ old('nip') }}" maxlength="20"
                        class="w-full px-4 py-4 border border-slate-200 rounded-xl focus:ring-2 focus:ring-secondary focus:border-secondary text-center text-xl font-mono tracking-widest"
                        placeholder="Masukkan NIP" required autofocus autocomplete="off">
                    <p class="text-xs text-slate-400 mt-2 text-center">Masukkan NIP Anda</p>
                    @error('nip')
                        <div class="mt-3 p-3 bg-red-50 text-red-700 rounded-lg text-sm flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="w-full py-4 px-6 bg-secondary text-white font-semibold rounded-xl hover:bg-cyan-600 transition flex items-center justify-center gap-2 text-lg">
                    <span>Lihat Dashboard</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </form>

            <!-- Back -->
            <div class="mt-6 text-center">
                <a href="{{ route('attendance.teacher.index') }}" class="text-sm text-slate-400 hover:text-slate-600">
                    ← Kembali ke Absensi
                </a>
            </div>
        </div>

        <!-- Footer -->
        <p class="text-center text-slate-400 text-sm mt-6">
            &copy; {{ date('Y') }} SmartAbsen. All rights reserved.
        </p>
    </div>
</body>
</html>
