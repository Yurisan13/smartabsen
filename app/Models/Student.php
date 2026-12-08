<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Student extends Model
{
    use HasFactory;

    protected $primaryKey = 'nisn';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nisn',
        'name',
        'class_id',
        'major',
        'academic_year',
        'face_photo',
        'face_descriptor',
        'parent_phone',
        'student_phone',
        'address',
        'birth_date',
        'gender',
        'status',
    ];

    protected $casts = [
        'face_descriptor' => 'array',
        'birth_date' => 'date',
        'status' => 'string',
        'gender' => 'string',
    ];

    protected $hidden = [
        'face_descriptor',
    ];

    // Relationships
    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'nisn', 'nisn');
    }

    public function permissionRequests()
    {
        return $this->hasMany(PermissionRequest::class, 'nisn', 'nisn');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByClass($query, $classId)
    {
        return $query->where('class_id', $classId);
    }

    public function scopeByGrade($query, $grade)
    {
        return $query->whereHas('class', fn($q) => $q->where('grade', $grade));
    }

    public function scopeByMajor($query, $major)
    {
        return $query->where('major', $major);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('nisn', 'like', "%{$search}%")
              ->orWhere('name', 'like', "%{$search}%");
        });
    }

    public function scopeHasFaceDescriptor($query)
    {
        return $query->whereNotNull('face_descriptor');
    }

    // Accessors
    public function getGenderLabelAttribute()
    {
        return $this->gender === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    public function getStatusLabelAttribute()
    {
        return $this->status === 'active' ? 'Aktif' : 'Tidak Aktif';
    }

    public function getAgeAttribute()
    {
        return $this->birth_date->age;
    }

    public function getFormattedBirthDateAttribute()
    {
        return $this->birth_date->locale('id')->isoFormat('D MMMM Y');
    }

    public function getHasFaceRegisteredAttribute()
    {
        return !empty($this->face_descriptor);
    }

    // Attendance Statistics
    public function getAttendanceStats($month = null, $year = null)
    {
        $month = $month ?? now()->month;
        $year = $year ?? now()->year;

        $attendances = $this->attendances()
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get();

        return [
            'total' => $attendances->count(),
            'hadir' => $attendances->where('status', 'hadir')->count(),
            'terlambat' => $attendances->where('status', 'terlambat')->count(),
            'izin' => $attendances->where('status', 'izin')->count(),
            'sakit' => $attendances->where('status', 'sakit')->count(),
            'alpha' => $attendances->where('status', 'alpha')->count(),
        ];
    }

    /**
     * Hitung grade kehadiran siswa untuk bulan tertentu.
     * Grade berdasarkan persentase hadir + terlambat dari total hari sekolah.
     * A = 90-100%, B = 75-89%, C = 60-74%, D = <60%
     */
    public function getAttendanceGrade($month = null, $year = null): array
    {
        $month = $month ?? now()->month;
        $year = $year ?? now()->year;

        // Hitung hari sekolah (Senin-Jumat) dalam bulan tersebut
        $date = \Carbon\Carbon::create($year, $month, 1);
        $daysInMonth = $date->daysInMonth;
        $schoolDays = 0;
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $currentDate = \Carbon\Carbon::create($year, $month, $day);
            // Hanya hitung sampai hari ini kalau bulan ini
            if ($month === now()->month && $year === now()->year && $currentDate->gt(now())) {
                break;
            }
            if (!$currentDate->isWeekend()) {
                $schoolDays++;
            }
        }

        $attendances = $this->attendances()
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get();

        $presentCount = $attendances->whereIn('status', ['hadir', 'terlambat'])->count();
        $percentage = $schoolDays > 0 ? round(($presentCount / $schoolDays) * 100, 1) : 0;

        $grade = match(true) {
            $percentage >= 90 => 'A',
            $percentage >= 75 => 'B',
            $percentage >= 60 => 'C',
            default           => 'D',
        };

        $gradeColor = match($grade) {
            'A' => 'gold',
            'B' => 'silver',
            'C' => 'bronze',
            'D' => 'red',
        };

        $gradeLabel = match($grade) {
            'A' => 'Sempurna',
            'B' => 'Baik',
            'C' => 'Cukup',
            'D' => 'Perlu Peningkatan',
        };

        return [
            'grade'      => $grade,
            'percentage' => $percentage,
            'color'      => $gradeColor,
            'label'      => $gradeLabel,
            'present'    => $presentCount,
            'schoolDays' => $schoolDays,
        ];
    }

    /**
     * Ambil grade untuk semua bulan dalam tahun ini.
     */
    public function getYearlyGrades($year = null): array
    {
        $year = $year ?? now()->year;
        $grades = [];
        $currentMonth = now()->month;

        for ($m = 1; $m <= $currentMonth; $m++) {
            $monthName = \Carbon\Carbon::create($year, $m, 1)->locale('id')->isoFormat('MMMM');
            $grades[$monthName] = $this->getAttendanceGrade($m, $year);
        }

        return $grades;
    }

    public function getTodayAttendance()
    {
        return $this->attendances()->where('date', today())->first();
    }

    // Face Descriptor Methods
    public function getAverageDescriptor(): ?array
    {
        if (empty($this->face_descriptor)) {
            return null;
        }
        return $this->face_descriptor;
    }

    public function hasValidDescriptor(): bool
    {
        $descriptor = $this->face_descriptor;
        if (!is_array($descriptor) || count($descriptor) !== 128) {
            return false;
        }
        return true;
    }
}
