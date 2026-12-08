<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Teacher extends Model
{
    use HasFactory;

    protected $primaryKey = 'nip';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nip',
        'name',
        'email',
        'phone',
        'subject',
        'position',
        'employee_type',
        'face_photo',
        'face_descriptor',
        'address',
        'birth_date',
        'gender',
        'join_date',
        'status',
    ];

    protected $casts = [
        'face_descriptor' => 'array',
        'birth_date' => 'date',
        'join_date' => 'date',
        'status' => 'string',
        'gender' => 'string',
        'employee_type' => 'string',
    ];

    protected $hidden = [
        'face_descriptor',
    ];

    // Relationships
    public function attendances()
    {
        return $this->hasMany(TeacherAttendance::class);
    }

    public function permissionRequests()
    {
        return $this->hasMany(TeacherPermissionRequest::class);
    }

    public function homeroomClass()
    {
        return $this->hasOne(ClassModel::class, 'homeroom_teacher_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByEmployeeType($query, $type)
    {
        return $query->where('employee_type', $type);
    }

    public function scopePns($query)
    {
        return $query->where('employee_type', 'pns');
    }

    public function scopeHonorer($query)
    {
        return $query->where('employee_type', 'honorer');
    }

    public function scopeBySubject($query, $subject)
    {
        return $query->where('subject', 'like', "%{$subject}%");
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('nip', 'like', "%{$search}%")
              ->orWhere('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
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

    public function getEmployeeTypeLabelAttribute()
    {
        return match ($this->employee_type) {
            'pns' => 'PNS',
            'honorer' => 'Honorer',
            'kontrak' => 'Kontrak',
            default => 'Tidak Diketahui',
        };
    }

    public function getAgeAttribute()
    {
        return $this->birth_date->age;
    }

    public function getServiceYearsAttribute()
    {
        return $this->join_date->diffInYears(now());
    }

    public function getFormattedBirthDateAttribute()
    {
        return $this->birth_date->locale('id')->isoFormat('D MMMM Y');
    }

    public function getFormattedJoinDateAttribute()
    {
        return $this->join_date->locale('id')->isoFormat('D MMMM Y');
    }

    public function getHasFaceRegisteredAttribute()
    {
        return !empty($this->face_descriptor);
    }

    public function getIdentifierAttribute()
    {
        return $this->nip ?? "Honorer - {$this->name}";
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
