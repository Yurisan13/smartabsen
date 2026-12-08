<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\PermissionRequest;
use App\Models\SchoolSetting;
use Carbon\Carbon;

class StudentDashboardController extends Controller
{
    /**
     * Show student dashboard login (input NISN).
     */
    public function login()
    {
        $settings = SchoolSetting::getSettings();
        
        return view('student.login', compact('settings'));
    }

    /**
     * Verify NISN and redirect to dashboard.
     */
    public function verify(Request $request)
    {
        $request->validate([
            'nisn' => 'required|string|size:10',
        ]);

        $student = Student::where('nisn', $request->nisn)
            ->where('status', 'active')
            ->with('class')
            ->first();

        if (!$student) {
            return back()
                ->withInput()
                ->withErrors(['nisn' => 'NISN tidak ditemukan atau siswa tidak aktif']);
        }

        return redirect()->route('student.dashboard', ['nisn' => $student->nisn]);
    }

    /**
     * Show student dashboard.
     */
    public function dashboard(Request $request, $nisn)
    {
        $student = Student::where('nisn', $nisn)
            ->where('status', 'active')
            ->with('class')
            ->firstOrFail();

        $settings = SchoolSetting::getSettings();

        // Today's attendance
        $todayAttendance = Attendance::where('nisn', $student->nisn)
            ->where('date', today())
            ->first();

        // Recent attendances (last 30 days)
        $recentAttendances = Attendance::where('nisn', $student->nisn)
            ->where('date', '>=', now()->subDays(30))
            ->orderBy('date', 'desc')
            ->get();

        // Attendance statistics this month
        $statsThisMonth = [
            'hadir' => Attendance::where('nisn', $student->nisn)
                ->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->where('status', 'hadir')
                ->count(),
            'terlambat' => Attendance::where('nisn', $student->nisn)
                ->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->where('status', 'terlambat')
                ->count(),
            'izin' => Attendance::where('nisn', $student->nisn)
                ->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->where('status', 'izin')
                ->count(),
            'sakit' => Attendance::where('nisn', $student->nisn)
                ->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->where('status', 'sakit')
                ->count(),
            'alpha' => Attendance::where('nisn', $student->nisn)
                ->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->where('status', 'alpha')
                ->count(),
        ];

        // Also count approved permission requests for this month that may not have attendance records yet
        $approvedPermissions = PermissionRequest::where('nisn', $student->nisn)
            ->where('status', 'approved')
            ->where(function ($q) {
                $q->whereMonth('start_date', now()->month)
                  ->whereYear('start_date', now()->year)
                  ->orWhere(function ($q2) {
                      $q2->whereMonth('end_date', now()->month)
                         ->whereYear('end_date', now()->year);
                  });
            })
            ->get();

        foreach ($approvedPermissions as $perm) {
            $start = Carbon::parse($perm->start_date);
            $end = Carbon::parse($perm->end_date);
            for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
                if ($d->month === now()->month && $d->year === now()->year) {
                    $exists = Attendance::where('nisn', $student->nisn)
                        ->where('date', $d->format('Y-m-d'))
                        ->whereIn('status', ['izin', 'sakit'])
                        ->exists();
                    if (!$exists) {
                        $statsThisMonth[$perm->type]++;
                    }
                }
            }
        }

        // Total school days this month (excluding weekends)
        $schoolDaysThisMonth = $this->getSchoolDaysInMonth(now()->month, now()->year);
        $attendanceRate = $schoolDaysThisMonth > 0 
            ? round((($statsThisMonth['hadir'] + $statsThisMonth['terlambat']) / $schoolDaysThisMonth) * 100, 1)
            : 0;

        // Grade / Reward calculation for this month
        $gradeThisMonth = $student->getAttendanceGrade(now()->month, now()->year);

        // Yearly grades for all months so far
        $yearlyGrades = $student->getYearlyGrades(now()->year);

        // Pending permission requests
        $pendingRequests = PermissionRequest::where('nisn', $student->nisn)
            ->where('status', 'pending')
            ->latest()
            ->get();

        // Recent permission requests
        $recentRequests = PermissionRequest::where('nisn', $student->nisn)
            ->latest()
            ->take(5)
            ->get();

        return view('student.dashboard', compact(
            'student',
            'settings',
            'todayAttendance',
            'recentAttendances',
            'statsThisMonth',
            'attendanceRate',
            'gradeThisMonth',
            'yearlyGrades',
            'pendingRequests',
            'recentRequests'
        ));
    }

    /**
     * Show form to create permission request.
     */
    public function createPermission($nisn)
    {
        $student = Student::where('nisn', $nisn)
            ->where('status', 'active')
            ->with('class')
            ->firstOrFail();

        $settings = SchoolSetting::getSettings();

        return view('student.permission-create', compact('student', 'settings'));
    }

    /**
     * Store permission request.
     */
    public function storePermission(Request $request, $nisn)
    {
        $student = Student::where('nisn', $nisn)
            ->where('status', 'active')
            ->firstOrFail();

        $validated = $request->validate([
            'type' => 'required|in:izin,sakit',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:500',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // Handle attachment upload
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('permissions', 'public');
        }

        // Create permission request
        PermissionRequest::create([
            'nisn' => $student->nisn,
            'type' => $validated['type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'reason' => $validated['reason'],
            'attachment' => $attachmentPath,
            'status' => 'pending',
        ]);

        return redirect()->route('student.dashboard', ['nisn' => $student->nisn])
            ->with('success', 'Permohonan izin berhasil diajukan. Silakan tunggu persetujuan dari admin.');
    }

    /**
     * Get school days in a month (excluding weekends).
     */
    private function getSchoolDaysInMonth($month, $year)
    {
        $date = Carbon::create($year, $month, 1);
        $daysInMonth = $date->daysInMonth;
        $schoolDays = 0;

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $currentDate = Carbon::create($year, $month, $day);
            if (!$currentDate->isWeekend()) {
                $schoolDays++;
            }
        }

        return $schoolDays;
    }
}
