<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Absensi Siswa - <?php echo e($settings->school_name); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .gradient-bg {
            background: linear-gradient(135deg, #2563eb 0%, #0ea5e9 100%);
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
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl gradient-bg mb-4">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <h1 class="text-3xl font-bold text-slate-800"><?php echo e($settings->school_name); ?></h1>
            <p class="text-slate-500 mt-2">Sistem Absensi Wajah Siswa</p>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <!-- Status -->
            <div class="flex items-center justify-center gap-2 mb-6">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($settings->attendance_enabled): ?>
                    <span class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></span>
                    <span class="text-sm text-green-600 font-medium">Absensi Aktif</span>
                <?php else: ?>
                    <span class="w-3 h-3 bg-red-500 rounded-full"></span>
                    <span class="text-sm text-red-600 font-medium">Absensi Nonaktif</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Time -->
            <div class="text-center mb-6">
                <p class="text-4xl font-bold text-slate-800" id="current-time"><?php echo e(now()->format('H:i')); ?></p>
                <p class="text-slate-500 mt-1"><?php echo e(now()->locale('id')->isoFormat('dddd, D MMMM Y')); ?></p>
            </div>

            <!-- Info -->
            <div class="bg-slate-50 rounded-xl p-4 mb-6">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-slate-400">Jam Masuk</p>
                        <p class="text-slate-800 font-semibold"><?php echo e($settings->getTodayCheckInTime('student') ?? '-'); ?></p>
                    </div>
                    <div>
                        <p class="text-slate-400">Jam Pulang</p>
                        <p class="text-slate-800 font-semibold"><?php echo e($settings->getTodayCheckOutTime('student') ?? '-'); ?></p>
                    </div>
                    <div>
                        <p class="text-slate-400">Toleransi</p>
                        <p class="text-slate-800 font-semibold"><?php echo e($settings->student_tolerance_minutes); ?> menit</p>
                    </div>
                    <div>
                        <p class="text-slate-400">Radius</p>
                        <p class="text-slate-800 font-semibold"><?php echo e($settings->geofence_radius); ?>m</p>
                    </div>
                </div>
            </div>

            <!-- Status Pulang (selalu terlihat) -->
            <div class="rounded-xl p-4 mb-6 border border-slate-200 bg-white">
                <?php $studentCheckout = $settings->getTodayCheckOutTime('student'); ?>
                <div class="flex items-start gap-3">
                    <div class="mt-0.5">
                        <svg id="ico-checkout-wait" class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <svg id="ico-checkout-ready" class="w-5 h-5 text-blue-600 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Status Pulang</p>
                        <p id="checkout-status" class="text-slate-800 font-semibold">
                            <?php echo e($studentCheckout ? 'Menunggu jam pulang ' . $studentCheckout : 'Jadwal pulang tidak tersedia'); ?>

                        </p>
                        <p id="checkout-countdown" class="text-xs text-slate-500 mt-1"></p>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($settings->attendance_enabled): ?>
                <div class="space-y-3">
                    <a href="<?php echo e(route('attendance.student.input-nisn', ['type' => 'check_in'])); ?>" 
                       class="w-full py-4 px-6 bg-green-600 text-white font-semibold rounded-xl hover:bg-green-700 transition flex items-center justify-center gap-3 text-lg text-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        Absen Masuk
                    </a>
                    <?php
                        $checkOutTime = $settings->getTodayCheckOutTime('student');
                        $canCheckOut = $checkOutTime && now()->format('H:i') >= $checkOutTime;
                    ?>
                    <a id="btn-checkout" href="<?php echo e(route('attendance.student.input-nisn', ['type' => 'check_out'])); ?>" 
                       class="w-full py-4 px-6 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition flex items-center justify-center gap-3 text-lg text-center <?php echo e($canCheckOut ? '' : 'opacity-50 cursor-not-allowed pointer-events-none'); ?>"
                       aria-disabled="<?php echo e($canCheckOut ? 'false' : 'true'); ?>">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Absen Pulang
                    </a>
                </div>
            <?php else: ?>
                <button disabled class="w-full py-4 px-6 bg-slate-300 text-slate-500 font-semibold rounded-xl cursor-not-allowed flex items-center justify-center gap-3 text-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    Absensi Dinonaktifkan
                </button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <!-- Admin Link -->
            <div class="mt-6 text-center space-y-2">
                <a href="<?php echo e(route('student.login')); ?>" class="block text-sm text-primary hover:text-indigo-600">
                    Dashboard Siswa →
                </a>
                <a href="<?php echo e(route('login')); ?>" class="block text-sm text-slate-400 hover:text-slate-600">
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
        // Update time every second and toggle checkout button when time >= checkout time
        const checkoutTimeStr = "<?php echo e($settings->getTodayCheckOutTime('student')); ?>";
        const checkoutBtn = document.getElementById('btn-checkout');
        const checkoutStatus = document.getElementById('checkout-status');
        const checkoutCountdown = document.getElementById('checkout-countdown');
        const icoWait = document.getElementById('ico-checkout-wait');
        const icoReady = document.getElementById('ico-checkout-ready');

        function updateClockAndButtons() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const current = `${hours}:${minutes}`;
            const clockEl = document.getElementById('current-time');
            if (clockEl) clockEl.textContent = current;

            if (checkoutTimeStr) {
                // Toggle button disabled state (keep visible)
                if (checkoutBtn) {
                    if (current >= checkoutTimeStr) {
                        checkoutBtn.classList.remove('opacity-50', 'cursor-not-allowed', 'pointer-events-none');
                        checkoutBtn.setAttribute('aria-disabled', 'false');
                    } else {
                        checkoutBtn.classList.add('opacity-50', 'cursor-not-allowed', 'pointer-events-none');
                        checkoutBtn.setAttribute('aria-disabled', 'true');
                    }
                }

                // Update status panel
                if (checkoutStatus && checkoutCountdown && icoWait && icoReady) {
                    if (current >= checkoutTimeStr) {
                        checkoutStatus.textContent = 'Sudah waktunya pulang';
                        checkoutCountdown.textContent = '';
                        icoWait.classList.add('hidden');
                        icoReady.classList.remove('hidden');
                    } else {
                        checkoutStatus.textContent = `Menunggu jam pulang ${checkoutTimeStr}`;
                        // countdown mm:ss
                        const [ch, cm] = checkoutTimeStr.split(':').map(Number);
                        const target = new Date();
                        target.setHours(ch, cm, 0, 0);
                        const diffMs = target - now;
                        const mm = String(Math.max(0, Math.floor(diffMs / 60000))).padStart(2, '0');
                        const ss = String(Math.max(0, Math.floor((diffMs % 60000) / 1000))).padStart(2, '0');
                        checkoutCountdown.textContent = `Mulai dalam ${mm}:${ss}`;
                        icoWait.classList.remove('hidden');
                        icoReady.classList.add('hidden');
                    }
                }
            }
        }

        updateClockAndButtons();
        setInterval(updateClockAndButtons, 1000);
    </script>
</body>
</html>
<?php /**PATH C:\laragon\www\smartabsen\resources\views/attendance/student/index.blade.php ENDPATH**/ ?>