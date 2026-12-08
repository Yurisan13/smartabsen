@extends('layouts.app')

@section('title', 'Edit Guru')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.teachers.index') }}" class="p-2 hover:bg-slate-100 rounded-lg transition">
            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Edit Guru</h1>
            <p class="text-slate-500 mt-1">Perbarui data {{ $teacher->name }}</p>
        </div>
    </div>

    <!-- Form -->
    <form method="POST" action="{{ route('admin.teachers.update', $teacher->id) }}" class="bg-white rounded-xl shadow-sm p-6 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- NIP -->
            <div>
                <label for="nip" class="block text-sm font-medium text-slate-700 mb-2">NIP</label>
                <input type="text" id="nip" name="nip" value="{{ old('nip', $teacher->nip) }}"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-secondary focus:border-secondary font-mono"
                    placeholder="NIP (kosongkan untuk honorer)">
                <p class="text-xs text-slate-400 mt-1">Kosongkan jika guru honorer</p>
                @error('nip')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $teacher->name) }}"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-secondary focus:border-secondary"
                    placeholder="Nama lengkap guru" required>
                @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $teacher->email) }}"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-secondary focus:border-secondary"
                    placeholder="email@domain.com">
                @error('email')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Phone -->
            <div>
                <label for="phone" class="block text-sm font-medium text-slate-700 mb-2">No. HP</label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone', $teacher->phone) }}"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-secondary focus:border-secondary"
                    placeholder="08xxxxxxxxxx">
                @error('phone')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Subject -->
            <div>
                <label for="subject" class="block text-sm font-medium text-slate-700 mb-2">Mata Pelajaran <span class="text-red-500">*</span></label>
                <input type="text" id="subject" name="subject" value="{{ old('subject', $teacher->subject) }}"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-secondary focus:border-secondary"
                    placeholder="Mata pelajaran" required>
                @error('subject')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Position -->
            <div>
                <label for="position" class="block text-sm font-medium text-slate-700 mb-2">Jabatan</label>
                <input type="text" id="position" name="position" value="{{ old('position', $teacher->position) }}"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-secondary focus:border-secondary"
                    placeholder="Guru, Kepala Sekolah, dll">
                @error('position')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Employee Type -->
            <div>
                <label for="employee_type" class="block text-sm font-medium text-slate-700 mb-2">Tipe Pegawai <span class="text-red-500">*</span></label>
                <select id="employee_type" name="employee_type" class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-secondary focus:border-secondary" required>
                    <option value="">Pilih Tipe</option>
                    <option value="pns" {{ old('employee_type', $teacher->employee_type) === 'pns' ? 'selected' : '' }}>PNS</option>
                    <option value="honorer" {{ old('employee_type', $teacher->employee_type) === 'honorer' ? 'selected' : '' }}>Honorer</option>
                    <option value="kontrak" {{ old('employee_type', $teacher->employee_type) === 'kontrak' ? 'selected' : '' }}>Kontrak</option>
                </select>
                @error('employee_type')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Gender -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Jenis Kelamin <span class="text-red-500">*</span></label>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="gender" value="L" {{ old('gender', $teacher->gender) === 'L' ? 'checked' : '' }} class="w-5 h-5 text-secondary border-slate-300 focus:ring-secondary">
                        <span>Laki-laki</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="gender" value="P" {{ old('gender', $teacher->gender) === 'P' ? 'checked' : '' }} class="w-5 h-5 text-secondary border-slate-300 focus:ring-secondary">
                        <span>Perempuan</span>
                    </label>
                </div>
                @error('gender')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Birth Date -->
            <div>
                <label for="birth_date" class="block text-sm font-medium text-slate-700 mb-2">Tanggal Lahir <span class="text-red-500">*</span></label>
                <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date', $teacher->birth_date) }}"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-secondary focus:border-secondary" required>
                @error('birth_date')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Join Date -->
            <div>
                <label for="join_date" class="block text-sm font-medium text-slate-700 mb-2">Tanggal Bergabung <span class="text-red-500">*</span></label>
                <input type="date" id="join_date" name="join_date" value="{{ old('join_date', $teacher->join_date) }}"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-secondary focus:border-secondary" required>
                @error('join_date')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-medium text-slate-700 mb-2">Status <span class="text-red-500">*</span></label>
                <select id="status" name="status" class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-secondary focus:border-secondary" required>
                    <option value="active" {{ old('status', $teacher->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ old('status', $teacher->status) === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
                @error('status')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Address -->
        <div>
            <label for="address" class="block text-sm font-medium text-slate-700 mb-2">Alamat</label>
            <textarea id="address" name="address" rows="3"
                class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-secondary focus:border-secondary"
                placeholder="Alamat lengkap">{{ old('address', $teacher->address) }}</textarea>
            @error('address')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit -->
        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.teachers.index') }}" class="px-6 py-3 text-slate-600 font-medium hover:bg-slate-100 rounded-xl transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-3 bg-secondary text-white font-semibold rounded-xl hover:bg-cyan-600 transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
