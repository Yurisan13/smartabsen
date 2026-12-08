<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Absensi Dinonaktifkan - {{ $settings->school_name }}</title>
    @vite(['resources/css/app.css'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'DM Sans', sans-serif; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center bg-slate-100">
    <div class="w-full max-w-lg px-4">
        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-xl p-8 text-center">
            <!-- Icon -->
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-red-100 mb-6">
                <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>

            <h1 class="text-2xl font-bold text-slate-800 mb-2">Absensi Dinonaktifkan</h1>
            <p class="text-slate-500 mb-6">Sistem absensi guru sedang tidak aktif saat ini</p>

            <!-- Info -->
            <div class="bg-slate-50 rounded-xl p-4 mb-6 text-left">
                <p class="text-sm text-slate-600">
                    Sistem absensi telah dinonaktifkan oleh administrator. Silakan hubungi pihak sekolah untuk informasi lebih lanjut.
                </p>
            </div>

            <!-- School Info -->
            <div class="mb-6">
                <p class="text-lg font-semibold text-slate-800">{{ $settings->school_name }}</p>
            </div>

            <!-- Button -->
            <a href="{{ route('login') }}" 
               class="w-full py-4 px-6 bg-slate-100 text-slate-700 font-semibold rounded-xl hover:bg-slate-200 transition flex items-center justify-center gap-2">
                <span>Login Admin</span>
            </a>
        </div>

        <!-- Footer -->
        <p class="text-center text-slate-400 text-sm mt-6">
            &copy; {{ date('Y') }} SmartAbsen. All rights reserved.
        </p>
    </div>
</body>
</html>
