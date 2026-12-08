<?php

namespace App\Imports;

use App\Models\ClassModel;
use App\Models\Student;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Validators\Failure;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Illuminate\Support\Collection;

class StudentImport implements
    ToModel,
    WithHeadingRow,
    WithValidation,
    SkipsOnError,
    SkipsOnFailure,
    WithBatchInserts,
    WithChunkReading,
    SkipsEmptyRows
{
    use SkipsErrors, SkipsFailures;

    /** @var array Kelas yang sudah di-cache agar tidak query berulang */
    private array $classCache = [];

    /** @var int Jumlah baris berhasil diimport */
    public int $importedCount = 0;

    /** @var int Jumlah baris dilewati (sudah ada / validasi gagal) */
    public int $skippedCount = 0;

    /**
     * Map setiap baris Excel ke model Student.
     */
    public function model(array $row): ?Student
    {
        // Cari class_id berdasarkan nama kelas
        $classId = $this->resolveClassId(trim($row['kelas'] ?? ''));

        if (!$classId) {
            $this->skippedCount++;
            return null;
        }

        // Normalisasi gender
        $gender = strtoupper(trim($row['jenis_kelamin'] ?? ''));
        if (!in_array($gender, ['L', 'P'])) {
            // Coba interpretasi "Laki-laki" / "Perempuan"
            $gender = str_contains(strtolower($gender), 'laki') ? 'L' : 'P';
        }

        // Normalisasi tanggal lahir
        $birthDate = $this->parseDate($row['tanggal_lahir'] ?? '');

        // Normalisasi status
        $rawStatus = strtolower(trim($row['status'] ?? 'active'));
        $status    = in_array($rawStatus, ['active', 'aktif']) ? 'active' : 'inactive';

        $nisn = (string) trim($row['nisn'] ?? '');

        if (strlen($nisn) !== 10) {
            $this->skippedCount++;
            return null;
        }

        // Update if exists, otherwise create
        $exists = Student::where('nisn', $nisn)->exists();

        $class = $this->classCache[$classId];

        $student = Student::updateOrCreate(
            ['nisn' => $nisn],
            [
                'name'          => trim($row['nama'] ?? ''),
                'class_id'      => $classId,
                'major'         => $class->major ?? null,
                'academic_year' => $class->academic_year ?? null,
                'gender'        => $gender,
                'birth_date'    => $birthDate,
                'parent_phone'  => trim($row['no_hp_orang_tua'] ?? '') ?: null,
                'student_phone' => trim($row['no_hp_siswa'] ?? '') ?: null,
                'address'       => trim($row['alamat'] ?? '') ?: null,
                'status'        => $status,
            ]
        );

        $this->importedCount++;
        return null; // Sudah di-handle via updateOrCreate, kembalikan null agar tidak double insert
    }

    /**
     * Aturan validasi kolom Excel.
     */
    public function rules(): array
    {
        return [
            'nisn'  => ['required', 'digits:10'],
            'nama'  => ['required', 'string', 'max:255'],
            'kelas' => ['required', 'string'],
        ];
    }

    /**
     * Pesan error kustom.
     */
    public function customValidationMessages(): array
    {
        return [
            'nisn.required'  => 'Kolom NISN wajib diisi.',
            'nisn.digits'    => 'NISN harus tepat 10 digit angka.',
            'nama.required'  => 'Kolom Nama wajib diisi.',
            'kelas.required' => 'Kolom Kelas wajib diisi.',
        ];
    }

    public function batchSize(): int
    {
        return 200;
    }

    public function chunkSize(): int
    {
        return 200;
    }

    /**
     * Tentukan baris ke berapa yang merupakan baris header.
     * Karena di template kita baris 1-4 dipakai untuk kop/judul, header ada di baris 5.
     */
    public function headingRow(): int
    {
        return 5;
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    /**
     * Cari class_id dari nama kelas (case-insensitive, dengan cache).
     */
    private function resolveClassId(string $namaKelas): ?int
    {
        if (array_key_exists($namaKelas, $this->classCache)) {
            return $this->classCache[$namaKelas]?->id_kelas;
        }

        $class = ClassModel::whereRaw('LOWER(name) = ?', [strtolower($namaKelas)])->first();
        $this->classCache[$namaKelas] = $class;

        if ($class) {
            $this->classCache[$class->id_kelas] = $class;
        }

        return $class?->id_kelas;
    }

    /**
     * Parse berbagai format tanggal yang umum digunakan di Excel.
     */
    private function parseDate(mixed $value): ?string
    {
        if (empty($value)) {
            return null;
        }

        // Angka serial Excel (misal: 45678)
        if (is_numeric($value)) {
            try {
                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject((float) $value)
                    ->format('Y-m-d');
            } catch (\Exception $e) {
                return null;
            }
        }

        $value = (string) $value;

        // Format dd/mm/yyyy atau dd-mm-yyyy
        if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/', $value, $m)) {
            return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
        }

        // Format yyyy-mm-dd
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return $value;
        }

        try {
            return \Carbon\Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
}
