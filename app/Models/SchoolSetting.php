<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class SchoolSetting extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_pengaturan';

    protected $fillable = [
        'school_name',
        'school_address',
        'latitude',
        'longitude',
        'geofence_radius',
        'student_check_in_times',
        'student_check_out_times',
        'teacher_check_in_times',
        'teacher_check_out_times',
        'student_tolerance_minutes',
        'teacher_tolerance_minutes',
        'attendance_enabled',
        'logo_path',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'geofence_radius' => 'integer',
        'student_check_in_times' => 'array',
        'student_check_out_times' => 'array',
        'teacher_check_in_times' => 'array',
        'teacher_check_out_times' => 'array',
        'student_tolerance_minutes' => 'integer',
        'teacher_tolerance_minutes' => 'integer',
        'attendance_enabled' => 'boolean',
    ];

    // Default check-in/out times
    const DEFAULT_TIMES = [
        'monday' => '07:00',
        'tuesday' => '07:00',
        'wednesday' => '07:00',
        'thursday' => '07:00',
        'friday' => '07:00',
        'saturday' => '07:00',
        'sunday' => null,
    ];

    const DEFAULT_CHECK_OUT_TIMES = [
        'monday' => '14:00',
        'tuesday' => '14:00',
        'wednesday' => '14:00',
        'thursday' => '14:00',
        'friday' => '14:00',
        'saturday' => '12:00',
        'sunday' => null,
    ];

    // Singleton pattern for settings
    public static function getSettings(): self
    {
        return static::first() ?? static::create([
            'school_name' => 'SmartAbsen School',
            'latitude' => config('school.lat', -6.175392),
            'longitude' => config('school.long', 106.827153),
            'geofence_radius' => config('school.geofence_radius', 100),
            'student_check_in_times' => self::DEFAULT_TIMES,
            'student_check_out_times' => self::DEFAULT_CHECK_OUT_TIMES,
            'teacher_check_in_times' => self::DEFAULT_TIMES,
            'teacher_check_out_times' => self::DEFAULT_CHECK_OUT_TIMES,
            'student_tolerance_minutes' => 15,
            'teacher_tolerance_minutes' => 15,
            'attendance_enabled' => true,
        ]);
    }

    // Accessors
    public function getCoordinatesAttribute(): array
    {
        return [
            'lat' => (float) $this->latitude,
            'long' => (float) $this->longitude,
        ];
    }

    public function getFormattedCoordinatesAttribute(): string
    {
        return number_format($this->latitude, 6) . ', ' . number_format($this->longitude, 6);
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (!$this->logo_path) {
            return null;
        }
        // Use public disk by default
        if (str_starts_with($this->logo_path, 'http')) {
            return $this->logo_path;
        }
        // Gunakan asset() agar port dan domain menyesuaikan dengan request yang aktif (misal 127.0.0.1:8000)
        return asset('storage/' . $this->logo_path);
    }

    // Methods
    public function getCheckInTimeFor(string $day, string $type = 'student'): ?string
    {
        $field = $type === 'student' ? 'student_check_in_times' : 'teacher_check_in_times';
        $times = $this->$field ?? self::DEFAULT_TIMES;
        $day = strtolower($day);
        
        // If the day has its own entry, use it
        if (isset($times[$day]) && $times[$day] !== null && $times[$day] !== '') {
            return $times[$day];
        }
        
        // Tuesday-Friday fall back to Monday's time (Senin-Jumat group)
        if (in_array($day, ['tuesday', 'wednesday', 'thursday', 'friday'])) {
            return $times['monday'] ?? self::DEFAULT_TIMES['monday'] ?? null;
        }
        
        return null;
    }

    public function getCheckOutTimeFor(string $day, string $type = 'student'): ?string
    {
        $field = $type === 'student' ? 'student_check_out_times' : 'teacher_check_out_times';
        $times = $this->$field ?? self::DEFAULT_CHECK_OUT_TIMES;
        $day = strtolower($day);
        
        // If the day has its own entry, use it
        if (isset($times[$day]) && $times[$day] !== null && $times[$day] !== '') {
            return $times[$day];
        }
        
        // Tuesday-Friday fall back to Monday's time (Senin-Jumat group)
        if (in_array($day, ['tuesday', 'wednesday', 'thursday', 'friday'])) {
            return $times['monday'] ?? self::DEFAULT_CHECK_OUT_TIMES['monday'] ?? null;
        }
        
        return null;
    }

    public function getTodayCheckInTime(string $type = 'student'): ?string
    {
        $day = strtolower(now()->locale('en')->dayName);
        return $this->getCheckInTimeFor($day, $type);
    }

    public function getTodayCheckOutTime(string $type = 'student'): ?string
    {
        $day = strtolower(now()->locale('en')->dayName);
        return $this->getCheckOutTimeFor($day, $type);
    }

    public function isWithinGeofence(float $lat, float $long): bool
    {
        $distance = $this->calculateDistance($this->latitude, $this->longitude, $lat, $long);
        return $distance <= $this->geofence_radius;
    }

    public function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        // Haversine formula
        $earthRadius = 6371000; // meters

        $lat1Rad = deg2rad($lat1);
        $lat2Rad = deg2rad($lat2);
        $deltaLat = deg2rad($lat2 - $lat1);
        $deltaLon = deg2rad($lon2 - $lon1);

        $a = sin($deltaLat / 2) * sin($deltaLat / 2) +
             cos($lat1Rad) * cos($lat2Rad) *
             sin($deltaLon / 2) * sin($deltaLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c; // distance in meters
    }

    public function isAttendanceTimeValid(string $type = 'student'): array
    {
        $checkInTime = $this->getTodayCheckInTime($type);
        
        if (!$checkInTime) {
            return ['valid' => false, 'message' => 'Tidak ada jadwal absensi hari ini'];
        }

        $tolerance = $type === 'student' 
            ? $this->student_tolerance_minutes 
            : $this->teacher_tolerance_minutes;

        $now = now();
        $checkIn = Carbon::parse($checkInTime);
        $checkInEnd = $checkIn->copy()->addMinutes($tolerance);

        $checkOutTimeStr = $this->getTodayCheckOutTime($type);
        $checkOutStart = $checkOutTimeStr 
            ? Carbon::parse($checkOutTimeStr) 
            : $checkIn->copy()->addHours(8);

        // Belum waktunya absensi masuk
        if ($now->lt($checkIn)) {
            return [
                'valid'          => false, 
                'message'        => 'Belum waktunya absensi',
                'type'           => 'early',
                'check_in_time'  => $checkIn->format('H:i'),
            ];
        }

        // Dalam rentang tepat waktu (check_in sampai check_in + tolerance)
        if ($now->lte($checkInEnd)) {
            return [
                'valid'    => true, 
                'type'     => 'check_in',
                'status'   => 'hadir',
                'deadline' => $checkInEnd->format('H:i'),
            ];
        }

        // Sudah melewati jam pulang — window check-in telah tutup
        if ($now->gte($checkOutStart)) {
            return [
                'valid'           => false,
                'type'            => 'after_checkout',
                'message'         => 'Waktu absensi masuk sudah berakhir',
                'check_out_time'  => $checkOutStart->format('H:i'),
            ];
        }

        // Terlambat masuk (antara akhir toleransi dan jam pulang)
        return [
            'valid'       => true, 
            'type'        => 'check_in',
            'status'      => 'terlambat',
            'late_minutes' => $now->diffInMinutes($checkInEnd),
        ];
    }

    public function isAttendanceEnabled(): bool
    {
        return $this->attendance_enabled;
    }
}
