<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\SchoolSetting;

class WhatsAppService
{
    protected $sid;
    protected $authToken;
    protected $from;
    protected $enabled;

    public function __construct()
    {
        $this->sid = config('services.twilio.sid');
        $this->authToken = config('services.twilio.auth_token');
        $this->from = config('services.twilio.whatsapp_from');
        $this->enabled = config('services.twilio.enabled', false);
    }

    /**
     * Send WhatsApp message via Twilio.
     */
    public function sendMessage(string $to, string $message): bool
    {
        if (!$this->enabled || !$this->sid || !$this->authToken) {
            Log::info('WhatsApp notification skipped (not configured or disabled)', [
                'to' => $to,
                'message' => $message,
            ]);
            return false;
        }

        // Format phone number (ensure it starts with +)
        $to = $this->formatPhoneNumber($to);

        try {
            $response = Http::withBasicAuth($this->sid, $this->authToken)
                ->asForm()
                ->post("https://api.twilio.com/2010-04-01/Accounts/{$this->sid}/Messages.json", [
                    'From' => $this->from,
                    'To' => "whatsapp:{$to}",
                    'Body' => $message,
                ]);

            if ($response->successful()) {
                Log::info('WhatsApp notification sent successfully', [
                    'to' => $to,
                    'sid' => $response->json('sid'),
                ]);
                return true;
            }

            Log::error('WhatsApp notification failed', [
                'to' => $to,
                'status' => $response->status(),
                'error' => $response->json(),
            ]);
            return false;
        } catch (\Exception $e) {
            Log::error('WhatsApp notification exception', [
                'to' => $to,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Send student attendance notification to parent/guardian.
     */
    public function sendStudentAttendanceNotification($student, $attendance): bool
    {
        $settings = SchoolSetting::getSettings();
        $phone = $student->parent_phone;

        if (!$phone) {
            Log::info('No parent phone number for student', ['nisn' => $student->nisn]);
            return false;
        }

        $statusEmoji = match($attendance->status) {
            'hadir' => '✅',
            'terlambat' => '⏰',
            'izin' => '📝',
            'sakit' => '🤒',
            'alpha' => '❌',
            default => '📋',
        };

        $message = "🎓 *{$settings->school_name}*\n\n";
        $message .= "{$statusEmoji} *Notifikasi Absensi Siswa*\n\n";
        $message .= "Nama: {$student->name}\n";
        $message .= "NISN: {$student->nisn}\n";
        $message .= "Kelas: {$student->class->name ?? '-'}\n";
        $message .= "Tanggal: {$attendance->formatted_date}\n";
        $message .= "Jam Masuk: {$attendance->formatted_check_in}\n";
        $message .= "Status: *{$attendance->status_label}*";

        if ($attendance->late_minutes > 0) {
            $message .= "\nKeterlambatan: {$attendance->late_minutes} menit";
        }

        $message .= "\n\n_Pesan ini dikirim otomatis oleh SmartAbsen_";

        return $this->sendMessage($phone, $message);
    }

    /**
     * Send teacher attendance notification.
     */
    public function sendTeacherAttendanceNotification($teacher, $attendance): bool
    {
        $settings = SchoolSetting::getSettings();
        $phone = $teacher->phone;

        if (!$phone) {
            Log::info('No phone number for teacher', ['id' => $teacher->id]);
            return false;
        }

        $statusEmoji = match($attendance->status) {
            'hadir' => '✅',
            'terlambat' => '⏰',
            'izin' => '📝',
            'sakit' => '🤒',
            'alpha' => '❌',
            default => '📋',
        };

        $message = "🎓 *{$settings->school_name}*\n\n";
        $message .= "{$statusEmoji} *Notifikasi Absensi Guru*\n\n";
        $message .= "Nama: {$teacher->name}\n";
        $message .= "NIP: {$teacher->nip ?? 'Honorer'}\n";
        $message .= "Mata Pelajaran: {$teacher->subject}\n";
        $message .= "Tanggal: {$attendance->formatted_date}\n";
        $message .= "Jam Masuk: {$attendance->formatted_check_in}\n";
        $message .= "Status: *{$attendance->status_label}*";

        if ($attendance->late_minutes > 0) {
            $message .= "\nKeterlambatan: {$attendance->late_minutes} menit";
        }

        $message .= "\n\n_Pesan ini dikirim otomatis oleh SmartAbsen_";

        return $this->sendMessage($phone, $message);
    }

    /**
     * Send permission request status notification.
     */
    public function sendPermissionStatusNotification($request, string $type = 'student'): bool
    {
        $settings = SchoolSetting::getSettings();

        if ($type === 'student') {
            $phone = $request->student->parent_phone ?? null;
            $name = $request->student->name;
            $identifier = "NISN: {$request->nisn}";
        } else {
            $phone = $request->teacher->phone ?? null;
            $name = $request->teacher->name;
            $identifier = "NIP: {$request->teacher->nip ?? 'Honorer'}";
        }

        if (!$phone) {
            Log::info('No phone number for permission notification', ['type' => $type, 'id' => $request->id]);
            return false;
        }

        $statusEmoji = match($request->status) {
            'approved' => '✅',
            'rejected' => '❌',
            'pending' => '⏳',
            default => '📋',
        };

        $message = "🎓 *{$settings->school_name}*\n\n";
        $message .= "{$statusEmoji} *Status Permohonan Izin*\n\n";
        $message .= "Nama: {$name}\n";
        $message .= "{$identifier}\n";
        $message .= "Jenis Izin: {$request->type_label}\n";
        $message .= "Tanggal: {$request->formatted_date_range}\n";
        $message .= "Status: *{$request->status_label}*";

        if ($request->status === 'rejected' && $request->rejection_reason) {
            $message .= "\nAlasan Penolakan: {$request->rejection_reason}";
        }

        $message .= "\n\n_Pesan ini dikirim otomatis oleh SmartAbsen_";

        return $this->sendMessage($phone, $message);
    }

    /**
     * Format phone number to international format.
     */
    protected function formatPhoneNumber(string $phone): string
    {
        // Remove any non-numeric characters except +
        $phone = preg_replace('/[^0-9+]/', '', $phone);

        // If starts with 0, replace with +62 (Indonesia)
        if (str_starts_with($phone, '0')) {
            $phone = '+62' . substr($phone, 1);
        }

        // If doesn't start with +, add +
        if (!str_starts_with($phone, '+')) {
            $phone = '+' . $phone;
        }

        return $phone;
    }

    /**
     * Check if WhatsApp notifications are enabled.
     */
    public function isEnabled(): bool
    {
        return $this->enabled && $this->sid && $this->authToken;
    }
}
