<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Attendance;
use App\Models\TeacherAttendance;
use App\Models\PermissionRequest;
use App\Models\TeacherPermissionRequest;
use App\Models\SchoolSetting;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $settings = SchoolSetting::getSettings();
        
        // Student Statistics
        $totalStudents = Student::active()->count();
        $studentsWithFace = Student::active()->whereNotNull('face_descriptor')->count();
        $studentsPresentToday = Attendance::today()->whereIn('status', ['hadir', 'terlambat'])->count();
        $studentsLateToday = Attendance::today()->where('status', 'terlambat')->count();
        $studentsAbsentToday = $totalStudents - $studentsPresentToday - Attendance::today()->whereIn('status', ['izin', 'sakit'])->count();
        
        // Teacher Statistics
        $totalTeachers = Teacher::active()->count();
        $teachersWithFace = Teacher::active()->whereNotNull('face_descriptor')->count();
        $teachersPresentToday = TeacherAttendance::today()->whereIn('status', ['hadir', 'terlambat'])->count();
        $teachersLateToday = TeacherAttendance::today()->where('status', 'terlambat')->count();
        
        // Permission Requests
        $pendingStudentPermissions = PermissionRequest::pending()->count();
        $pendingTeacherPermissions = TeacherPermissionRequest::pending()->count();
        
        // This Month Statistics
        $studentAttendanceThisMonth = Attendance::thisMonth()
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');
        
        $teacherAttendanceThisMonth = TeacherAttendance::thisMonth()
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');
        
        // Recent Attendances
        $recentStudentAttendances = Attendance::with('student.class')
            ->today()
            ->latest()
            ->take(10)
            ->get();
        
        $recentTeacherAttendances = TeacherAttendance::with('teacher')
            ->today()
            ->latest()
            ->take(10)
            ->get();
        
        // Attendance by class for today
        $attendanceByClass = Student::active()
            ->with('class')
            ->withCount(['attendances as present_today' => function ($q) {
                $q->where('date', today())->whereIn('status', ['hadir', 'terlambat']);
            }])
            ->get()
            ->groupBy('class.name')
            ->map(function ($students) {
                return [
                    'total' => $students->count(),
                    'present' => $students->sum('present_today'),
                ];
            });
        
        // Weekly attendance trend (last 7 days)
        $weeklyTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $weeklyTrend[] = [
                'date' => now()->subDays($i)->locale('id')->isoFormat('ddd'),
                'students' => Attendance::where('date', $date)->whereIn('status', ['hadir', 'terlambat'])->count(),
                'teachers' => TeacherAttendance::where('date', $date)->whereIn('status', ['hadir', 'terlambat'])->count(),
            ];
        }
        
        return view('admin.dashboard', compact(
            'settings',
            'totalStudents',
            'studentsWithFace',
            'studentsPresentToday',
            'studentsLateToday',
            'studentsAbsentToday',
            'totalTeachers',
            'teachersWithFace',
            'teachersPresentToday',
            'teachersLateToday',
            'pendingStudentPermissions',
            'pendingTeacherPermissions',
            'studentAttendanceThisMonth',
            'teacherAttendanceThisMonth',
            'recentStudentAttendances',
            'recentTeacherAttendances',
            'attendanceByClass',
            'weeklyTrend'
        ));
    }
}
