<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verifikasi Wajah {{ request()->query('type') === 'check_out' ? 'Pulang' : 'Masuk' }} - {{ $settings->school_name }}</title>
    @vite(['resources/css/app.css'])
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
    </style>
</head>
<body class="min-h-screen bg-slate-100">
    <div class="w-full max-w-2xl mx-auto px-4 py-6">
        <!-- Header -->
        <div class="text-center mb-6">
            @if($settings->logo_url)
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl mb-3 overflow-hidden bg-white border border-slate-200 shadow-sm">
                    <img src="{{ $settings->logo_url }}" alt="Logo" class="w-full h-full object-cover">
                </div>
            @endif
            <h1 class="text-2xl font-bold text-slate-800">Verifikasi Wajah</h1>
            <p class="text-slate-500 mt-1">{{ request()->query('type') === 'check_out' ? 'Absensi Pulang' : 'Absensi Masuk' }}</p>
        </div>

        <!-- Teacher Info -->
        <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
            <div class="flex items-center gap-4">
                @if($teacher->face_photo && \Illuminate\Support\Facades\Storage::exists($teacher->face_photo))
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($teacher->face_photo) }}" alt="{{ $teacher->name }}" class="w-14 h-14 rounded-full object-cover">
                @else
                    <div class="w-14 h-14 rounded-full bg-secondary/10 flex items-center justify-center">
                        <span class="text-lg font-bold text-secondary">{{ strtoupper(substr($teacher->name, 0, 1)) }}</span>
                    </div>
                @endif
                <div>
                    <p class="font-semibold text-slate-800">{{ $teacher->name }}</p>
                    <p class="text-sm text-slate-500">{{ $teacher->nip ?? 'Honorer' }} - {{ $teacher->subject }}</p>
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

            <!-- Instructions -->
            <div class="mt-4 p-4 bg-slate-50 rounded-xl">
                <h4 class="font-medium text-slate-700 mb-2">Petunjuk:</h4>
                <ul class="text-sm text-slate-600 space-y-1">
                    <li>â€¢ Pastikan pencahayaan cukup terang</li>
                    <li>â€¢ Posisikan wajah di dalam lingkaran</li>
                    <li>â€¢ Tidak memakai kacamata atau masker</li>
                    <li>â€¢ Wajah menghadap ke depan</li>
                </ul>
            </div>

            <!-- Buttons -->
            <div class="flex gap-3 mt-4">
                <a href="{{ route('attendance.teacher.input-nip') }}" class="flex-1 py-3 px-4 bg-slate-100 text-slate-700 font-semibold rounded-xl hover:bg-slate-200 transition text-center">
                    Batal
                </a>
                <button id="verifyBtn" type="button" disabled class="flex-1 py-3 px-4 bg-secondary text-white font-semibold rounded-xl hover:bg-cyan-600 transition disabled:opacity-50 disabled:cursor-not-allowed">
                    Verifikasi Wajah
                </button>
            </div>
        </div>

        <!-- Back -->
        <div class="text-center">
            <a href="{{ route('attendance.teacher.input-nip') }}" class="text-sm text-slate-400 hover:text-slate-600">
                â† Kembali
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.js"></script>
    <script>
        const teacherId = '{{ $teacher->id }}';
        const attendanceType = '{{ request()->query("type", "check_in") }}';
        const verifyUrl = '{{ route('attendance.teacher.verify-face') }}';
        
        let video, canvas, ctx;
        let faceDescriptor = null;
        let gpsLat = null;
        let gpsLong = null;
        let isVerifying = false;
        let detectionInterval = null;
        let faceDetected = false;
        
        document.addEventListener('DOMContentLoaded', async () => {
            video = document.getElementById('video');
            canvas = document.createElement('canvas');
            ctx = canvas.getContext('2d');
            
            const verifyBtn = document.getElementById('verifyBtn');
            
            // Get GPS location
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        gpsLat = position.coords.latitude;
                        gpsLong = position.coords.longitude;
                    },
                    (error) => {
                        console.log('GPS error:', error);
                    }
                );
            }
            
            // Load face-api models
            await loadModels();
            
            // Start camera
            await startCamera();
            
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
                
                // Start face detection loop
                detectFace();
            } catch (err) {
                showStatus('error', 'Tidak dapat mengakses kamera');
                console.error(err);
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
                            showStatus('success', 'Wajah terdeteksi! Tekan "Verifikasi Wajah"');
                        }
                    } else {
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
                    if (detection.detection.score > 0.7) break;
                }
                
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
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        teacher_id: teacherId,
                        face_descriptor: faceDescriptor,
                        type: attendanceType,
                        gps_lat: gpsLat,
                        gps_long: gpsLong
                    })
                });
                
                const result = await response.json();
                console.log('Server response:', response.status, result);
                
                if (response.ok && result.success) {
                    if (detectionInterval) clearInterval(detectionInterval);
                    showStatus('success', result.message);
                    
                    sessionStorage.setItem('attendance_data', JSON.stringify(result.data));
                    
                    setTimeout(() => {
                        window.location.href = '{{ route('attendance.teacher.success') }}';
                    }, 1000);
                } else {
                    let errorMsg = result.message || 'Terjadi kesalahan';
                    if (response.status === 422 && result.errors) {
                        errorMsg = 'Data tidak valid: ' + Object.values(result.errors).flat().join(', ');
                    }
                    if (result.confidence) {
                        errorMsg += ' (Confidence: ' + result.confidence + '%)';
                    }
                    showStatus('error', errorMsg);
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
    </script>
</body>
</html>
