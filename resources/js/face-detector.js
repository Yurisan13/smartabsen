/**
 * FaceDetector - Wrapper for face-api.js
 * SmartAbsen Face Detection Module
 * 
 * Uses: SSD MobileNet V1 + Face Landmark 68 + Face Recognition Net
 * Model path: /models/
 */

class FaceDetector {
    constructor(options = {}) {
        this.options = {
            modelPath: '/models',
            detectionConfidence: 0.85,
            recognitionThreshold: 0.45,
            livenessFrames: 5,
            maxRetry: 3,
            cooldownMinutes: 5,
            ...options
        };

        this.modelsLoaded = false;
        this.video = null;
        this.canvas = null;
        this.stream = null;
        this.isDetecting = false;
        this.retryCount = 0;
        this.livenessCounter = 0;
        this.lastDescriptor = null;
        this.onStatusChange = null;
        this.onDetection = null;
        this.onError = null;
        this.cooldownUntil = null;
    }

    /**
     * Load face-api.js models
     */
    async loadModels() {
        try {
            this.setStatus('loading_models', 'Memuat model deteksi wajah...');

            // Check if face-api is loaded
            if (typeof faceapi === 'undefined') {
                throw new Error('face-api.js tidak ditemukan. Pastikan library sudah dimuat.');
            }

            // Set model path
            faceapi.nets.ssdMobilenetv1.uri = this.options.modelPath;
            faceapi.nets.faceLandmark68Net.uri = this.options.modelPath;
            faceapi.nets.faceRecognitionNet.uri = this.options.modelPath;

            // Load models
            await Promise.all([
                faceapi.nets.ssdMobilenetv1.loadFromUri(this.options.modelPath),
                faceapi.nets.faceLandmark68Net.loadFromUri(this.options.modelPath),
                faceapi.nets.faceRecognitionNet.loadFromUri(this.options.modelPath)
            ]);

            this.modelsLoaded = true;
            this.setStatus('models_loaded', 'Model berhasil dimuat');
            return true;
        } catch (error) {
            this.handleError('Gagal memuat model: ' + error.message);
            return false;
        }
    }

    /**
     * Initialize camera
     */
    async initCamera(videoElement, canvasElement) {
        try {
            this.video = videoElement;
            this.canvas = canvasElement;

            this.setStatus('camera_starting', 'Mengaktifkan kamera...');

            // Request camera access
            this.stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: 'user',
                    width: { ideal: 640 },
                    height: { ideal: 480 }
                },
                audio: false
            });

            this.video.srcObject = this.stream;
            await this.video.play();

            // Set canvas dimensions
            this.canvas.width = this.video.videoWidth;
            this.canvas.height = this.video.videoHeight;

            this.setStatus('camera_ready', 'Kamera aktif, arahkan wajah Anda');
            return true;
        } catch (error) {
            this.handleError('Gagal mengakses kamera: ' + error.message);
            return false;
        }
    }

    /**
     * Start face detection loop
     */
    async startDetection(referenceDescriptor = null) {
        if (!this.modelsLoaded) {
            await this.loadModels();
        }

        if (!this.video || !this.stream) {
            this.handleError('Kamera belum diaktifkan');
            return;
        }

        // Check cooldown
        if (this.cooldownUntil && new Date() < this.cooldownUntil) {
            const remaining = Math.ceil((this.cooldownUntil - new Date()) / 1000);
            this.handleError(`Tunggu ${remaining} detik sebelum mencoba lagi`);
            return;
        }

        this.isDetecting = true;
        this.referenceDescriptor = referenceDescriptor;
        this.livenessCounter = 0;
        this.setStatus('detecting', 'Mendeteksi wajah...');

        this.detectLoop();
    }

    /**
     * Detection loop
     */
    async detectLoop() {
        if (!this.isDetecting) return;

        try {
            // Detect faces
            const detections = await faceapi
                .detectAllFaces(this.video, new faceapi.SsdMobilenetv1Options({
                    minConfidence: this.options.detectionConfidence
                }))
                .withFaceLandmarks()
                .withFaceDescriptors();

            // Clear canvas
            const ctx = this.canvas.getContext('2d');
            ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);

            // Validate detection
            if (detections.length === 0) {
                this.setStatus('no_face', 'Tidak ada wajah terdeteksi');
                this.livenessCounter = 0;
                requestAnimationFrame(() => this.detectLoop());
                return;
            }

            if (detections.length > 1) {
                this.setStatus('multiple_faces', 'Hanya boleh 1 wajah dalam frame');
                this.livenessCounter = 0;
                requestAnimationFrame(() => this.detectLoop());
                return;
            }

            const detection = detections[0];

            // Draw bounding box
            this.drawDetection(ctx, detection);

            // Check detection confidence
            if (detection.detection.score < this.options.detectionConfidence) {
                this.setStatus('low_confidence', 'Wajah tidak jelas, pastikan pencahayaan cukup');
                this.livenessCounter = 0;
                requestAnimationFrame(() => this.detectLoop());
                return;
            }

            // Liveness check - increment counter for consecutive valid frames
            this.livenessCounter++;
            this.setStatus('face_detected', `Wajah terdeteksi (${this.livenessCounter}/${this.options.livenessFrames})`);

            // Draw progress
            this.drawLivenessProgress(ctx, this.livenessCounter);

            // Check if liveness threshold reached
            if (this.livenessCounter >= this.options.livenessFrames) {
                // If reference descriptor provided, match face
                if (this.referenceDescriptor) {
                    const distance = faceapi.euclideanDistance(
                        detection.descriptor,
                        this.referenceDescriptor
                    );

                    if (distance <= this.options.recognitionThreshold) {
                        this.setStatus('face_matched', 'Wajah cocok! Memverifikasi...');
                        this.isDetecting = false;

                        if (this.onDetection) {
                            this.onDetection({
                                descriptor: Array.from(detection.descriptor),
                                confidence: detection.detection.score,
                                distance: distance,
                                matched: true
                            });
                        }
                        return;
                    } else {
                        this.retryCount++;
                        this.livenessCounter = 0;

                        if (this.retryCount >= this.options.maxRetry) {
                            this.activateCooldown();
                            this.isDetecting = false;
                            this.handleError('Maksimal percobaan tercapai. Coba lagi nanti.');
                            return;
                        }

                        this.setStatus('face_not_matched', `Wajah tidak cocok, coba lagi (${this.retryCount}/${this.options.maxRetry})`);
                    }
                } else {
                    // No reference - just capture descriptor
                    this.setStatus('face_captured', 'Wajah berhasil dideteksi');
                    this.isDetecting = false;

                    if (this.onDetection) {
                        this.onDetection({
                            descriptor: Array.from(detection.descriptor),
                            confidence: detection.detection.score,
                            matched: null
                        });
                    }
                    return;
                }
            }

            requestAnimationFrame(() => this.detectLoop());
        } catch (error) {
            this.handleError('Error deteksi: ' + error.message);
            this.isDetecting = false;
        }
    }

    /**
     * Draw detection bounding box and landmarks
     */
    drawDetection(ctx, detection) {
        const box = detection.detection.box;
        const landmarks = detection.landmarks;

        // Draw bounding box
        ctx.strokeStyle = '#2563eb';
        ctx.lineWidth = 2;
        ctx.strokeRect(box.x, box.y, box.width, box.height);

        // Draw landmarks
        ctx.fillStyle = 'rgba(37, 99, 235, 0.5)';
        landmarks.positions.forEach(point => {
            ctx.beginPath();
            ctx.arc(point.x, point.y, 2, 0, 2 * Math.PI);
            ctx.fill();
        });
    }

    /**
     * Draw liveness progress indicator
     */
    drawLivenessProgress(ctx, count) {
        const progress = count / this.options.livenessFrames;
        const barWidth = 200;
        const barHeight = 10;
        const x = (this.canvas.width - barWidth) / 2;
        const y = this.canvas.height - 40;

        // Background
        ctx.fillStyle = 'rgba(0, 0, 0, 0.5)';
        ctx.fillRect(x - 5, y - 5, barWidth + 10, barHeight + 10);

        // Progress bar background
        ctx.fillStyle = '#e2e8f0';
        ctx.fillRect(x, y, barWidth, barHeight);

        // Progress bar fill
        ctx.fillStyle = '#2563eb';
        ctx.fillRect(x, y, barWidth * progress, barHeight);
    }

    /**
     * Stop detection and camera
     */
    stop() {
        this.isDetecting = false;

        if (this.stream) {
            this.stream.getTracks().forEach(track => track.stop());
            this.stream = null;
        }

        if (this.video) {
            this.video.srcObject = null;
        }

        if (this.canvas) {
            const ctx = this.canvas.getContext('2d');
            ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);
        }

        this.setStatus('stopped', 'Deteksi dihentikan');
    }

    /**
     * Activate cooldown period
     */
    activateCooldown() {
        this.cooldownUntil = new Date();
        this.cooldownUntil.setMinutes(
            this.cooldownUntil.getMinutes() + this.options.cooldownMinutes
        );
    }

    /**
     * Set status callback
     */
    setStatus(code, message) {
        if (this.onStatusChange) {
            this.onStatusChange({ code, message });
        }
    }

    /**
     * Handle error
     */
    handleError(message) {
        if (this.onError) {
            this.onError(message);
        }
    }

    /**
     * Capture face for enrollment (admin side)
     */
    async captureForEnrollment() {
        return new Promise((resolve, reject) => {
            const descriptors = [];
            let captureCount = 0;
            const targetCount = 5;

            const capture = async () => {
                if (captureCount >= targetCount) {
                    // Calculate average descriptor
                    const avgDescriptor = this.calculateAverageDescriptor(descriptors);
                    resolve({
                        descriptor: avgDescriptor,
                        confidence: descriptors.reduce((sum, d) => sum + d.confidence, 0) / descriptors.length
                    });
                    return;
                }

                try {
                    const detection = await faceapi
                        .detectSingleFace(this.video, new faceapi.SsdMobilenetv1Options({
                            minConfidence: 0.90
                        }))
                        .withFaceLandmarks()
                        .withFaceDescriptor();

                    if (detection && detection.detection.score >= 0.90) {
                        descriptors.push({
                            descriptor: Array.from(detection.descriptor),
                            confidence: detection.detection.score
                        });
                        captureCount++;
                        this.setStatus('capturing', `Mengambil foto ${captureCount}/${targetCount}`);

                        // Capture frame as image
                        if (captureCount === targetCount) {
                            // Return the last frame as the reference photo
                            const canvas = document.createElement('canvas');
                            canvas.width = this.video.videoWidth;
                            canvas.height = this.video.videoHeight;
                            const ctx = canvas.getContext('2d');
                            ctx.drawImage(this.video, 0, 0);
                            const photoData = canvas.toDataURL('image/jpeg', 0.8);
                            
                            resolve({
                                descriptor: this.calculateAverageDescriptor(descriptors),
                                confidence: descriptors.reduce((sum, d) => sum + d.confidence, 0) / descriptors.length,
                                photo: photoData
                            });
                            return;
                        }
                    }

                    setTimeout(capture, 500);
                } catch (error) {
                    reject(error);
                }
            };

            capture();
        });
    }

    /**
     * Calculate average descriptor from multiple captures
     */
    calculateAverageDescriptor(descriptors) {
        const length = descriptors[0].descriptor.length;
        const avg = new Array(length).fill(0);

        descriptors.forEach(d => {
            d.descriptor.forEach((val, i) => {
                avg[i] += val;
            });
        });

        return avg.map(val => val / descriptors.length);
    }

    /**
     * Check if device has camera
     */
    static async hasCamera() {
        try {
            const devices = await navigator.mediaDevices.enumerateDevices();
            return devices.some(device => device.kind === 'videoinput');
        } catch {
            return false;
        }
    }

    /**
     * Check if browser supports required APIs
     */
    static checkSupport() {
        const support = {
            mediaDevices: !!navigator.mediaDevices,
            getUserMedia: !!navigator.mediaDevices?.getUserMedia,
            canvas: !!document.createElement('canvas').getContext,
            webGL: (() => {
                try {
                    const canvas = document.createElement('canvas');
                    return !!(canvas.getContext('webgl') || canvas.getContext('experimental-webgl'));
                } catch {
                    return false;
                }
            })()
        };

        support.all = support.mediaDevices && support.getUserMedia && support.canvas;

        return support;
    }
}

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = FaceDetector;
}

// Make globally available
window.FaceDetector = FaceDetector;
