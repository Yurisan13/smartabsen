@extends('layouts.app')

@section('title', 'Edit Siswa')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.students.index') }}" class="p-2 hover:bg-slate-100 rounded-lg transition">
            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Edit Siswa</h1>
            <p class="text-slate-500 mt-1">Perbarui data {{ $student->name }}</p>
        </div>
    </div>

    <!-- Form -->
    <form method="POST" action="{{ route('admin.students.update', $student->nisn) }}" class="bg-white rounded-xl shadow-sm p-6 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- NISN -->
            <div>
                <label for="nisn" class="block text-sm font-medium text-slate-700 mb-2">NISN <span class="text-red-500">*</span></label>
                <input type="text" id="nisn" name="nisn" value="{{ old('nisn', $student->nisn) }}" maxlength="10"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary font-mono"
                    placeholder="10 digit NISN" required>
                @error('nisn')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $student->name) }}"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary"
                    placeholder="Nama lengkap siswa" required>
                @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Class -->
            <div>
                <label for="class_id" class="block text-sm font-medium text-slate-700 mb-2">Kelas <span class="text-red-500">*</span></label>
                <select id="class_id" name="class_id" class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary" required>
                    <option value="">Pilih Kelas</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ old('class_id', $student->class_id) == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                    @endforeach
                </select>
                @error('class_id')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Gender -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Jenis Kelamin <span class="text-red-500">*</span></label>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="gender" value="L" {{ old('gender', $student->gender) === 'L' ? 'checked' : '' }} class="w-5 h-5 text-primary border-slate-300 focus:ring-primary">
                        <span>Laki-laki</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="gender" value="P" {{ old('gender', $student->gender) === 'P' ? 'checked' : '' }} class="w-5 h-5 text-primary border-slate-300 focus:ring-primary">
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
                <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date', $student->birth_date) }}"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary" required>
                @error('birth_date')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-medium text-slate-700 mb-2">Status <span class="text-red-500">*</span></label>
                <select id="status" name="status" class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary" required>
                    <option value="active" {{ old('status', $student->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ old('status', $student->status) === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
                @error('status')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Parent Phone -->
            <div>
                <label for="parent_phone" class="block text-sm font-medium text-slate-700 mb-2">No. HP Orang Tua</label>
                <input type="tel" id="parent_phone" name="parent_phone" value="{{ old('parent_phone', $student->parent_phone) }}"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary"
                    placeholder="08xxxxxxxxxx">
                @error('parent_phone')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Student Phone -->
            <div>
                <label for="student_phone" class="block text-sm font-medium text-slate-700 mb-2">No. HP Siswa</label>
                <input type="tel" id="student_phone" name="student_phone" value="{{ old('student_phone', $student->student_phone) }}"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary"
                    placeholder="08xxxxxxxxxx (opsional)">
                @error('student_phone')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Address -->
        <div>
            <label for="address" class="block text-sm font-medium text-slate-700 mb-2">Alamat</label>
            <textarea id="address" name="address" rows="3"
                class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary"
                placeholder="Alamat lengkap siswa">{{ old('address', $student->address) }}</textarea>
            @error('address')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit -->
        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.students.index') }}" class="px-6 py-3 text-slate-600 font-medium hover:bg-slate-100 rounded-xl transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-3 bg-primary text-white font-semibold rounded-xl hover:bg-blue-700 transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
