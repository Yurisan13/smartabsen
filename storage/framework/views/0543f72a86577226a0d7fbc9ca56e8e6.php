

<?php $__env->startSection('title', 'Registrasi Wajah - ' . $student->name); ?>

<?php $__env->startSection('styles'); ?>
<style>
    #video-container {
        position: relative;
        width: 100%;
        max-width: 640px;
        margin: 0 auto;
    }
    #video {
        width: 100%;
        border-radius: 12px;
        transform: scaleX(-1);
    }
    #canvas {
        display: none;
    }
    .face-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 200px;
        height: 250px;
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="<?php echo e(route('admin.students.index')); ?>" class="p-2 hover:bg-slate-100 rounded-lg transition">
            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Registrasi Wajah</h1>
            <p class="text-slate-500 mt-1"><?php echo e($student->name); ?> - <?php echo e($student->nisn); ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Video Container -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">Posisikan Wajah</h3>
            
            <div id="video-container">
                <video id="video" autoplay muted playsinline></video>
                <div class="face-overlay"></div>
            </div>
            <canvas id="canvas"></canvas>

            <!-- Status -->
            <div id="status-container" class="mt-4 text-center hidden">
                <div id="status-badge" class="status-badge status-loading">
                    <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 2.199.716 4.229 1.928 5.874l2.072-1.583z"></path>
                    </svg>
                    <span id="status-text">Mendeteksi wajah...</span>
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
                </ul>
            </div>

            <!-- Buttons -->
            <div class="flex gap-3 mt-4">
                <button id="startBtn" type="button" class="flex-1 py-3 px-4 bg-primary text-white font-semibold rounded-xl hover:bg-blue-700 transition">
                    Mulai Kamera
                </button>
                <button id="captureBtn" type="button" disabled class="flex-1 py-3 px-4 bg-green-600 text-white font-semibold rounded-xl hover:bg-green-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                    Ambil Foto
                </button>
            </div>
        </div>

        <!-- Student Info & Preview -->
        <div class="space-y-6">
            <!-- Student Card -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Informasi Siswa</h3>
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center">
                        <span class="text-xl font-bold text-primary"><?php echo e(strtoupper(substr($student->name, 0, 1))); ?></span>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-800"><?php echo e($student->name); ?></p>
                        <p class="text-sm text-slate-500"><?php echo e($student->nisn); ?></p>
                        <p class="text-sm text-slate-500"><?php echo e($student->class->name ?? '-'); ?></p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-slate-400">Jenis Kelamin</p>
                        <p class="text-slate-700"><?php echo e($student->gender_label); ?></p>
                    </div>
                    <div>
                        <p class="text-slate-400">Usia</p>
                        <p class="text-slate-700"><?php echo e($student->age); ?> tahun</p>
                    </div>
                </div>
            </div>

            <!-- Preview -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Preview</h3>
                <div id="preview-container" class="aspect-video bg-slate-100 rounded-xl flex items-center justify-center">
                    <p class="text-slate-400">Foto akan muncul di sini</p>
                </div>
                <img id="preview-image" class="hidden w-full rounded-xl mt-4" alt="Preview">
                
                <button id="saveBtn" type="button" disabled class="w-full mt-4 py-3 px-4 bg-green-600 text-white font-semibold rounded-xl hover:bg-green-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                    Simpan Data Wajah
                </button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.js"></script>
<script>
    const studentNisn = '<?php echo e($student->nisn); ?>';
    const storeUrl = '<?php echo e(route('admin.students.store-face', $student->nisn)); ?>';
    
    let video, canvas, ctx;
    let faceDescriptor = null;
    let capturedImage = null;
    let isCapturing = false;
    let autoSaved = false;
    
    document.addEventListener('DOMContentLoaded', async () => {
        video = document.getElementById('video');
        canvas = document.getElementById('canvas');
        ctx = canvas.getContext('2d');
        
        const startBtn = document.getElementById('startBtn');
        const captureBtn = document.getElementById('captureBtn');
        const saveBtn = document.getElementById('saveBtn');
        
        startBtn.disabled = true;
        startBtn.textContent = 'Memuat Model...';

        try {
            startBtn.textContent = 'Menyalakan Kamera...';
            await startCamera();
            startBtn.textContent = 'Memuat Model...';
            await loadModels();
            detectFace();
        } catch (error) {
            console.error('Model load error:', error);
            startBtn.textContent = 'Model Gagal Dimuat';
            alert('Registrasi wajah gagal dimulai. Pastikan izin kamera diberikan dan model face recognition dapat dimuat.');
            return;
        }
        
        startBtn.addEventListener('click', startCamera);
        captureBtn.addEventListener('click', captureFace);
        saveBtn.addEventListener('click', saveFaceData);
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
            if (video.srcObject) return;

            const stream = await navigator.mediaDevices.getUserMedia({ 
                video: { 
                    width: { ideal: 640 },
                    height: { ideal: 480 },
                    facingMode: 'user'
                } 
            });
            video.srcObject = stream;

            // Wait for video to be ready before returning
            await new Promise((resolve, reject) => {
                video.onloadedmetadata = () => {
                    video.play().then(resolve).catch(reject);
                };
                video.onerror = reject;
                setTimeout(() => reject(new Error('Timeout waiting for video')), 10000);
            });

            // Wait a moment for camera to stabilize (auto-exposure, white balance)
            await new Promise(r => setTimeout(r, 1000));

            document.getElementById('startBtn').disabled = true;
            document.getElementById('startBtn').textContent = 'Kamera Aktif';
            document.getElementById('captureBtn').disabled = true;
        } catch (err) {
            alert('Tidak dapat mengakses kamera. Pastikan izin kamera diberikan.');
            console.error(err);
            throw err;
        }
    }
    
    async function detectFace() {
        const options = createDetectionOptions();
        let stableCount = 0;
        const requiredStableFrames = 3;
        
        const interval = setInterval(async () => {
            if (isCapturing || autoSaved) return;

            const statusContainer = document.getElementById('status-container');
            const statusBadge = document.getElementById('status-badge');
            const statusText = document.getElementById('status-text');
            
            statusContainer.classList.remove('hidden');

            try {
                const detection = await faceapi.detectSingleFace(video, options)
                    .withFaceLandmarks()
                    .withFaceDescriptor();
                
                if (detection && detection.detection.score >= 0.7) {
                    stableCount++;
                    statusBadge.className = 'status-badge status-success';
                    statusText.textContent = `Wajah terdeteksi, menstabilkan... (${stableCount}/${requiredStableFrames})`;
                    
                    if (stableCount >= requiredStableFrames) {
                        statusText.textContent = 'Wajah terverifikasi, pendaftaran otomatis dimulai...';
                        document.getElementById('captureBtn').disabled = true;
                        clearInterval(interval);
                        await captureFace(true);
                    }
                } else {
                    stableCount = 0;
                    statusBadge.className = 'status-badge status-loading';
                    statusText.textContent = 'Mencari wajah...';
                }
            } catch (err) {
                stableCount = 0;
                statusBadge.className = 'status-badge status-loading';
                statusText.textContent = 'Mencari wajah...';
            }
        }, 400);
    }
    
    async function captureFace(autoSave = false) {
        const statusBadge = document.getElementById('status-badge');
        const statusText = document.getElementById('status-text');
        const captureBtn = document.getElementById('captureBtn');
        
        if (isCapturing || autoSaved) return;
        isCapturing = true;
        captureBtn.disabled = true;
        statusBadge.className = 'status-badge status-loading';
        statusText.textContent = 'Mengambil sampel wajah (1/3)...';
        
        // Capture multiple samples and average for better accuracy
        const descriptors = [];
        const options = createDetectionOptions();
        
        let attempts = 0;
        while (descriptors.length < 3 && attempts < 8) {
            attempts++;
            const detection = await faceapi.detectSingleFace(video, options)
                .withFaceLandmarks()
                .withFaceDescriptor();
            
            if (detection) {
                descriptors.push(Array.from(detection.descriptor));
                if (descriptors.length < 3) {
                    statusText.textContent = `Mengambil sampel wajah (${descriptors.length + 1}/3)...`;
                    await new Promise(r => setTimeout(r, 500));
                }
            } else {
                statusText.textContent = `Wajah belum stabil, mencoba ulang (${attempts}/8)...`;
                await new Promise(r => setTimeout(r, 500));
            }
        }
        
        if (descriptors.length >= 2) {
            // Average the descriptors for better accuracy
            const avgDescriptor = new Float32Array(128);
            for (let i = 0; i < 128; i++) {
                let sum = 0;
                for (const desc of descriptors) {
                    sum += desc[i];
                }
                avgDescriptor[i] = sum / descriptors.length;
            }
            faceDescriptor = Array.from(avgDescriptor);
            
            // Capture image
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            ctx.drawImage(video, 0, 0);
            capturedImage = canvas.toDataURL('image/jpeg', 0.8);
            
            // Show preview
            const previewContainer = document.getElementById('preview-container');
            const previewImage = document.getElementById('preview-image');
            previewImage.src = capturedImage;
            previewImage.classList.remove('hidden');
            previewContainer.classList.add('hidden');
            
            statusBadge.className = 'status-badge status-success';
            statusText.textContent = `Wajah berhasil dideteksi! (${descriptors.length} sampel)`;
            
            document.getElementById('saveBtn').disabled = false;
            if (autoSave) {
                await saveFaceData(true);
            }
        } else {
            statusBadge.className = 'status-badge status-error';
            statusText.textContent = 'Wajah tidak terdeteksi. Coba lagi.';
            isCapturing = false;
            detectFace();
        }
        
        if (!autoSave && !autoSaved) {
            captureBtn.disabled = false;
            isCapturing = false;
        }
    }
    
    async function saveFaceData(isAuto = false) {
        if (!faceDescriptor) {
            alert('Ambil foto terlebih dahulu');
            return;
        }
        
        autoSaved = true;
        const saveBtn = document.getElementById('saveBtn');
        saveBtn.disabled = true;
        saveBtn.textContent = isAuto ? 'Menyimpan Otomatis...' : 'Menyimpan...';
        
        try {
            const response = await fetch(storeUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    face_descriptor: faceDescriptor,
                    face_photo: capturedImage
                })
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert(isAuto ? 'Data wajah berhasil disimpan otomatis!' : 'Data wajah berhasil disimpan!');
                window.location.href = '<?php echo e(route('admin.students.index')); ?>';
            } else {
                alert(result.message || 'Gagal menyimpan data wajah');
                autoSaved = false;
                isCapturing = false;
                saveBtn.disabled = false;
                saveBtn.textContent = 'Simpan Data Wajah';
            }
        } catch (err) {
            alert('Terjadi kesalahan saat menyimpan data wajah. Periksa console browser dan log Laravel.');
            console.error(err);
            autoSaved = false;
            isCapturing = false;
            saveBtn.disabled = false;
            saveBtn.textContent = 'Simpan Data Wajah';
        }
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\smartabsen\resources\views/admin/students/face-registration.blade.php ENDPATH**/ ?>