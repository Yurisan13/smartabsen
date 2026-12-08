<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#2563eb">
    <title>{{ isset($title) ? $title . ' — SmartAbsen' : 'SmartAbsen — Absensi Sekolah' }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- face-api.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
    
    <!-- Face Detector Module -->
    @vite(['resources/js/face-detector.js'])
    
    <!-- Livewire Styles -->
    @livewireStyles
    
    @stack('head')
    
    <style>
        /* Prevent zoom on input focus (iOS) */
        input, select, textarea {
            font-size: 16px !important;
        }
        
        /* Camera container */
        .camera-container {
            position: relative;
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
        }
        
        .camera-container video,
        .camera-container canvas {
            width: 100%;
            border-radius: 1rem;
        }
        
        /* Face guide overlay */
        .face-guide {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 200px;
            height: 260px;
            border: 3px solid rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            pointer-events: none;
        }
        
        .face-guide.detecting {
            border-color: #3b82f6;
            animation: pulse 1.5s infinite;
        }
        
        .face-guide.detected {
            border-color: #10b981;
        }
        
        .face-guide.matched {
            border-color: #10b981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.3);
        }
        
        .face-guide.failed {
            border-color: #ef4444;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.3);
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        /* Status indicator */
        .status-indicator {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .status-indicator.loading {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .status-indicator.success {
            background: #d1fae5;
            color: #065f46;
        }
        
        .status-indicator.error {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .status-indicator.warning {
            background: #fef3c7;
            color: #92400e;
        }
        
        /* Progress steps */
        .progress-steps {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }
        
        .progress-step {
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 600;
            background: #e2e8f0;
            color: #64748b;
            transition: all 0.3s;
        }
        
        .progress-step.active {
            background: #2563eb;
            color: white;
        }
        
        .progress-step.completed {
            background: #10b981;
            color: white;
        }
        
        .progress-step.error {
            background: #ef4444;
            color: white;
        }
        
        .progress-connector {
            width: 2rem;
            height: 2px;
            background: #e2e8f0;
            align-self: center;
        }
        
        .progress-connector.completed {
            background: #10b981;
        }
    </style>
</head>
<body class="h-full bg-slate-50 font-sans antialiased">
    <div class="min-h-full flex flex-col" x-data="{ 
        toast: { show: false, message: '', type: 'success' },
        init() {
            window.addEventListener('toast', (e) => {
                this.toast = { show: true, ...e.detail };
                setTimeout(() => this.toast.show = false, 3000);
            });
        }
    }">
        <!-- Header -->
        <header class="sticky top-0 z-30 bg-white border-b border-slate-200">
            <div class="flex items-center justify-between h-14 px-4">
                <a href="{{ route('scan.student.index') }}" class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-lg font-bold text-slate-800">SmartAbsen</span>
                </a>
                <span class="text-xs text-slate-500">
                    {{ now()->locale('id')->isoFormat('D MMM Y') }}
                </span>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 p-4 pb-safe">
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-slate-200 px-4 py-3">
            <div class="flex justify-center gap-4 text-xs text-slate-500">
                <a href="{{ route('scan.student.index') }}" 
                   class="flex items-center gap-1 {{ request()->routeIs('scan.student.*') ? 'text-primary-600 font-medium' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>Siswa</span>
                </a>
                <a href="{{ route('scan.teacher.index') }}" 
                   class="flex items-center gap-1 {{ request()->routeIs('scan.teacher.*') ? 'text-secondary-500 font-medium' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Guru</span>
                </a>
            </div>
        </footer>

        <!-- Toast Notification -->
        <div x-show="toast.show" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform translate-y-2"
             x-transition:enter-end="opacity-100 transform translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 transform translate-y-0"
             x-transition:leave-end="opacity-0 transform translate-y-2"
             class="fixed bottom-20 left-4 right-4 z-50">
            <div class="max-w-md mx-auto p-4 rounded-xl shadow-lg"
                 :class="{
                     'bg-emerald-500 text-white': toast.type === 'success',
                     'bg-red-500 text-white': toast.type === 'error',
                     'bg-amber-500 text-white': toast.type === 'warning',
                     'bg-sky-500 text-white': toast.type === 'info'
                 }">
                <div class="flex items-center gap-2">
                    <template x-if="toast.type === 'success'">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </template>
                    <template x-if="toast.type === 'error'">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </template>
                    <template x-if="toast.type === 'warning'">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </template>
                    <span x-text="toast.message"></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Livewire Scripts -->
    @livewireScripts

    @stack('scripts')
</body>
</html>
