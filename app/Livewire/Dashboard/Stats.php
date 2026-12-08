<?php

namespace App\Livewire\Dashboard;

use App\Models\Attendance;
use App\Models\PermissionRequest;
use App\Models\SchoolSetting;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\TeacherAttendance;
use App\Models\TeacherPermissionRequest;
use Livewire\Component;

class Stats extends Component
{
    public array $stats = [];

    public array $weeklyTrend = [];

    public array $attendanceByClass = [];

    public array $studentAttendanceThisMonth = [];

    public array $teacherAttendanceThisMonth = [];

    public array $recentStudentAttendances = [];

    public array $recentTeacherAttendances = [];

    public string $tanggal = '';

    public bool $attendanceEnabled = false;

    public int $geofenceRadius = 0;

    public function mount(): void
    {
        $this->tanggal = now()->locale('id')->isoFormat('dddd, D MMMM Y');
        $this->loadData();
    }

    public function loadData(): void
    {
        $settings = SchoolSetting::getSettings();
        $totalStudents = Student::active()->count();
        $studentsWithFace = Student::active()->whereNotNull('face_descriptor')->count();
        $studentsPresentToday = Attendance::today()->whereIn('status', ['hadir', 'terlambat'])->count();
        $studentsLateToday = Attendance::today()->where('status', 'terlambat')->count();
        $studentsPermissionToday = Attendance::today()->whereIn('status', ['izin', 'sakit'])->count();
        $studentsAbsentToday = max($totalStudents - $studentsPresentToday - $studentsPermissionToday, 0);
        $totalTeachers = Teacher::active()->count();
        $teachersWithFace = Teacher::active()->whereNotNull('face_descriptor')->count();
        $teachersPresentToday = TeacherAttendance::today()->whereIn('status', ['hadir', 'terlambat'])->count();
        $teachersLateToday = TeacherAttendance::today()->where('status', 'terlambat')->count();
        $pendingStudentPermissions = PermissionRequest::pending()->count();
        $pendingTeacherPermissions = TeacherPermissionRequest::pending()->count();

        $this->attendanceEnabled = (bool) $settings->attendance_enabled;
        $this->geofenceRadius = (int) $settings->geofence_radius;
        $this->stats = [
            'totalStudents' => $totalStudents,
            'studentsWithFace' => $studentsWithFace,
            'studentsPresentToday' => $studentsPresentToday,
            'studentsLateToday' => $studentsLateToday,
            'studentsAbsentToday' => $studentsAbsentToday,
            'totalTeachers' => $totalTeachers,
            'teachersWithFace' => $teachersWithFace,
            'teachersPresentToday' => $teachersPresentToday,
            'teachersLateToday' => $teachersLateToday,
            'totalPresentToday' => $studentsPresentToday + $teachersPresentToday,
            'totalLateToday' => $studentsLateToday + $teachersLateToday,
            'pendingStudentPermissions' => $pendingStudentPermissions,
            'pendingTeacherPermissions' => $pendingTeacherPermissions,
            'totalPendingPermissions' => $pendingStudentPermissions + $pendingTeacherPermissions,
        ];

        $this->studentAttendanceThisMonth = Attendance::thisMonth()
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $this->teacherAttendanceThisMonth = TeacherAttendance::thisMonth()
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $this->recentStudentAttendances = Attendance::with('student.class')
            ->today()
            ->latest()
            ->take(5)
            ->get()
            ->map(fn ($attendance) => [
                'id' => $attendance->id,
                'name' => $attendance->student?->name ?? '-',
                'identifier' => $attendance->student?->nisn ?? '-',
                'class' => $attendance->student?->class?->name ?? '-',
                'check_in' => $attendance->formatted_check_in,
                'check_out' => $attendance->formatted_check_out,
                'late_minutes' => (int) $attendance->late_minutes,
                'status' => $attendance->status,
                'status_label' => $attendance->status_label,
                'method' => $attendance->method ?? 'Face',
            ])
            ->toArray();

        $this->recentTeacherAttendances = TeacherAttendance::with('teacher')
            ->today()
            ->latest()
            ->take(5)
            ->get()
            ->map(fn ($attendance) => [
                'id' => $attendance->id,
                'name' => $attendance->teacher?->name ?? '-',
                'identifier' => $attendance->teacher?->nip ?? 'Honorer',
                'subject' => $attendance->teacher?->subject ?? '-',
                'check_in' => $attendance->formatted_check_in,
                'check_out' => $attendance->formatted_check_out,
                'late_minutes' => (int) $attendance->late_minutes,
                'status' => $attendance->status,
                'status_label' => $attendance->status_label,
                'method' => $attendance->method ?? 'Face',
            ])
            ->toArray();

        $this->attendanceByClass = Student::active()
            ->with('class')
            ->withCount(['attendances as present_today' => function ($query) {
                $query->where('date', today())->whereIn('status', ['hadir', 'terlambat']);
            }])
            ->get()
            ->groupBy(fn ($student) => $student->class?->name ?? 'Tanpa Kelas')
            ->map(fn ($students) => [
                'total' => $students->count(),
                'present' => $students->sum('present_today'),
            ])
            ->toArray();

        $this->weeklyTrend = collect(range(6, 0))
            ->map(function ($daysAgo) {
                $date = now()->subDays($daysAgo)->format('Y-m-d');

                return [
                    'date' => now()->subDays($daysAgo)->locale('id')->isoFormat('ddd'),
                    'students' => Attendance::where('date', $date)->whereIn('status', ['hadir', 'terlambat'])->count(),
                    'teachers' => TeacherAttendance::where('date', $date)->whereIn('status', ['hadir', 'terlambat'])->count(),
                ];
            })
            ->toArray();
    }

    public function render()
    {
        return view('livewire.dashboard.stats');
    }
}
