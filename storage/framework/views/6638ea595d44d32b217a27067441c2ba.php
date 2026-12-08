<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Verifikasi Wajah <?php echo e(request()->query('type') === 'check_out' ? 'Pulang' : 'Masuk'); ?> - <?php echo e($settings->school_name); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        #video-container {
            position: relative;
            width: 100%;
            max-width: 480px;
            margin: 0 auto;
        }
        #video {
            width: 100%;
            border-radius: 16px;
            transform: scaleX(-1);
        }
        .face-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 180px;
            height: 220px;
            border: 3px dashed rgba(255, 255, 255, 0.8);
            border-radius: 50%;
            pointer-events: none;
        }
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 9999px;
            font-weight: 500;
        }
        .status-loading {
            background: #fef3c7;
            color: #92400e;
        }
        .status-success {
            background: #d1fae5;
            color: #065f46;
        }
        .status-error {
            background: #fee2e2;
            color: #991b1b;
        }
        
        /* Modal Overlay */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 50;
            padding: 16px;
        }
        .modal-overlay.hidden {
            display: none;
        }
        .modal-content {
            background: white;
            border-radius: 24px;
            max-width: 400px;
            width: 100%;
            padding: 32px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            animation: modalSlideIn 0.3s ease-out;
        }
        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-20px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
    </style>
</head>
<body class="min-h-screen bg-slate-100">
    <div class="w-full max-w-2xl mx-auto px-4 py-6">
        <!-- Header -->
        <div class="text-center mb-6">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($settings->logo_url): ?>
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl mb-3 overflow-hidden bg-white border border-slate-200 shadow-sm">
                    <img src="<?php echo e($settings->logo_url); ?>" alt="Logo" class="w-full h-full object-cover">
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <h1 class="text-2xl font-bold text-slate-800">Verifikasi Wajah</h1>
            <p class="text-slate-500 mt-1"><?php echo e(request()->query('type') === 'check_out' ? 'Absensi Pulang' : 'Absensi Masuk'); ?></p>
        </div>

        <!-- Student Info -->
        <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
            <div class="flex items-center gap-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($student->face_photo && \Illuminate\Support\Facades\Storage::exists($student->face_photo)): ?>
                    <img src="<?php echo e(\Illuminate\Support\Facades\Storage::url($student->face_photo)); ?>" alt="<?php echo e($student->name); ?>" class="w-14 h-14 rounded-full object-cover">
                <?php else: ?>
                    <div class="w-14 h-14 rounded-full bg-primary/10 flex items-center justify-center">
                        <span class="text-lg font-bold text-primary"><?php echo e(strtoupper(substr($student->name, 0, 1))); ?></span>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div>
                    <p class="font-semibold text-slate-800"><?php echo e($student->name); ?></p>
                    <p class="text-sm text-slate-500"><?php echo e($student->nisn); ?> - <?php echo e($student->class->name ?? '-'); ?></p>
                </div>
            </div>
        </div>

        <!-- Video Container -->
        <div class="bg-white rounded-2xl shadow-xl p-6 mb-6">
            <div id="video-container">
                <video id="video" autoplay muted playsinline></video>
                <div class="face-overlay"></div>
            </div>

            <!-- Status -->
            <div id="status-container" class="mt-4 text-center hidden">
                <div id="status-badge" class="status-badge status-loading">
                    <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 2.199.716 4.229 1.928 5.874l2.072-1.583z"></path>
                    </svg>
                    <span id="status-text">Memuat kamera...</span>
                </div>
            </div>

            <!-- GPS Warning -->
            <div id="gps-warning" class="mt-4 p-4 bg-amber-50 border border-amber-200 rounded-xl hidden">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-amber-600 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div class="flex-1">
                        <h4 class="font-semibold text-amber-800 mb-1">Lokasi GPS Diperlukan</h4>
                        <p class="text-sm text-amber-700">Izinkan akses lokasi untuk melanjutkan absensi. Absensi hanya dapat dilakukan dalam radius sekolah.</p>
                    </div>
                </div>
            </div>

            <!-- Instructions -->
            <div class="mt-4 p-4 bg-slate-50 rounded-xl">
                <h4 class="font-medium text-slate-700 mb-2">Petunjuk:</h4>
                <ul class="text-sm text-slate-600 space-y-1">
                    <li>Pastikan pencahayaan cukup terang</li>
                    <li>Posisikan wajah di dalam lingkaran</li>
                    <li>Tidak memakai kacamata atau masker</li>
                    <li>Wajah menghadap ke depan</li>
                    <li><strong>Aktifkan GPS dan izinkan akses lokasi</strong></li>
                </ul>
            </div>

            <!-- Buttons -->
            <div class="flex gap-3 mt-4">
                <a href="<?php echo e(route('attendance.student.input-nisn')); ?>" class="flex-1 py-3 px-4 bg-slate-100 text-slate-700 font-semibold rounded-xl hover:bg-slate-200 transition text-center">
                    Batal
                </a>
                <button id="verifyBtn" type="button" disabled class="flex-1 py-3 px-4 bg-primary text-white font-semibold rounded-xl hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                    Verifikasi Wajah
                </button>
            </div>
        </div>

        <!-- Back -->
        <div class="text-center">
            <a href="<?php echo e(route('attendance.student.input-nisn')); ?>" class="text-sm text-slate-400 hover:text-slate-600">
                Kembali
            </a>
        </div>
    </div>

    <!-- Modal Notifikasi Geofence -->
    <div id="geofence-modal" class="modal-overlay hidden">
        <div class="modal-content text-center">
            <!-- Icon Error -->
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-red-100 mb-4">
                <svg class="w-10 h-10 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            
            <!-- Title -->
            <h2 class="text-2xl font-bold text-slate-800 mb-2">Di Luar Area Sekolah</h2>
            
            <!-- Message -->
            <p class="text-slate-600 mb-4" id="geofence-message">
                Anda berada di luar area sekolah. Absensi hanya dapat dilakukan dalam radius sekolah.
            </p>
            
            <!-- Distance Info -->
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-slate-500 mb-1">Jarak Anda</p>
                        <p class="text-xl font-bold text-red-600" id="current-distance">-</p>
                    </div>
                    <div>
                        <p class="text-slate-500 mb-1">Radius Maksimal</p>
                        <p class="text-xl font-bold text-slate-700" id="max-distance">-</p>
                    </div>
                </div>
            </div>
            
            <!-- Info -->
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6 text-left">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="flex-1">
                        <p class="text-sm text-blue-800 font-medium mb-1">Tidak bisa ke sekolah?</p>
                        <p class="text-sm text-blue-700">Anda dapat mengajukan izin atau sakit melalui dashboard siswa.</p>
                    </div>
                </div>
            </div>
            
            <!-- Button -->
            <button onclick="closeGeofenceModal()" class="w-full py-3 px-4 bg-slate-800 text-white font-semibold rounded-xl hover:bg-slate-700 transition">
                Mengerti
            </button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.js"></script>
    <script>
        const studentNisn = '<?php echo e($student->nisn); ?>';
        const attendanceType = '<?php echo e(request()->query("type", "check_in")); ?>';
        const verifyUrl = '<?php echo e(route('attendance.student.verify-face')); ?>';
        const schoolLat = <?php echo e((float) $settings->latitude); ?>;
        const schoolLong = <?php echo e((float) $settings->longitude); ?>;
        const geofenceRadius = <?php echo e((int) $settings->geofence_radius); ?>;
        const allowGpsTestBypass = <?php echo e(app()->environment('local') ? 'true' : 'false'); ?>;
        
        let video, canvas, ctx;
        let faceDescriptor = null;
        let gpsLat = null;
        let gpsLong = null;
        let gpsAccuracy = null;
        let isVerifying = false;
        let detectionInterval = null;
        let faceDetected = false;
        let autoVerifyTimer = null;
        
        document.addEventListener('DOMContentLoaded', async () => {
            video = document.getElementById('video');
            canvas = document.createElement('canvas');
            ctx = canvas.getContext('2d');
            
            const verifyBtn = document.getElementById('verifyBtn');
            
            // Get GPS location - WAJIB
            if (navigator.geolocation) {
                if (allowGpsTestBypass && !window.isSecureContext && location.hostname !== 'localhost' && location.hostname !== '127.0.0.1') {
                    gpsLat = schoolLat;
                    gpsLong = schoolLong;
                    gpsAccuracy = 1;
                    document.getElementById('gps-warning').classList.add('hidden');
                    showStatus('success', 'Mode test lokal: GPS browser diblokir HTTP, memakai koordinat sekolah untuk pengujian.');
                } else {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        gpsLat = position.coords.latitude;
                        gpsLong = position.coords.longitude;
                        gpsAccuracy = position.coords.accuracy;
                        console.log('GPS acquired:', gpsLat, gpsLong, 'accuracy:', gpsAccuracy);
                        document.getElementById('gps-warning').classList.add('hidden');
                        const distance = calculateDistance(schoolLat, schoolLong, gpsLat, gpsLong);
                        if (gpsAccuracy > 500) {
                            showStatus('error', 'Akurasi GPS terlalu rendah (' + Math.round(gpsAccuracy) + ' meter). Aktifkan lokasi presisi tinggi atau gunakan HP di area terbuka.');
                        } else if (distance > geofenceRadius) {
                            showStatus('error', 'Anda berada di luar area sekolah. Jarak: ' + Math.round(distance) + 'm (Radius: ' + geofenceRadius + 'm)');
                        } else {
                            showStatus('success', 'Lokasi valid. Jarak dari sekolah: ' + Math.round(distance) + 'm (Akurasi GPS: ' + Math.round(gpsAccuracy) + 'm)');
                        }
                    },
                    (error) => {
                        console.error('GPS error:', error);
                        document.getElementById('gps-warning').classList.remove('hidden');
                        showStatus('error', getGpsErrorMessage(error));
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0
                    }
                );
                }
            } else {
                document.getElementById('gps-warning').classList.remove('hidden');
                showStatus('error', 'Browser tidak mendukung GPS. Gunakan browser yang mendukung geolocation.');
            }
            
            // Start camera
            const cameraStarted = await startCamera();
            if (!cameraStarted) return;

            // Load face-api models
            await loadModels();

            // Start face detection loop
            detectFace();
            
            verifyBtn.addEventListener('click', verifyFace);
        });
        
        async function loadModels() {
            if (typeof faceapi === 'undefined') {
                throw new Error('Library face-api.js gagal dimuat. Periksa koneksi internet atau CDN.');
            }

            try {
                const MODEL_URL = '/models';
                await faceapi.nets.ssdMobilenetv1.loadFromUri(MODEL_URL);
                await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL);
                await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);
                window.faceDetectionMode = 'ssd';
                console.log('Models loaded from local /models');
            } catch (localError) {
                console.warn('Local face models failed, using CDN fallback:', localError);
                const CDN_MODEL_URL = 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api/model';
                await faceapi.nets.tinyFaceDetector.loadFromUri(CDN_MODEL_URL);
                await faceapi.nets.faceLandmark68Net.loadFromUri(CDN_MODEL_URL);
                await faceapi.nets.faceRecognitionNet.loadFromUri(CDN_MODEL_URL);
                window.faceDetectionMode = 'tiny';
                console.log('Models loaded from CDN fallback');
            }
        }

        function createDetectionOptions() {
            if (window.faceDetectionMode === 'tiny') {
                return new faceapi.TinyFaceDetectorOptions({ inputSize: 416, scoreThreshold: 0.5 });
            }
            return new faceapi.SsdMobilenetv1Options({ minConfidence: 0.6 });
        }
        
        async function startCamera() {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({ 
                    video: { 
                        width: { ideal: 640 },
                        height: { ideal: 480 },
                        facingMode: 'user'
                    } 
                });
                video.srcObject = stream;
                
                await new Promise(resolve => video.onloadedmetadata = resolve);
                
                showStatus('success', 'Kamera aktif. Posisikan wajah Anda di lingkaran.');
                document.getElementById('verifyBtn').disabled = false;
                return true;
            } catch (err) {
                showStatus('error', getCameraErrorMessage(err));
                console.error(err);
                return false;
            }
        }
        
        async function detectFace() {
            const options = createDetectionOptions();
            const overlay = document.querySelector('.face-overlay');
            
            detectionInterval = setInterval(async () => {
                if (isVerifying) return;
                
                try {
                    const detection = await faceapi.detectSingleFace(video, options);
                    
                    if (detection) {
                        if (!faceDetected) {
                            faceDetected = true;
                            overlay.style.borderColor = 'rgba(34, 197, 94, 0.9)';
                            overlay.style.borderStyle = 'solid';
                            showStatus('success', 'Wajah terdeteksi! Absensi otomatis diproses...');
                            if (!autoVerifyTimer) {
                                autoVerifyTimer = setTimeout(() => {
                                    autoVerifyTimer = null;
                                    verifyFace();
                                }, 700);
                            }
                        }
                    } else {
                        if (autoVerifyTimer) {
                            clearTimeout(autoVerifyTimer);
                            autoVerifyTimer = null;
                        }
                        if (faceDetected) {
                            faceDetected = false;
                            overlay.style.borderColor = 'rgba(255, 255, 255, 0.8)';
                            overlay.style.borderStyle = 'dashed';
                            showStatus('loading', 'Mencari wajah...');
                        }
                    }
                } catch (e) {
                    // ignore detection errors in loop
                }
            }, 400);
        }
        
        async function verifyFace() {
            if (isVerifying) return;
            
            // Validasi GPS wajib
            if (gpsLat === null || gpsLong === null) {
                showStatus('error', 'Lokasi GPS diperlukan. Silakan izinkan akses lokasi dan muat ulang halaman.');
                document.getElementById('gps-warning').classList.remove('hidden');
                return;
            }
            
            isVerifying = true;
            
            const verifyBtn = document.getElementById('verifyBtn');
            verifyBtn.disabled = true;
            verifyBtn.textContent = 'Memverifikasi...';
            showStatus('loading', 'Mendeteksi wajah...');
            
            // Try multiple captures and use the best one
            let bestDetection = null;
            
            for (let attempt = 0; attempt < 3; attempt++) {
                const options = createDetectionOptions();
                const detection = await faceapi.detectSingleFace(video, options)
                    .withFaceLandmarks()
                    .withFaceDescriptor();
                
                if (detection) {
                    if (!bestDetection || detection.detection.score > bestDetection.detection.score) {
                        bestDetection = detection;
                    }
                    // If we got a good detection, no need for more attempts
                    if (detection.detection.score > 0.7) break;
                }
                
                // Small delay between attempts
                if (attempt < 2) await new Promise(r => setTimeout(r, 300));
            }
            
            if (!bestDetection) {
                showStatus('error', 'Wajah tidak terdeteksi. Pastikan wajah terlihat jelas dan pencahayaan cukup.');
                isVerifying = false;
                verifyBtn.disabled = false;
                verifyBtn.textContent = 'Verifikasi Wajah';
                return;
            }
            
            faceDescriptor = Array.from(bestDetection.descriptor);
            showStatus('loading', 'Memverifikasi wajah...');
            
            // Send to server
            try {
                console.log('Sending face descriptor, length:', faceDescriptor.length);
                
                const response = await fetch(verifyUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        nisn: studentNisn,
                        face_descriptor: faceDescriptor,
                        type: attendanceType,
                        gps_lat: gpsLat,
                        gps_long: gpsLong,
                        gps_accuracy: gpsAccuracy
                    })
                });
                
                const result = await response.json();
                console.log('Server response:', response.status, result);
                
                if (response.ok && result.success) {
                    if (detectionInterval) clearInterval(detectionInterval);
                    showStatus('success', result.message);
                    
                    // Store data for success page
                    sessionStorage.setItem('attendance_data', JSON.stringify(result.data));
                    
                    // Redirect to success page
                    setTimeout(() => {
                        window.location.href = '<?php echo e(route('attendance.student.success')); ?>';
                    }, 1000);
                } else {
                    // Handle various error responses
                    let errorMsg = result.message || 'Terjadi kesalahan';
                    if (response.status === 422 && result.errors) {
                        errorMsg = 'Data tidak valid: ' + Object.values(result.errors).flat().join(', ');
                    }
                    if (result.confidence) {
                        errorMsg += ' (Confidence: ' + result.confidence + '%)';
                    }
                    // Tampilkan modal jika di luar geofence
                    if (result.error_type === 'gps_accuracy') {
                        showStatus('error', result.message + ' Akurasi Anda: ' + result.accuracy + 'm (Maks: ' + result.max_accuracy + 'm)');
                    } else if (result.error_type === 'geofence') {
                        showGeofenceModal(result.message, result.distance, result.max_distance);
                    } else {
                        showStatus('error', errorMsg);
                    }
                    isVerifying = false;
                    verifyBtn.disabled = false;
                    verifyBtn.textContent = 'Verifikasi Wajah';
                }
            } catch (err) {
                showStatus('error', 'Terjadi kesalahan jaringan. Coba lagi.');
                console.error('Fetch error:', err);
                isVerifying = false;
                verifyBtn.disabled = false;
                verifyBtn.textContent = 'Verifikasi Wajah';
            }
        }
        
        function showStatus(type, message) {
            const container = document.getElementById('status-container');
            const badge = document.getElementById('status-badge');
            const text = document.getElementById('status-text');
            
            container.classList.remove('hidden');
            badge.className = `status-badge status-${type}`;
            text.textContent = message;
        }

        function getGpsErrorMessage(error) {
            if (!window.isSecureContext && location.hostname !== 'localhost' && location.hostname !== '127.0.0.1') {
                return 'GPS diblokir browser karena halaman belum HTTPS. Buka lewat HTTPS/tunnel untuk absensi dari HP.';
            }

            if (error.code === error.PERMISSION_DENIED) {
                return 'Akses lokasi ditolak. Izinkan lokasi untuk browser, lalu refresh halaman.';
            }

            if (error.code === error.POSITION_UNAVAILABLE) {
                return 'Lokasi tidak tersedia. Pastikan GPS aktif dan mode lokasi presisi tinggi menyala.';
            }

            if (error.code === error.TIMEOUT) {
                return 'GPS timeout. Coba refresh halaman atau gunakan HP di area terbuka.';
            }

            return 'Lokasi GPS diperlukan untuk absensi. Silakan izinkan akses lokasi.';
        }

        function getCameraErrorMessage(error) {
            if (!window.isSecureContext && location.hostname !== 'localhost' && location.hostname !== '127.0.0.1') {
                return 'Kamera diblokir browser karena halaman belum HTTPS. Untuk test di HP, buka aplikasi lewat HTTPS/tunnel.';
            }

            if (error.name === 'NotAllowedError' || error.name === 'PermissionDeniedError') {
                return 'Akses kamera ditolak. Izinkan kamera untuk browser, lalu refresh halaman.';
            }

            if (error.name === 'NotFoundError' || error.name === 'DevicesNotFoundError') {
                return 'Kamera tidak ditemukan di perangkat ini.';
            }

            if (error.name === 'NotReadableError' || error.name === 'TrackStartError') {
                return 'Kamera sedang digunakan aplikasi lain. Tutup aplikasi kamera lain lalu coba lagi.';
            }

            return 'Tidak dapat mengakses kamera. Pastikan izin kamera aktif dan gunakan browser yang mendukung kamera.';
        }

        function calculateDistance(lat1, lon1, lat2, lon2) {
            const earthRadius = 6371000;
            const lat1Rad = lat1 * Math.PI / 180;
            const lat2Rad = lat2 * Math.PI / 180;
            const deltaLat = (lat2 - lat1) * Math.PI / 180;
            const deltaLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(deltaLat / 2) * Math.sin(deltaLat / 2) +
                Math.cos(lat1Rad) * Math.cos(lat2Rad) *
                Math.sin(deltaLon / 2) * Math.sin(deltaLon / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            return earthRadius * c;
        }
        
        function showGeofenceModal(message, distance, maxDistance) {
            const modal = document.getElementById('geofence-modal');
            const messageEl = document.getElementById('geofence-message');
            const currentDistanceEl = document.getElementById('current-distance');
            const maxDistanceEl = document.getElementById('max-distance');
            
            messageEl.textContent = message;
            currentDistanceEl.textContent = distance + ' meter';
            maxDistanceEl.textContent = maxDistance + ' meter';
            
            modal.classList.remove('hidden');
            
            // Stop camera and detection
            if (detectionInterval) {
                clearInterval(detectionInterval);
                detectionInterval = null;
            }
        }
        
        function closeGeofenceModal() {
            const modal = document.getElementById('geofence-modal');
            modal.classList.add('hidden');
            
            // Redirect back
            window.location.href = '<?php echo e(route('attendance.student.input-nisn')); ?>';
        }
    </script>
</body>
</html>
<?php /**PATH C:\laragon\www\smartabsen\resources\views/attendance/student/face.blade.php ENDPATH**/ ?>