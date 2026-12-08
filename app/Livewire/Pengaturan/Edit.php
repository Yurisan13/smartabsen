<?php

namespace App\Livewire\Pengaturan;

use App\Models\SchoolSetting;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    public string $schoolName = '';

    public $logo;

    public bool $removeLogo = false;

    public string $logoUrl = '';

    public bool $attendanceEnabled = true;

    public string $latitude = '';

    public string $longitude = '';

    public string $geofenceRadius = '100';

    public int $studentToleranceMinutes = 15;

    public int $teacherToleranceMinutes = 15;

    public array $studentCheckInTimes = [];

    public array $studentCheckOutTimes = [];

    public array $teacherCheckInTimes = [];

    public array $teacherCheckOutTimes = [];

    protected array $messages = [
        'schoolName.required' => 'Nama sekolah wajib diisi.',
        'schoolName.max' => 'Nama sekolah maksimal 255 karakter.',
        'latitude.required' => 'Latitude wajib diisi.',
        'latitude.numeric' => 'Latitude harus berupa angka.',
        'longitude.required' => 'Longitude wajib diisi.',
        'longitude.numeric' => 'Longitude harus berupa angka.',
        'geofenceRadius.required' => 'Radius geofence wajib diisi.',
        'geofenceRadius.integer' => 'Radius harus berupa angka bulat.',
        'studentToleranceMinutes.required' => 'Toleransi siswa wajib diisi.',
        'teacherToleranceMinutes.required' => 'Toleransi guru wajib diisi.',
        'logo.image' => 'File harus berupa gambar.',
        'logo.max' => 'Ukuran logo maksimal 1MB.',
    ];

    public function mount(): void
    {
        $settings = SchoolSetting::getSettings();

        $this->schoolName = $settings->school_name ?? '';
        $this->logoUrl = $settings->logo_url ?? '';
        $this->attendanceEnabled = (bool) ($settings->attendance_enabled ?? true);
        $this->latitude = (string) ($settings->latitude ?? '-6.175392');
        $this->longitude = (string) ($settings->longitude ?? '106.827153');
        $this->geofenceRadius = (string) ($settings->geofence_radius ?? 100);
        $this->studentToleranceMinutes = (int) ($settings->student_tolerance_minutes ?? 15);
        $this->teacherToleranceMinutes = (int) ($settings->teacher_tolerance_minutes ?? 15);

        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        $defaultIn = SchoolSetting::DEFAULT_TIMES;
        $defaultOut = SchoolSetting::DEFAULT_CHECK_OUT_TIMES;

        foreach ($days as $day) {
            $this->studentCheckInTimes[$day] = $settings->student_check_in_times[$day] ?? $defaultIn[$day] ?? '';
            $this->studentCheckOutTimes[$day] = $settings->student_check_out_times[$day] ?? $defaultOut[$day] ?? '';
            $this->teacherCheckInTimes[$day] = $settings->teacher_check_in_times[$day] ?? $defaultIn[$day] ?? '';
            $this->teacherCheckOutTimes[$day] = $settings->teacher_check_out_times[$day] ?? $defaultOut[$day] ?? '';
        }
    }

    public function updatedLogo(): void
    {
        $this->validate([
            'logo' => 'image|mimes:png,jpg,jpeg,webp|max:1024',
        ]);
    }

    public function simpan(): void
    {
        $validated = $this->validate([
            'schoolName' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'geofenceRadius' => 'required|integer|min:10|max:5000',
            'studentToleranceMinutes' => 'required|integer|min:0|max:60',
            'teacherToleranceMinutes' => 'required|integer|min:0|max:60',
            'attendanceEnabled' => 'boolean',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:1024',
        ]);

        // Propagate Monday value to Tuesday-Friday (form label "Senin-Jumat" applies to all weekdays)
        $weekdays = ['tuesday', 'wednesday', 'thursday', 'friday'];
        foreach ($weekdays as $day) {
            $this->studentCheckInTimes[$day]  = $this->studentCheckInTimes['monday'] ?? '';
            $this->studentCheckOutTimes[$day] = $this->studentCheckOutTimes['monday'] ?? '';
            $this->teacherCheckInTimes[$day]  = $this->teacherCheckInTimes['monday'] ?? '';
            $this->teacherCheckOutTimes[$day] = $this->teacherCheckOutTimes['monday'] ?? '';
        }

        $settings = SchoolSetting::getSettings();

        $data = [
            'school_name' => $validated['schoolName'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'geofence_radius' => $validated['geofenceRadius'],
            'student_tolerance_minutes' => $validated['studentToleranceMinutes'],
            'teacher_tolerance_minutes' => $validated['teacherToleranceMinutes'],
            'attendance_enabled' => $validated['attendanceEnabled'],
            'student_check_in_times' => $this->studentCheckInTimes,
            'student_check_out_times' => $this->studentCheckOutTimes,
            'teacher_check_in_times' => $this->teacherCheckInTimes,
            'teacher_check_out_times' => $this->teacherCheckOutTimes,
        ];

        if ($this->removeLogo && $settings->logo_path) {
            Storage::disk('public')->delete($settings->logo_path);
            $data['logo_path'] = null;
            $this->logoUrl = '';
            $this->removeLogo = false;
        }

        if ($this->logo) {
            if ($settings->logo_path) {
                Storage::disk('public')->delete($settings->logo_path);
            }
            $path = $this->logo->store('logos', 'public');
            $data['logo_path'] = $path;
            $this->logoUrl = Storage::disk('public')->url($path);
            $this->logo = null;
        }

        $settings->update($data);

        $this->dispatch('notify', type: 'success', message: 'Pengaturan berhasil disimpan.');
    }

    public function render()
    {
        return view('livewire.pengaturan.edit');
    }
}
