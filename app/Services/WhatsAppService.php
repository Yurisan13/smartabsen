<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use App\Models\SchoolSetting;
use Twilio\Rest\Client;

class WhatsAppService
{
    protected $sid;
    protected $authToken;
    protected $from;
    protected $enabled;
    protected $twilio;

    public function __construct()
    {
        $this->sid = config('services.twilio.sid');
        $this->authToken = config('services.twilio.auth_token');
        $this->from = config('services.twilio.whatsapp_from');
        $this->enabled = config('services.twilio.enabled', false);
        
        if ($this->sid && $this->authToken) {
            $this->twilio = new Client($this->sid, $this->authToken);
        }
    }

    /**
     * Send WhatsApp message via Twilio SDK.
     */
    public function sendMessage(string $to, string $message, array $variables = []): bool
    {
        if (!$this->enabled || !$this->twilio) {
            Log::warning('WhatsApp notification skipped: not configured or disabled', [
                'enabled' => $this->enabled,
                'has_sid' => !empty($this->sid),
                'has_token' => !empty($this->authToken),
                'to' => $to,
            ]);
            return false;
        }

        // Format phone number (ensure it starts with +)
        $to = $this->formatPhoneNumber($to);
        $fromNumber = str_starts_with($this->from, 'whatsapp:') ? $this->from : "whatsapp:{$this->from}";

        Log::info('Sending WhatsApp notification via Twilio SDK', [
            'from' => $fromNumber,
            'to' => "whatsapp:{$to}",
            'variables' => $variables
        ]);

        try {
            $options = [
                "from" => $fromNumber,
                "body" => $message
            ];

            // Hanya aktifkan Content API jika Anda sudah membuat template di Dasbor Twilio 
            // dan memiliki Content SID yang sesuai dengan jumlah variabel di bawah.
            // Saat ini kita pakai format pesan standar (body) agar tidak error saat testing.
            // 
            // Jika sudah ada template resmi, uncomment baris di bawah ini dan ganti SID-nya:
            // if (!empty($variables)) {
            //     $options["contentSid"] = "HX_TEMPLATE_SID_ANDA_DISINI";
            //     $options["contentVariables"] = json_encode($variables);
            // }

            $response = $this->twilio->messages->create("whatsapp:{$to}", $options);

            Log::info('WhatsApp notification sent successfully', [
                'to' => $to,
                'message_sid' => $response->sid,
            ]);
            return true;

        } catch (\Exception $e) {
            // Log detail error dari Twilio
            Log::error('WhatsApp notification FAILED — Twilio SDK error', [
                'error' => $e->getMessage(),
                'from' => $fromNumber,
                'to' => "whatsapp:{$to}",
                'hint' => 'Pastikan nomor penerima sudah join Twilio Sandbox (kirim "join <kata>" ke +14155238886) atau cek kecocokan template.',
            ]);
            return false;
        }
    }

    /**
     * Send student attendance notification to parent/guardian.
     */
    public function sendStudentAttendanceNotification($student, $attendance, $type = 'check_in'): bool
    {
        $settings = SchoolSetting::getSettings();
        $phone = $student->parent_phone;

        if (!$phone) {
            Log::info('No parent phone number for student', ['nisn' => $student->nisn]);
            return false;
        }

        $className = $student->class->name ?? '-';

        $statusEmoji = match($attendance->status) {
            'hadir' => '✅',
            'terlambat' => '⏰',
            'izin' => '📝',
            'sakit' => '🤒',
            'alpha' => '❌',
            default => '📋',
        };

        $isCheckout = $type === 'check_out';
        $typeLabel = $isCheckout ? 'PULANG' : 'MASUK';
        $timeLabel = $isCheckout ? 'Jam Pulang' : 'Jam Masuk';
        $timeValue = $isCheckout ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') : $attendance->formatted_check_in;

        $message = "🎓 *Laporan Kehadiran - {$settings->school_name}* 🎓\n\n";
        $message .= "Halo Bapak/Ibu Orang Tua/Wali,\n";
        $message .= "Menginformasikan bahwa putra/putri Anda telah melakukan absensi *{$typeLabel}* dengan rincian sebagai berikut:\n\n";
        
        $message .= "👤 *Nama:* {$student->name}\n";
        $message .= "🏫 *Kelas:* {$className}\n";
        $message .= "📅 *Tanggal:* {$attendance->formatted_date}\n";
        $message .= "⏰ *{$timeLabel}:* {$timeValue}\n";

        if (!$isCheckout) {
            $message .= "📊 *Status:* {$attendance->status_label}\n";
            if ($attendance->late_minutes > 0) {
                $message .= "⚠️ *Keterlambatan:* {$attendance->late_minutes} menit\n";
            }
            $message .= "\n_Terima kasih atas perhatian Anda. Pesan ini dikirim otomatis oleh sistem sekolah._";
            
            // Format 5 Variabel untuk Template Twilio (Absen Masuk)
            $variables = [
                "1" => $student->name,
                "2" => $className,
                "3" => $attendance->formatted_date,
                "4" => $timeValue,
                "5" => $attendance->status_label
            ];
        } else {
            $message .= "\n_Semoga selamat sampai tujuan. Pesan ini dikirim otomatis oleh sistem sekolah._";
            
            // Format 4 Variabel untuk Template Twilio (Absen Pulang)
            $variables = [
                "1" => $student->name,
                "2" => $className,
                "3" => $attendance->formatted_date,
                "4" => $timeValue
            ];
        }

        return $this->sendMessage($phone, $message, $variables);
    }

    /**
     * Send teacher attendance notification.
     */
    public function sendTeacherAttendanceNotification($teacher, $attendance, $type = 'check_in'): bool
    {
        $settings = SchoolSetting::getSettings();
        $phone = $teacher->phone;

        if (!$phone) {
            Log::info('No phone number for teacher', ['id' => $teacher->id]);
            return false;
        }

        $nip = $teacher->nip ?? 'Honorer';

        $statusEmoji = match($attendance->status) {
            'hadir' => '✅',
            'terlambat' => '⏰',
            'izin' => '📝',
            'sakit' => '🤒',
            'alpha' => '❌',
            default => '📋',
        };

        $isCheckout = $type === 'check_out';
        $typeLabel = $isCheckout ? 'PULANG' : 'MASUK';
        $timeLabel = $isCheckout ? 'Jam Pulang' : 'Jam Masuk';
        $timeValue = $isCheckout ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') : $attendance->formatted_check_in;

        $message = "🎓 *Laporan Kehadiran Guru - {$settings->school_name}* 🎓\n\n";
        $message .= "Menginformasikan bahwa Anda telah melakukan absensi *{$typeLabel}* dengan rincian:\n\n";
        
        $message .= "👤 *Nama:* {$teacher->name}\n";
        $message .= "📚 *Mata Pelajaran:* {$teacher->subject}\n";
        $message .= "📅 *Tanggal:* {$attendance->formatted_date}\n";
        $message .= "⏰ *{$timeLabel}:* {$timeValue}\n";

        if (!$isCheckout) {
            $message .= "📊 *Status:* {$attendance->status_label}\n";
            if ($attendance->late_minutes > 0) {
                $message .= "⚠️ *Keterlambatan:* {$attendance->late_minutes} menit\n";
            }
            $message .= "\n_Pesan ini dikirim otomatis oleh sistem sekolah._";
            
            // Format 5 Variabel
            $variables = [
                "1" => $teacher->name,
                "2" => $teacher->subject,
                "3" => $attendance->formatted_date,
                "4" => $timeValue,
                "5" => $attendance->status_label
            ];
        } else {
            $message .= "\n_Selamat beristirahat. Pesan ini dikirim otomatis oleh sistem sekolah._";
            
            // Format 4 Variabel
            $variables = [
                "1" => $teacher->name,
                "2" => $teacher->subject,
                "3" => $attendance->formatted_date,
                "4" => $timeValue
            ];
        }

        return $this->sendMessage($phone, $message, $variables);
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
            $nip = $request->teacher->nip ?? 'Honorer';
            $identifier = "NIP: {$nip}";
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

        $variables = [
            "1" => "Permohonan Izin",
            "2" => $request->status_label
        ];

        return $this->sendMessage($phone, $message, $variables);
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
