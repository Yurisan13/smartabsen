<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Absensi Guru - {{ $settings->school_name }}</title>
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
            @if($settings->logo_url)
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl mb-4 overflow-hidden bg-white border border-slate-200 shadow-sm">
                    <img src="{{ $settings->logo_url }}" alt="Logo" class="w-full h-full object-cover">
                </div>
            @else
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl gradient-bg mb-4">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
            @endif
            <h1 class="text-3xl font-bold text-slate-800">{{ $settings->school_name }}</h1>
            <p class="text-slate-500 mt-2">Sistem Absensi Wajah Guru</p>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <!-- Status -->
            <div class="flex items-center justify-center gap-2 mb-6">
                @if($settings->attendance_enabled)
                    <span class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></span>
                    <span class="text-sm text-green-600 font-medium">Absensi Aktif</span>
                @else
                    <span class="w-3 h-3 bg-red-500 rounded-full"></span>
                    <span class="text-sm text-red-600 font-medium">Absensi Nonaktif</span>
                @endif
            </div>

            <!-- Time -->
            <div class="text-center mb-6">
                <p class="text-4xl font-bold text-slate-800" id="current-time">{{ now()->format('H:i') }}</p>
                <p class="text-slate-500 mt-1">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</p>
            </div>

            <!-- Info -->
            <div class="bg-slate-50 rounded-xl p-4 mb-6">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-slate-400">Jam Masuk</p>
                        <p class="text-slate-800 font-semibold">{{ $settings->getTodayCheckInTime('teacher') ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400">Jam Pulang</p>
                        <p class="text-slate-800 font-semibold">{{ $settings->getTodayCheckOutTime('teacher') ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400">Toleransi</p>
                        <p class="text-slate-800 font-semibold">{{ $settings->teacher_tolerance_minutes }} menit</p>
                    </div>
                    <div>
                        <p class="text-slate-400">Radius</p>
                        <p class="text-slate-800 font-semibold">{{ $settings->geofence_radius }}m</p>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            @if($settings->attendance_enabled)
                <div class="space-y-3">
                    <a href="{{ route('attendance.teacher.input-nip', ['type' => 'check_in']) }}" 
                       class="w-full py-4 px-6 bg-green-600 text-white font-semibold rounded-xl hover:bg-green-700 transition flex items-center justify-center gap-3 text-lg text-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        Absen Masuk
                    </a>
                    @php
                        $checkOutTime = $settings->getTodayCheckOutTime('teacher');
                        $canCheckOut = $checkOutTime && now()->format('H:i') >= $checkOutTime;
                    @endphp
                    <a id="btn-checkout" href="{{ route('attendance.teacher.input-nip', ['type' => 'check_out']) }}" 
                       class="w-full py-4 px-6 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition flex items-center justify-center gap-3 text-lg text-center {{ $canCheckOut ? '' : 'opacity-50 cursor-not-allowed pointer-events-none' }}"
                       aria-disabled="{{ $canCheckOut ? 'false' : 'true' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Absen Pulang
                    </a>
                </div>
            @else
                <button disabled class="w-full py-4 px-6 bg-slate-300 text-slate-500 font-semibold rounded-xl cursor-not-allowed flex items-center justify-center gap-3 text-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    Absensi Dinonaktifkan
                </button>
            @endif

            <!-- Admin Link -->
            <div class="mt-6 text-center space-y-2">
                <a href="{{ route('teacher.login') }}" class="block text-sm text-secondary hover:text-cyan-600">
                    Dashboard Guru →
                </a>
                <a href="{{ route('login') }}" class="block text-sm text-slate-400 hover:text-slate-600">
                    Login Admin →
                </a>
            </div>
        </div>

        <!-- Footer -->
        <p class="text-center text-slate-400 text-sm mt-6">
            &copy; {{ date('Y') }} SmartAbsen. All rights reserved.
        </p>
    </div>

    <script>
        // Update time every second and toggle checkout button when time >= checkout time
        const checkoutTimeStr = "{{ $settings->getTodayCheckOutTime('teacher') }}";
        const checkoutBtn = document.getElementById('btn-checkout');

        function updateClockAndButtons() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const current = `${hours}:${minutes}`;
            const clockEl = document.getElementById('current-time');
            if (clockEl) clockEl.textContent = current;

            if (checkoutTimeStr && checkoutBtn) {
                if (current >= checkoutTimeStr) {
                    checkoutBtn.classList.remove('opacity-50', 'cursor-not-allowed', 'pointer-events-none');
                    checkoutBtn.setAttribute('aria-disabled', 'false');
                } else {
                    checkoutBtn.classList.add('opacity-50', 'cursor-not-allowed', 'pointer-events-none');
                    checkoutBtn.setAttribute('aria-disabled', 'true');
                }
            }
        }

        updateClockAndButtons();
        setInterval(updateClockAndButtons, 1000);
    </script>
</body>
</html>
