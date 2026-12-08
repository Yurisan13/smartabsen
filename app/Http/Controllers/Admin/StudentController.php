<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\ClassModel;
use App\Imports\StudentImport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Student::with('class');

        if ($request->search) {
            $query->search($request->search);
        }
        if ($request->class_id) {
            $query->byClass($request->class_id);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->face_registered === 'yes') {
            $query->hasFaceDescriptor();
        } elseif ($request->face_registered === 'no') {
            $query->whereNull('face_descriptor');
        }

        $students = $query->latest()->paginate(20);
        $classes  = ClassModel::active()->orderBy('name')->get();

        return view('admin.students.index', compact('students', 'classes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = ClassModel::active()->orderBy('name')->get();
        return view('admin.students.create', compact('classes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nisn'         => 'required|string|size:10|unique:students,nisn',
            'name'         => 'required|string|max:255',
            'class_id'     => 'required|exists:classes,id',
            'gender'       => 'required|in:L,P',
            'birth_date'   => 'required|date',
            'parent_phone' => 'nullable|string|max:20',
            'student_phone'=> 'nullable|string|max:20',
            'address'      => 'nullable|string',
            'status'       => 'required|in:active,inactive',
        ]);

        $class = ClassModel::find($validated['class_id']);
        $validated['major']         = $class->major;
        $validated['academic_year'] = $class->academic_year;

        Student::create($validated);

        return redirect()->route('admin.students.index')
            ->with('success', 'Siswa berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        $student->load(['class', 'attendances' => function ($q) {
            $q->latest()->take(30);
        }]);
        $attendanceStats = $student->getAttendanceStats();
        $gradeThisMonth  = $student->getAttendanceGrade(now()->month, now()->year);
        $yearlyGrades    = $student->getYearlyGrades(now()->year);

        return view('admin.students.show', compact('student', 'attendanceStats', 'gradeThisMonth', 'yearlyGrades'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $classes = ClassModel::active()->orderBy('name')->get();
        return view('admin.students.edit', compact('student', 'classes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'nisn'         => 'required|string|size:10|unique:students,nisn,' . $student->nisn . ',nisn',
            'name'         => 'required|string|max:255',
            'class_id'     => 'required|exists:classes,id',
            'gender'       => 'required|in:L,P',
            'birth_date'   => 'required|date',
            'parent_phone' => 'nullable|string|max:20',
            'student_phone'=> 'nullable|string|max:20',
            'address'      => 'nullable|string',
            'status'       => 'required|in:active,inactive',
        ]);

        $class = ClassModel::find($validated['class_id']);
        $validated['major']         = $class->major;
        $validated['academic_year'] = $class->academic_year;

        $student->update($validated);

        return redirect()->route('admin.students.index')
            ->with('success', 'Data siswa berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        DB::transaction(function () use ($student) {
            $student->attendances()->delete();
            $student->permissionRequests()->delete();

            if ($student->face_photo) {
                Storage::delete($student->face_photo);
            }

            $student->delete();
        });

        return redirect()->route('admin.students.index')
            ->with('success', 'Siswa berhasil dihapus');
    }

    /**
     * Import student data from Excel file.
     */
    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ], [
            'file.required' => 'Pilih file Excel terlebih dahulu.',
            'file.mimes'    => 'Format file harus .xlsx, .xls, atau .csv.',
            'file.max'      => 'Ukuran file maksimal 5 MB.',
        ]);

        try {
            $importer = new StudentImport();
            Excel::import($importer, $request->file('file'));

            $imported = $importer->importedCount;
            $skipped  = $importer->skippedCount + count($importer->failures());

            $msg = "Import selesai! {$imported} data berhasil diproses.";
            if ($skipped > 0) {
                $msg .= " {$skipped} baris dilewati.";
            }

            return redirect()->route('admin.students.index')->with('success', $msg);

        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $errors = collect($e->failures())
                ->map(fn ($f) => 'Baris ' . $f->row() . ': ' . implode(', ', $f->errors()))
                ->join(' | ');
            return redirect()->route('admin.students.index')->with('error', 'Import gagal: ' . $errors);

        } catch (\Exception $e) {
            \Log::error('StudentImport error: ' . $e->getMessage());
            return redirect()->route('admin.students.index')->with('error', 'Terjadi kesalahan saat import: ' . $e->getMessage());
        }
    }

    /**
     * Download Excel template for student import.
     * Single sheet — kolom kelas dikosongkan, diisi admin secara manual.
     */
    public function downloadTemplate()
    {
        $settings   = \App\Models\SchoolSetting::getSettings();
        $schoolName = $settings->school_name ?? 'SmartAbsen School';

        // Warna tema
        $colorPrimary   = '0F766E'; // teal-700
        $colorSecondary = '134E4A'; // teal-900
        $colorAccent    = 'CCFBF1'; // teal-100
        $colorGray      = 'F8FAFC'; // slate-50
        $colorText      = '1E293B'; // slate-800
        $colorBorder    = 'CBD5E1'; // slate-300

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Import Siswa');

        // ── BARIS 1: Branding SmartAbsen ────────────────────────────────────────
        $sheet->mergeCells('A1:I1');
        $sheet->setCellValue('A1', '⚡ SmartAbsen — Sistem Absensi Digital');
        $sheet->getStyle('A1')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $colorSecondary]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(30);

        // ── BARIS 2: Nama Sekolah ────────────────────────────────────────────────
        $sheet->mergeCells('A2:I2');
        $sheet->setCellValue('A2', $schoolName);
        $sheet->getStyle('A2')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 11, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $colorPrimary]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(22);

        // ── BARIS 3: Judul & tanggal ─────────────────────────────────────────────
        $sheet->mergeCells('A3:I3');
        $sheet->setCellValue('A3', 'Template Import Data Siswa — ' . now()->locale('id')->isoFormat('D MMMM Y'));
        $sheet->getStyle('A3')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 10, 'color' => ['rgb' => $colorSecondary]],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $colorAccent]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders'   => ['bottom' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => $colorPrimary]]],
        ]);
        $sheet->getRowDimension(3)->setRowHeight(20);

        // ── BARIS 4: Petunjuk ────────────────────────────────────────────────────
        $sheet->mergeCells('A4:I4');
        $sheet->setCellValue('A4', 'Isi data mulai baris 6. Jangan ubah nama kolom baris 5. Kolom nisn, nama, kelas, dan jenis_kelamin wajib diisi.');
        $sheet->getStyle('A4')->applyFromArray([
            'font'      => ['italic' => true, 'size' => 9, 'color' => ['rgb' => '64748B']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $colorGray]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders'   => ['bottom' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => $colorBorder]]],
        ]);
        $sheet->getRowDimension(4)->setRowHeight(16);

        // ── BARIS 5: Header kolom ────────────────────────────────────────────────
        $headers = ['nisn', 'nama', 'kelas', 'jenis_kelamin', 'tanggal_lahir', 'no_hp_orang_tua', 'no_hp_siswa', 'alamat', 'status'];
        $cols    = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I'];
        foreach ($cols as $i => $col) {
            $sheet->setCellValue($col . '5', $headers[$i]);
        }
        $sheet->getStyle('A5:I5')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $colorPrimary]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => $colorPrimary]]],
        ]);
        $sheet->getRowDimension(5)->setRowHeight(20);

        // ── BARIS 6-7: Contoh data (italic, abu-abu, kelas dikosongkan) ──────────
        $examples = [
            6 => ['1234567890', 'Budi Santoso', 'X IPA 1', 'L', '2008-05-15', '08123456789', '08198765432', 'Jl. Mawar No. 1',  'active'],
            7 => ['0987654321', 'Siti Rahayu',  'X IPA 2', 'P', '2008-09-20', '08211122333', '',            'Jl. Melati No. 5', 'active'],
        ];
        foreach ($examples as $rowNum => $row) {
            $sheet->fromArray($row, null, 'A' . $rowNum);
            $sheet->getStyle("A{$rowNum}:I{$rowNum}")->applyFromArray([
                'font'    => ['italic' => true, 'size' => 9, 'color' => ['rgb' => '94A3B8']],
                'fill'    => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F0FDFA']],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => $colorBorder]]],
            ]);
            $sheet->getRowDimension($rowNum)->setRowHeight(18);
        }

        // ── BARIS 8-57: 50 baris input kosong — kolom kelas dikosongkan ──────────
        for ($r = 8; $r <= 57; $r++) {
            $bgColor = $r % 2 === 0 ? $colorGray : 'FFFFFF';
            $sheet->getStyle("A{$r}:I{$r}")->applyFromArray([
                'fill'    => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bgColor]],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => $colorBorder]]],
                'font'    => ['size' => 10, 'color' => ['rgb' => $colorText]],
            ]);
            $sheet->getRowDimension($r)->setRowHeight(18);
        }

        // ── Lebar kolom ──────────────────────────────────────────────────────────
        $sheet->getColumnDimension('A')->setWidth(14); // nisn
        $sheet->getColumnDimension('B')->setWidth(28); // nama
        $sheet->getColumnDimension('C')->setWidth(14); // kelas
        $sheet->getColumnDimension('D')->setWidth(16); // jenis_kelamin
        $sheet->getColumnDimension('E')->setWidth(16); // tanggal_lahir
        $sheet->getColumnDimension('F')->setWidth(18); // no_hp_orang_tua
        $sheet->getColumnDimension('G')->setWidth(16); // no_hp_siswa
        $sheet->getColumnDimension('H')->setWidth(30); // alamat
        $sheet->getColumnDimension('I')->setWidth(10); // status

        // ── Sheet Keterangan ─────────────────────────────────────────────────────
        $noteSheet = $spreadsheet->createSheet();
        $noteSheet->setTitle('Keterangan');

        $noteSheet->mergeCells('A1:D1');
        $noteSheet->setCellValue('A1', '⚡ SmartAbsen — Panduan Pengisian Template');
        $noteSheet->getStyle('A1')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 12],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $colorSecondary]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $noteSheet->getRowDimension(1)->setRowHeight(26);

        $noteSheet->mergeCells('A2:D2');
        $noteSheet->setCellValue('A2', $schoolName);
        $noteSheet->getStyle('A2')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $colorPrimary]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $noteSheet->getRowDimension(2)->setRowHeight(20);
        $noteSheet->getRowDimension(3)->setRowHeight(8);

        $noteSheet->fromArray(['Kolom', 'Keterangan', 'Contoh', 'Wajib?'], null, 'A4');
        $noteSheet->getStyle('A4:D4')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $colorPrimary]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => $colorPrimary]]],
        ]);

        $notes = [
            ['nisn',            'Nomor Induk Siswa Nasional — tepat 10 digit angka',              '1234567890',      'YA ✓'],
            ['nama',            'Nama lengkap siswa',                                              'Budi Santoso',    'YA ✓'],
            ['kelas',           'Nama kelas sesuai data di sistem (isi manual oleh admin)',        'X IPA 1',         'YA ✓'],
            ['jenis_kelamin',   'L = Laki-laki  |  P = Perempuan',                                'L',               'YA ✓'],
            ['tanggal_lahir',   'Format: YYYY-MM-DD atau DD/MM/YYYY',                              '2008-05-15',      'Tidak'],
            ['no_hp_orang_tua', 'Nomor HP orang tua siswa',                                        '08123456789',     'Tidak'],
            ['no_hp_siswa',     'Nomor HP siswa (jika ada)',                                        '08198765432',     'Tidak'],
            ['alamat',          'Alamat lengkap siswa',                                            'Jl. Mawar No. 1', 'Tidak'],
            ['status',          'active = Aktif  |  inactive = Tidak Aktif  (default: active)',    'active',          'Tidak'],
        ];

        foreach ($notes as $i => $row) {
            $r = $i + 5;
            $noteSheet->fromArray($row, null, 'A' . $r);
            $bgColor = $i % 2 === 0 ? 'F0FDFA' : 'FFFFFF';
            $noteSheet->getStyle("A{$r}:D{$r}")->applyFromArray([
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bgColor]],
                'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => $colorBorder]]],
                'font'      => ['size' => 10],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            ]);
            if ($i < 4) {
                $noteSheet->getStyle("D{$r}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => '0F766E']],
                ]);
            }
            $noteSheet->getRowDimension($r)->setRowHeight(20);
        }

        // Catatan peringatan
        $noteSheet->mergeCells('A14:D14');
        $noteSheet->setCellValue('A14', '⚠ Isi kolom "kelas" sesuai nama kelas yang terdaftar di sistem. Hapus baris contoh (baris 6-7) sebelum import.');
        $noteSheet->getStyle('A14')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => '92400E'], 'size' => 10],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEF3C7']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'wrapText' => true],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => 'F59E0B']]],
        ]);
        $noteSheet->getRowDimension(14)->setRowHeight(30);
        $noteSheet->getColumnDimension('A')->setWidth(18);
        $noteSheet->getColumnDimension('B')->setWidth(50);
        $noteSheet->getColumnDimension('C')->setWidth(20);
        $noteSheet->getColumnDimension('D')->setWidth(10);

        // ── Aktifkan sheet pertama & stream ──────────────────────────────────────
        $spreadsheet->setActiveSheetIndex(0);
        $filename = 'template-import-siswa-' . now()->format('Ymd') . '.xlsx';
        $writer   = new Xlsx($spreadsheet);

        return response()->streamDownload(
            function () use ($writer) { $writer->save('php://output'); },
            $filename,
            [
                'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Cache-Control'       => 'max-age=0',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]
        );
    }

    /**
     * Show face registration form.
     */
    public function faceRegistration(Student $student)
    {
        return view('admin.students.face-registration', compact('student'));
    }

    /**
     * Store face descriptor.
     */
    public function storeFace(Request $request, Student $student)
    {
        $validated = $request->validate([
            'face_descriptor'   => 'required|array|size:128',
            'face_descriptor.*' => 'numeric',
            'face_photo'        => 'nullable|string',
        ]);

        $student->face_descriptor = $validated['face_descriptor'];

        if ($request->face_photo) {
            $photoPath = 'public/faces/students/' . $student->nisn . '.jpg';
            $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $request->face_photo));
            Storage::put($photoPath, $imageData);
            $student->face_photo = $photoPath;
        }

        $student->save();

        return response()->json([
            'success' => true,
            'message' => 'Data wajah berhasil disimpan',
        ]);
    }

    /**
     * Delete face descriptor.
     */
    public function deleteFace(Student $student)
    {
        $student->face_descriptor = null;

        if ($student->face_photo) {
            Storage::delete($student->face_photo);
            $student->face_photo = null;
        }

        $student->save();

        return redirect()->back()
            ->with('success', 'Data wajah berhasil dihapus');
    }
}
