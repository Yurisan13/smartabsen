<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class TeacherAttendance extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_absensi_guru';

    protected $fillable = [
        'teacher_id',
        'date',
        'check_in',
        'check_out',
        'status',
        'method',
        'gps_lat',
        'gps_long',
        'face_confidence',
        'late_minutes',
        'note',
        'ip_address',
    ];

    protected $casts = [
        'date' => 'date',
        'check_in' => 'datetime:H:i:s',
        'check_out' => 'datetime:H:i:s',
        'gps_lat' => 'decimal:8',
        'gps_long' => 'decimal:8',
        'face_confidence' => 'float',
        'late_minutes' => 'integer',
    ];

    // Relationships
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    // Scopes
    public function scopeToday($query)
    {
        return $query->where('date', today());
    }

    public function scopeByDate($query, $date)
    {
        return $query->where('date', $date);
    }

    public function scopeByDateRange($query, $start, $end)
    {
        return $query->whereBetween('date', [$start, $end]);
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('date', now()->month)->whereYear('date', now()->year);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByEmployeeType($query, $type)
    {
        return $query->whereHas('teacher', fn($q) => $q->where('employee_type', $type));
    }

    public function scopePresent($query)
    {
        return $query->whereIn('status', ['hadir', 'terlambat']);
    }

    public function scopeAbsent($query)
    {
        return $query->whereIn('status', ['izin', 'sakit', 'alpha']);
    }

    // Accessors
    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'hadir' => 'Hadir',
            'terlambat' => 'Terlambat',
            'izin' => 'Izin',
            'sakit' => 'Sakit',
            'alpha' => 'Alpha',
            default => 'Tidak Diketahui',
        };
    }

    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'hadir' => 'success',
            'terlambat' => 'warning',
            'izin' => 'info',
            'sakit' => 'info',
            'alpha' => 'danger',
            default => 'secondary',
        };
    }

    public function getFormattedCheckInAttribute()
    {
        return $this->check_in ? Carbon::parse($this->check_in)->format('H:i') : '-';
    }

    public function getFormattedCheckOutAttribute()
    {
        return $this->check_out ? Carbon::parse($this->check_out)->format('H:i') : '-';
    }

    public function getFormattedDateAttribute()
    {
        return $this->date->locale('id')->isoFormat('dddd, D MMMM Y');
    }

    public function getDurationAttribute()
    {
        if ($this->check_in && $this->check_out) {
            $checkIn = Carbon::parse($this->check_in);
            $checkOut = Carbon::parse($this->check_out);
            return $checkIn->diff($checkOut)->format('%H:%I');
        }
        return '-';
    }

    // Methods
    public function isLate(): bool
    {
        return $this->status === 'terlambat';
    }

    public function hasCheckedOut(): bool
    {
        return !is_null($this->check_out);
    }

    public function isPresent(): bool
    {
        return in_array($this->status, ['hadir', 'terlambat']);
    }
}
