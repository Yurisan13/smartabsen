<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\SchoolSetting;
use App\Services\WhatsAppService;
use Carbon\Carbon;

class StudentAttendanceController extends Controller
{
    /**
     * Show the attendance welcome page.
     */
    public function index()
    {
        $settings = SchoolSetting::getSettings();
        
        return view('attendance.student.index', compact('settings'));
    }

    /**
     * Show the NISN input form.
     */
    public function inputNisn()
    {
        $settings = SchoolSetting::getSettings();
        
        // Check if attendance is enabled
        if (!$settings->isAttendanceEnabled()) {
            return view('attendance.student.disabled', compact('settings'));
        }

        // Check attendance time validity
        $timeCheck = $settings->isAttendanceTimeValid('student');
        $type = request()->query('type', 'check_in');
        
        return view('attendance.student.input-nisn', compact('settings', 'timeCheck', 'type'));
    }

    /**
     * Verify NISN and redirect to face detection.
     */
    public function verifyNisn(Request $request)
    {
        $request->validate([
            'nisn' => 'required|string|size:10',
            'type' => 'required|in:check_in,check_out',
        ]);

        $type = $request->type;
        $student = Student::with('class')
            ->where('nisn', $request->nisn)
            ->where('status', 'active')
            ->first();

        if (!$student) {
            return back()
                ->withInput()
                ->withErrors(['nisn' => 'NISN tidak ditemukan atau siswa tidak aktif']);
        }

        if (!$student->has_face_registered) {
            return back()
                ->withInput()
                ->withErrors(['nisn' => 'Wajah belum terdaftar. Silakan hubungi admin.']);
        }

        if (!$student->hasValidDescriptor()) {
            return back()
                ->withInput()
                ->withErrors(['nisn' => 'Data wajah tidak valid. Hubungi admin untuk mendaftar ulang.']);
        }

        $settings = SchoolSetting::getSettings();
        $timeCheck = $settings->isAttendanceTimeValid('student');
        
        $todayAttendance = Attendance::where('nisn', $student->nisn)
            ->where('date', today())
            ->first();

        if ($type === 'check_in') {
            if ($todayAttendance && $todayAttendance->check_in) {
                return back()
                    ->withInput()
                    ->withErrors(['nisn' => 'Anda sudah melakukan absensi masuk hari ini.']);
            }
            // Blokir check-in jika sudah melewati jam pulang
            if (isset($timeCheck['type']) && $timeCheck['type'] === 'after_checkout') {
                return back()
                    ->withInput()
                    ->withErrors(['nisn' => 'Waktu absensi masuk sudah berakhir. Jam pulang: ' . ($timeCheck['check_out_time'] ?? '-')]);
            }
        } else {
            // check_out
            if (!$todayAttendance || !$todayAttendance->check_in) {
                return back()
                    ->withInput()
                    ->withErrors(['nisn' => 'Anda belum melakukan absensi masuk hari ini.']);
            }
            if ($todayAttendance->check_out) {
                return back()
                    ->withInput()
                    ->withErrors(['nisn' => 'Anda sudah melakukan absensi pulang hari ini.']);
            }
        }

        return redirect()->route('attendance.student.face', [
            'nisn' => $student->nisn,
            'type' => $type,
        ]);
    }

    /**
     * Show the face detection page.
     */
    public function faceDetection(Request $request, $nisn)
    {
        \Log::info('faceDetection called', [
            'nisn' => $nisn,
            'type_param' => $request->query('type'),
            'full_url' => $request->fullUrl()
        ]);
        
        $student = Student::with('class')
            ->where('nisn', $nisn)
            ->where('status', 'active')
            ->firstOrFail();

        if (!$student->has_face_registered) {
            return redirect()->route('attendance.student.input-nisn', ['type' => $request->query('type', 'check_in')])
                ->withErrors(['nisn' => 'Wajah belum terdaftar.']);
        }

        $settings = SchoolSetting::getSettings();
        $timeCheck = $settings->isAttendanceTimeValid('student');
        return view('attendance.student.face', compact('student', 'settings', 'timeCheck'));
    }

    /**
     * Verify face and record attendance.
     */
    public function verifyFace(Request $request)
    {
        \Log::info('verifyFace called', [
            'nisn' => $request->nisn,
            'type' => $request->type,
            'time' => now()->format('H:i:s')
        ]);
        
        $request->validate([
            'nisn' => 'required|string|size:10',
            'face_descriptor' => 'required|array|size:128',
            'face_descriptor.*' => 'numeric',
            'type' => 'required|in:check_in,check_out',
            'gps_lat' => 'required|numeric',
            'gps_long' => 'required|numeric',
            'gps_accuracy' => 'nullable|numeric|min:0',
        ]);

        $student = Student::where('nisn', $request->nisn)
            ->where('status', 'active')
            ->first();

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Siswa tidak ditemukan'
            ], 404);
        }

        $settings = SchoolSetting::getSettings();
        $timeCheck = $settings->isAttendanceTimeValid('student');
        $gpsAccuracyLimit = max(100, (int) $settings->geofence_radius);
        $locationDistance = $settings->calculateDistance(
            (float) $settings->latitude,
            (float) $settings->longitude,
            (float) $request->gps_lat,
            (float) $request->gps_long
        );

        \Log::info('Student geofence check', [
            'nisn' => $student->nisn,
            'school_lat' => (float) $settings->latitude,
            'school_long' => (float) $settings->longitude,
            'user_lat' => (float) $request->gps_lat,
            'user_long' => (float) $request->gps_long,
            'gps_accuracy' => $request->gps_accuracy,
            'distance' => round($locationDistance, 2),
            'radius' => $settings->geofence_radius,
        ]);

        if ($request->filled('gps_accuracy') && (float) $request->gps_accuracy > $gpsAccuracyLimit) {
            return response()->json([
                'success' => false,
                'error_type' => 'gps_accuracy',
                'message' => 'Akurasi GPS terlalu rendah. Aktifkan GPS presisi tinggi atau coba gunakan HP di area terbuka.',
                'accuracy' => round((float) $request->gps_accuracy, 0),
                'max_accuracy' => $gpsAccuracyLimit,
                'distance' => round($locationDistance, 0),
                'max_distance' => $settings->geofence_radius,
            ], 400);
        }

        if ($locationDistance > $settings->geofence_radius) {
            return response()->json([
                'success' => false,
                'error_type' => 'geofence',
                'message' => 'Anda berada di luar area sekolah. Absensi hanya dapat dilakukan dalam radius ' . $settings->geofence_radius . ' meter dari sekolah.',
                'distance' => round($locationDistance, 0),
                'max_distance' => $settings->geofence_radius,
            ], 400);
        }

        // Compare face descriptors
        $storedDescriptor = $student->face_descriptor;
        $inputDescriptor = $request->face_descriptor;

        // Validate stored descriptor
        if (!is_array($storedDescriptor) || count($storedDescriptor) !== 128) {
            \Log::error('Face verification: invalid stored descriptor', [
                'nisn' => $student->nisn,
                'descriptor_count' => is_array($storedDescriptor) ? count($storedDescriptor) : 'not_array'
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Data wajah belum terdaftar dengan benar. Hubungi admin.'
            ], 400);
        }
        
        $distance = $this->calculateEuclideanDistance($storedDescriptor, $inputDescriptor);
        $confidence = max(0, 1 - ($distance / 1.2)); // Normalize to 0-1 range
        $threshold = 0.6; // face-api.js recommended threshold

        \Log::info('Face verification result', [
            'nisn' => $student->nisn,
            'distance' => round($distance, 4),
            'confidence' => round($confidence * 100, 1),
            'threshold' => $threshold,
            'match' => $distance <= $threshold
        ]);

        if ($distance > $threshold) {
            return response()->json([
                'success' => false,
                'message' => 'Wajah tidak cocok. Silakan coba lagi.',
                'confidence' => round($confidence * 100, 1)
            ], 400);
        }

        $withinGeofence = true;

        $attendance = Attendance::where('nisn', $student->nisn)
            ->where('date', today())
            ->first();

        $now = now();

        if ($request->type === 'check_out') {
            // Checkout
            if (!$attendance || !$attendance->check_in) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda belum melakukan absensi masuk hari ini'
                ], 400);
            }
            if ($attendance->check_out) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah melakukan absensi pulang hari ini'
                ], 400);
            }

            $attendance->update([
                'check_out' => $now->format('H:i:s'),
            ]);

            // Send WhatsApp notification for check-out
            $whatsapp = new WhatsAppService();
            $whatsapp->sendStudentAttendanceNotification($student, $attendance, 'check_out');

            return response()->json([
                'success' => true,
                'message' => 'Absensi pulang berhasil!',
                'data' => [
                    'nisn' => $student->nisn,
                    'student_name' => $student->name,
                    'class' => $student->class->name ?? '-',
                    'type' => 'Pulang',
                    'time' => $now->format('H:i'),
                    'status' => $attendance->status,
                    'status_label' => 'Sudah Pulang',
                    'late_minutes' => 0,
                    'confidence' => round($confidence * 100, 1),
                    'within_geofence' => $withinGeofence,
                ]
            ]);
        }

        // Check-in
        $status = $timeCheck['status'] ?? 'hadir';
        $lateMinutes = $timeCheck['late_minutes'] ?? 0;

        // Blokir check-in jika sudah melewati jam pulang
        if (isset($timeCheck['type']) && $timeCheck['type'] === 'after_checkout') {
            return response()->json([
                'success' => false,
                'message' => 'Waktu absensi masuk sudah berakhir (sudah melewati jam pulang ' . ($timeCheck['check_out_time'] ?? '-') . ').',
            ], 400);
        }

        if ($attendance && $attendance->check_in) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan absensi masuk hari ini'
            ], 400);
        }

        $attendanceData = [
            'check_in' => $now->format('H:i:s'),
            'status' => $status,
            'method' => 'face_scan',
            'gps_lat' => $request->gps_lat,
            'gps_long' => $request->gps_long,
            'face_confidence' => $confidence,
            'late_minutes' => $lateMinutes,
            'ip_address' => $request->ip(),
        ];

        if ($attendance) {
            $attendance->update($attendanceData);
        } else {
            $attendance = Attendance::create(array_merge($attendanceData, [
                'nisn' => $student->nisn,
                'date' => today(),
            ]));
        }

        // Send WhatsApp notification
        $whatsapp = new WhatsAppService();
        $whatsapp->sendStudentAttendanceNotification($student, $attendance);

        return response()->json([
            'success' => true,
            'message' => 'Absensi masuk berhasil!',
            'data' => [
                'nisn' => $student->nisn,
                'student_name' => $student->name,
                'class' => $student->class->name ?? '-',
                'type' => 'Masuk',
                'time' => $now->format('H:i'),
                'status' => $status,
                'status_label' => $status === 'hadir' ? 'Tepat Waktu' : 'Terlambat ' . $lateMinutes . ' menit',
                'late_minutes' => $lateMinutes,
                'confidence' => round($confidence * 100, 1),
                'within_geofence' => $withinGeofence,
            ]
        ]);
    }

    /**
     * Show success page after attendance.
     */
    public function success(Request $request)
    {
        $settings = SchoolSetting::getSettings();
        
        return view('attendance.student.success', compact('settings'));
    }

    /**
     * Calculate Euclidean distance between two face descriptors.
     */
    private function calculateEuclideanDistance(array $descriptor1, array $descriptor2): float
    {
        $sum = 0;
        for ($i = 0; $i < count($descriptor1); $i++) {
            $diff = $descriptor1[$i] - $descriptor2[$i];
            $sum += $diff * $diff;
        }
        return sqrt($sum);
    }
}
