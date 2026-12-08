<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\TeacherAttendance;
use App\Models\ClassModel;
use App\Models\SchoolSetting;
use App\Exports\StudentAttendanceExport;
use App\Exports\TeacherAttendanceExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Show student reports page.
     */
    public function studentIndex(Request $request)
    {
        try {
            \Log::info('ReportController::studentIndex started');
            
            $filters = [
            'start_date' => $request->start_date ?? now()->startOfMonth()->format('Y-m-d'),
            'end_date' => $request->end_date ?? now()->endOfMonth()->format('Y-m-d'),
            'class_id' => $request->class_id ?? '',
            'status' => $request->status ?? '',
        ];

        $query = Attendance::with(['student.class'])
            ->where('date', '>=', $filters['start_date'])
            ->where('date', '<=', $filters['end_date']);

        if ($filters['class_id']) {
            $query->whereHas('student', function ($q) use ($filters) {
                $q->where('class_id', $filters['class_id']);
            });
        }

        if ($filters['status']) {
            $query->where('status', $filters['status']);
        }

        $attendances = $query->orderBy('date', 'desc')->paginate(20);

        // Statistics
        $stats = [
            'total' => $query->count(),
            'hadir' => (clone $query)->where('status', 'hadir')->count(),
            'terlambat' => (clone $query)->where('status', 'terlambat')->count(),
            'izin' => (clone $query)->where('status', 'izin')->count(),
            'sakit' => (clone $query)->where('status', 'sakit')->count(),
            'alpha' => (clone $query)->where('status', 'alpha')->count(),
        ];

        $classes = ClassModel::orderBy('name')->get();

            \Log::info('Classes count: ' . $classes->count());
            
            return view('admin.reports.student', compact('attendances', 'filters', 'stats', 'classes'));
        } catch (\Exception $e) {
            \Log::error('ReportController error: ' . $e->getMessage());
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show teacher reports page.
     */
    public function teacherIndex(Request $request)
    {
        $filters = [
            'start_date' => $request->start_date ?? now()->startOfMonth()->format('Y-m-d'),
            'end_date' => $request->end_date ?? now()->endOfMonth()->format('Y-m-d'),
            'status' => $request->status ?? '',
        ];

        $query = TeacherAttendance::with(['teacher'])
            ->where('date', '>=', $filters['start_date'])
            ->where('date', '<=', $filters['end_date']);

        if ($filters['status']) {
            $query->where('status', $filters['status']);
        }

        $attendances = $query->orderBy('date', 'desc')->paginate(20);

        // Statistics
        $stats = [
            'total' => $query->count(),
            'hadir' => (clone $query)->where('status', 'hadir')->count(),
            'terlambat' => (clone $query)->where('status', 'terlambat')->count(),
            'izin' => (clone $query)->where('status', 'izin')->count(),
            'sakit' => (clone $query)->where('status', 'sakit')->count(),
            'alpha' => (clone $query)->where('status', 'alpha')->count(),
        ];

        return view('admin.reports.teacher', compact('attendances', 'filters', 'stats'));
    }

    /**
     * Export student attendance to Excel.
     */
    public function studentExportExcel(Request $request)
    {
        $filters = [
            'start_date' => $request->start_date ?? now()->startOfMonth()->format('Y-m-d'),
            'end_date' => $request->end_date ?? now()->endOfMonth()->format('Y-m-d'),
            'class_id' => $request->class_id ?? '',
            'status' => $request->status ?? '',
        ];

        $filename = 'laporan-absensi-siswa-' . now()->format('Y-m-d-His') . '.xlsx';

        return Excel::download(new StudentAttendanceExport($filters), $filename);
    }

    /**
     * Export student attendance to PDF.
     */
    public function studentExportPdf(Request $request)
    {
        $settings = SchoolSetting::getSettings();

        $filters = [
            'start_date' => $request->start_date ?? now()->startOfMonth()->format('Y-m-d'),
            'end_date' => $request->end_date ?? now()->endOfMonth()->format('Y-m-d'),
            'class_id' => $request->class_id ?? '',
            'status' => $request->status ?? '',
        ];

        $query = Attendance::with(['student.class'])
            ->where('date', '>=', $filters['start_date'])
            ->where('date', '<=', $filters['end_date']);

        if ($filters['class_id']) {
            $query->whereHas('student', function ($q) use ($filters) {
                $q->where('class_id', $filters['class_id']);
            });
        }

        if ($filters['status']) {
            $query->where('status', $filters['status']);
        }

        $attendances = $query->orderBy('date', 'desc')->get();

        // Statistics
        $stats = [
            'total' => $attendances->count(),
            'hadir' => $attendances->where('status', 'hadir')->count(),
            'terlambat' => $attendances->where('status', 'terlambat')->count(),
            'izin' => $attendances->where('status', 'izin')->count(),
            'sakit' => $attendances->where('status', 'sakit')->count(),
            'alpha' => $attendances->where('status', 'alpha')->count(),
        ];

        $className = '';
        if ($filters['class_id']) {
            $class = ClassModel::find($filters['class_id']);
            $className = $class ? $class->name : '';
        }

        $pdf = Pdf::loadView('admin.reports.pdf.student', compact(
            'attendances', 'filters', 'stats', 'settings', 'className'
        ));

        $filename = 'laporan-absensi-siswa-' . now()->format('Y-m-d-His') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Export teacher attendance to Excel.
     */
    public function teacherExportExcel(Request $request)
    {
        $filters = [
            'start_date' => $request->start_date ?? now()->startOfMonth()->format('Y-m-d'),
            'end_date' => $request->end_date ?? now()->endOfMonth()->format('Y-m-d'),
            'status' => $request->status ?? '',
        ];

        $filename = 'laporan-absensi-guru-' . now()->format('Y-m-d-His') . '.xlsx';

        return Excel::download(new TeacherAttendanceExport($filters), $filename);
    }

    /**
     * Export teacher attendance to PDF.
     */
    public function teacherExportPdf(Request $request)
    {
        $settings = SchoolSetting::getSettings();

        $filters = [
            'start_date' => $request->start_date ?? now()->startOfMonth()->format('Y-m-d'),
            'end_date' => $request->end_date ?? now()->endOfMonth()->format('Y-m-d'),
            'status' => $request->status ?? '',
        ];

        $query = TeacherAttendance::with(['teacher'])
            ->where('date', '>=', $filters['start_date'])
            ->where('date', '<=', $filters['end_date']);

        if ($filters['status']) {
            $query->where('status', $filters['status']);
        }

        $attendances = $query->orderBy('date', 'desc')->get();

        // Statistics
        $stats = [
            'total' => $attendances->count(),
            'hadir' => $attendances->where('status', 'hadir')->count(),
            'terlambat' => $attendances->where('status', 'terlambat')->count(),
            'izin' => $attendances->where('status', 'izin')->count(),
            'sakit' => $attendances->where('status', 'sakit')->count(),
            'alpha' => $attendances->where('status', 'alpha')->count(),
        ];

        $pdf = Pdf::loadView('admin.reports.pdf.teacher', compact(
            'attendances', 'filters', 'stats', 'settings'
        ));

        $filename = 'laporan-absensi-guru-' . now()->format('Y-m-d-His') . '.pdf';

        return $pdf->download($filename);
    }
}
