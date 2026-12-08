<?php

namespace App\Exports;

use App\Models\TeacherAttendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Collection;

class TeacherAttendanceExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection(): Collection
    {
        $query = TeacherAttendance::with(['teacher']);

        // Apply filters
        if (!empty($this->filters['start_date'])) {
            $query->where('date', '>=', $this->filters['start_date']);
        }

        if (!empty($this->filters['end_date'])) {
            $query->where('date', '<=', $this->filters['end_date']);
        }

        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        return $query->orderBy('date', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'NIP',
            'Nama Guru',
            'Mata Pelajaran',
            'Jam Masuk',
            'Jam Pulang',
            'Status',
            'Keterlambatan (menit)',
            'Akurasi Wajah (%)',
        ];
    }

    public function map($attendance): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $attendance->date->format('d/m/Y'),
            $attendance->teacher->nip ?? 'Honorer',
            $attendance->teacher->name ?? '-',
            $attendance->teacher->subject ?? '-',
            $attendance->check_in ? date('H:i', strtotime($attendance->check_in)) : '-',
            $attendance->check_out ? date('H:i', strtotime($attendance->check_out)) : '-',
            $attendance->status_label,
            $attendance->late_minutes ?? 0,
            $attendance->face_confidence ? round($attendance->face_confidence * 100, 1) : '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
