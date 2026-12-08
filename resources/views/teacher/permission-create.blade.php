<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ajukan Izin - {{ $settings->school_name }}</title>
    @vite(['resources/css/app.css'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'DM Sans', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-slate-100">
    <div class="max-w-2xl mx-auto px-4 py-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Ajukan Izin/Sakit</h1>
                <p class="text-slate-500">{{ $settings->school_name }}</p>
            </div>
            <a href="{{ route('teacher.dashboard', ['id' => $teacher->id]) }}" class="text-sm text-slate-500 hover:text-slate-700">
                ← Kembali
            </a>
        </div>

        <!-- Teacher Info -->
        <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
            <div class="flex items-center gap-3">
                @if($teacher->face_photo && \Illuminate\Support\Facades\Storage::exists($teacher->face_photo))
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($teacher->face_photo) }}" alt="{{ $teacher->name }}" class="w-12 h-12 rounded-full object-cover">
                @else
                    <div class="w-12 h-12 rounded-full bg-secondary/10 flex items-center justify-center">
                        <span class="text-lg font-bold text-secondary">{{ strtoupper(substr($teacher->name, 0, 1)) }}</span>
                    </div>
                @endif
                <div>
                    <h2 class="text-lg font-semibold text-slate-800">{{ $teacher->name }}</h2>
                    <p class="text-sm text-slate-500">{{ $teacher->nip ?? 'Honorer' }} - {{ $teacher->subject }}</p>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-50 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-4 bg-red-50 text-red-700 rounded-lg">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('teacher.permission.store', ['id' => $teacher->id]) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Type -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Jenis Permohonan</label>
                    <div class="flex gap-4">
                        <label class="flex items-center">
                            <input type="radio" name="type" value="izin" class="w-4 h-4 text-secondary border-slate-300 focus:ring-secondary" required>
                            <span class="ml-2 text-slate-700">Izin</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="type" value="sakit" class="w-4 h-4 text-secondary border-slate-300 focus:ring-secondary">
                            <span class="ml-2 text-slate-700">Sakit</span>
                        </label>
                    </div>
                </div>

                <!-- Date Range -->
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-slate-700 mb-2">Tanggal Mulai</label>
                        <input type="date" id="start_date" name="start_date" 
                               min="{{ now()->format('Y-m-d') }}"
                               class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-secondary focus:border-secondary" required>
                    </div>
                    <div>
                        <label for="end_date" class="block text-sm font-medium text-slate-700 mb-2">Tanggal Selesai</label>
                        <input type="date" id="end_date" name="end_date" 
                               min="{{ now()->format('Y-m-d') }}"
                               class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-secondary focus:border-secondary" required>
                    </div>
                </div>

                <!-- Reason -->
                <div class="mb-4">
                    <label for="reason" class="block text-sm font-medium text-slate-700 mb-2">Alasan</label>
                    <textarea id="reason" name="reason" rows="3" 
                              class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-secondary focus:border-secondary" 
                              placeholder="Jelaskan alasan permohonan izin/sakit..." required></textarea>
                </div>

                <!-- Attachment -->
                <div class="mb-6">
                    <label for="attachment" class="block text-sm font-medium text-slate-700 mb-2">
                        Lampiran (Opsional)
                        <span class="text-xs text-slate-400">- Surat keterangan, resep dokter, dll.</span>
                    </label>
                    <input type="file" id="attachment" name="attachment" 
                           accept=".jpg,.jpeg,.png,.pdf"
                           class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-secondary focus:border-secondary file:mr-4 file:py-1 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-secondary/10 file:text-secondary hover:file:bg-secondary/20">
                    <p class="text-xs text-slate-400 mt-1">Format: JPG, PNG, PDF. Maks 2MB.</p>
                </div>

                <!-- Submit -->
                <div class="flex gap-3">
                    <a href="{{ route('teacher.dashboard', ['id' => $teacher->id]) }}" 
                       class="flex-1 py-3 px-4 border border-slate-300 text-slate-700 font-medium rounded-lg hover:bg-slate-50 transition text-center">
                        Batal
                    </a>
                    <button type="submit" 
                            class="flex-1 py-3 px-4 bg-secondary text-white font-medium rounded-lg hover:bg-cyan-600 transition">
                        Ajukan Permohonan
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
