<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Absensi Berhasil - <?php echo e($settings->school_name); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .gradient-bg {
            background: linear-gradient(135deg, #2563eb 0%, #0ea5e9 100%);
        }
        @keyframes success-pulse {
            0% { transform: scale(0.8); opacity: 0; }
            50% { transform: scale(1.1); opacity: 1; }
            100% { transform: scale(1); opacity: 1; }
        }
        .success-icon {
            animation: success-pulse 0.5s ease-out forwards;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center bg-slate-100">
    <div class="w-full max-w-lg px-4">
        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-xl p-8 text-center">
            <!-- Success Icon -->
            <div class="success-icon inline-flex items-center justify-center w-20 h-20 rounded-full bg-green-100 mb-6">
                <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <h1 class="text-2xl font-bold text-slate-800 mb-2">Absensi Berhasil!</h1>
            <p class="text-slate-500 mb-6">Data kehadiran Anda telah tercatat</p>

            <!-- Attendance Details -->
            <div class="bg-slate-50 rounded-xl p-6 mb-6 text-left" id="attendance-details">
                <!-- Will be populated by JavaScript -->
            </div>

            <!-- Current Time -->
            <div class="mb-6">
                <p class="text-3xl font-bold text-slate-800" id="current-time"><?php echo e(now()->format('H:i')); ?></p>
                <p class="text-slate-500"><?php echo e(now()->locale('id')->isoFormat('dddd, D MMMM Y')); ?></p>
            </div>

            <!-- Buttons -->
            <a href="#" id="dashboardLink" class="w-full py-4 px-6 bg-slate-100 text-slate-700 font-semibold rounded-xl hover:bg-slate-200 transition flex items-center justify-center gap-2 mb-3">
                <span>Lihat Dashboard</span>
            </a>
            <a href="<?php echo e(route('attendance.student.index')); ?>" 
               class="w-full py-4 px-6 bg-primary text-white font-semibold rounded-xl hover:bg-blue-700 transition flex items-center justify-center gap-2">
                <span>Selesai</span>
            </a>
        </div>

        <!-- Footer -->
        <p class="text-center text-slate-400 text-sm mt-6">
            &copy; <?php echo e(date('Y')); ?> SmartAbsen. All rights reserved.
        </p>
    </div>

    <script>
        // Get attendance data from sessionStorage
        const data = JSON.parse(sessionStorage.getItem('attendance_data') || '{}');
        
        // Populate attendance details
        const detailsContainer = document.getElementById('attendance-details');
        
        if (Object.keys(data).length > 0) {
            let html = '<div class="space-y-4">';
            
            html += `<div class="flex justify-between items-center">
                <span class="text-slate-500">Nama</span>
                <span class="font-semibold text-slate-800">${data.student_name || '-'}</span>
            </div>`;
            
            html += `<div class="flex justify-between items-center">
                <span class="text-slate-500">Kelas</span>
                <span class="font-semibold text-slate-800">${data.class || '-'}</span>
            </div>`;
            
            html += `<div class="flex justify-between items-center">
                <span class="text-slate-500">Jenis</span>
                <span class="font-semibold text-slate-800">${data.type || '-'}</span>
            </div>`;
            
            html += `<div class="flex justify-between items-center">
                <span class="text-slate-500">Waktu</span>
                <span class="font-semibold text-slate-800">${data.time || '-'}</span>
            </div>`;
            
            if (data.type === 'Masuk') {
                const statusClass = data.status === 'hadir' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700';
                const lateText = data.late_minutes > 0 ? ` (${data.late_minutes} menit)` : '';
                html += `<div class="flex justify-between items-center">
                    <span class="text-slate-500">Status</span>
                    <span class="px-3 py-1 rounded-full text-sm font-medium ${statusClass}">
                        ${data.status_label || '-'}${lateText}
                    </span>
                </div>`;
            } else if (data.type === 'Pulang') {
                html += `<div class="flex justify-between items-center">
                    <span class="text-slate-500">Status</span>
                    <span class="px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-700">
                        Sudah Pulang
                    </span>
                </div>`;
            }
            
            html += `<div class="flex justify-between items-center">
                <span class="text-slate-500">Akurasi Wajah</span>
                <span class="font-semibold text-slate-800">${data.confidence || 0}%</span>
            </div>`;
            
            if (data.within_geofence !== undefined) {
                const geoClass = data.within_geofence ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700';
                const geoText = data.within_geofence ? 'Di dalam area' : 'Di luar area';
                html += `<div class="flex justify-between items-center">
                    <span class="text-slate-500">Lokasi</span>
                    <span class="px-3 py-1 rounded-full text-sm font-medium ${geoClass}">
                        ${geoText}
                    </span>
                </div>`;
            }
            
            html += '</div>';
            detailsContainer.innerHTML = html;
            
            // Set dashboard link
            if (data.nisn) {
                document.getElementById('dashboardLink').href = '<?php echo e(route("student.dashboard", ["nisn" => "NISN_PLACEHOLDER"])); ?>'.replace('NISN_PLACEHOLDER', data.nisn);
            } else {
                document.getElementById('dashboardLink').style.display = 'none';
            }
            
            // Clear sessionStorage
            sessionStorage.removeItem('attendance_data');
        } else {
            // No data, redirect to index
            window.location.href = '<?php echo e(route('attendance.student.index')); ?>';
        }
        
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
<?php /**PATH C:\laragon\www\smartabsen\resources\views/attendance/student/success.blade.php ENDPATH**/ ?>