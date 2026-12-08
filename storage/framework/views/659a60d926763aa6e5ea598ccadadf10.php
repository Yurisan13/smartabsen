<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Absensi - <?php echo e($settings->school_name); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .gradient-blue {
            background: linear-gradient(135deg, #2563eb 0%, #0ea5e9 100%);
        }
        .gradient-cyan {
            background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center bg-slate-100">
    <div class="w-full max-w-lg px-4">
        <!-- Logo & Title -->
        <div class="text-center mb-8">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($settings->logo_url): ?>
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl mb-4 overflow-hidden bg-white border border-slate-200 shadow-sm">
                    <img src="<?php echo e($settings->logo_url); ?>" alt="Logo" class="w-full h-full object-cover">
                </div>
            <?php else: ?>
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl gradient-blue mb-4">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <h1 class="text-3xl font-bold text-slate-800"><?php echo e($settings->school_name); ?></h1>
            <p class="text-slate-500 mt-2">Sistem Absensi Wajah</p>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <!-- Time -->
            <div class="text-center mb-6">
                <p class="text-4xl font-bold text-slate-800" id="current-time"><?php echo e(now()->format('H:i')); ?></p>
                <p class="text-slate-500 mt-1"><?php echo e(now()->locale('id')->isoFormat('dddd, D MMMM Y')); ?></p>
            </div>

            <!-- Selection Title -->
            <p class="text-center text-slate-600 mb-6">Pilih jenis absensi:</p>

            <!-- Buttons -->
            <div class="space-y-4">
                <a href="<?php echo e(route('attendance.student.index')); ?>" 
                   class="w-full py-4 px-6 gradient-blue text-white font-semibold rounded-xl hover:opacity-90 transition flex items-center justify-center gap-3 text-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    Absensi Siswa
                </a>
                <a href="<?php echo e(route('attendance.teacher.index')); ?>" 
                   class="w-full py-4 px-6 gradient-cyan text-white font-semibold rounded-xl hover:opacity-90 transition flex items-center justify-center gap-3 text-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Absensi Guru
                </a>
            </div>

            <!-- Admin Link -->
            <div class="mt-6 text-center">
                <a href="<?php echo e(route('login')); ?>" class="text-sm text-slate-400 hover:text-slate-600">
                    Login Admin →
                </a>
            </div>
        </div>

        <!-- Footer -->
        <p class="text-center text-slate-400 text-sm mt-6">
            &copy; <?php echo e(date('Y')); ?> SmartAbsen. All rights reserved.
        </p>
    </div>

    <script>
        // Update time every second
        setInterval(() => {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            document.getElementById('current-time').textContent = `${hours}:${minutes}`;
        }, 1000);
    </script>
</body>
</html>
<?php /**PATH C:\laragon\www\smartabsen\resources\views/attendance/landing.blade.php ENDPATH**/ ?>