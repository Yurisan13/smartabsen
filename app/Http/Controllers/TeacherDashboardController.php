<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\ClassModel;
use App\Models\TeacherAttendance;
use App\Models\TeacherPermissionRequest;
use App\Models\PermissionRequest;
use App\Models\SchoolSetting;
use App\Imports\StudentImport;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class TeacherDashboardController extends Controller
{
    /**
     * Show teacher dashboard login (input NIP).
     */
    public function login()
    {
        $settings = SchoolSetting::getSettings();
        return view('teacher.login', compact('settings'));
    }

    /**
     * Verify NIP and redirect to dashboard.
     */
    public function verify(Request $request)
    {
        $request->validate([
            'nip' => 'required|string|max:20',
        ]);

        $teacher = Teacher::where('nip', $request->nip)
            ->where('status', 'active')
            ->first();

        if (!$teacher) {
            return back()
                ->withInput()
                ->withErrors(['nip' => 'NIP tidak ditemukan atau guru tidak aktif']);
        }

        return redirect()->route('teacher.dashboard', ['id' => $teacher->id]);
    }

    /**
     * Show teacher dashboard.
     */
    public function dashboard(Request $request, $id)
    {
        $teacher = Teacher::where('nip', $id)
            ->where('status', 'active')
            ->with('homeroomClass')
            ->firstOrFail();

        $settings = SchoolSetting::getSettings();

        // Today's attendance
        $todayAttendance = TeacherAttendance::where('teacher_id', $teacher->id)
            ->where('date', today())
            ->first();

        // Recent attendances (last 30 days)
        $recentAttendances = TeacherAttendance::where('teacher_id', $teacher->id)
            ->where('date', '>=', now()->subDays(30))
            ->orderBy('date', 'desc')
            ->get();

        // Attendance statistics this month
        $statsThisMonth = [
            'hadir'    => TeacherAttendance::where('teacher_id', $teacher->id)->whereMonth('date', now()->month)->whereYear('date', now()->year)->where('status', 'hadir')->count(),
            'terlambat'=> TeacherAttendance::where('teacher_id', $teacher->id)->whereMonth('date', now()->month)->whereYear('date', now()->year)->where('status', 'terlambat')->count(),
            'izin'     => TeacherAttendance::where('teacher_id', $teacher->id)->whereMonth('date', now()->month)->whereYear('date', now()->year)->where('status', 'izin')->count(),
            'sakit'    => TeacherAttendance::where('teacher_id', $teacher->id)->whereMonth('date', now()->month)->whereYear('date', now()->year)->where('status', 'sakit')->count(),
            'alpha'    => TeacherAttendance::where('teacher_id', $teacher->id)->whereMonth('date', now()->month)->whereYear('date', now()->year)->where('status', 'alpha')->count(),
        ];

        $approvedPermissions = TeacherPermissionRequest::where('teacher_id', $teacher->id)
            ->where('status', 'approved')
            ->where(function ($q) {
                $q->whereMonth('start_date', now()->month)->whereYear('start_date', now()->year)
                  ->orWhere(function ($q2) {
                      $q2->whereMonth('end_date', now()->month)->whereYear('end_date', now()->year);
                  });
            })->get();

        foreach ($approvedPermissions as $perm) {
            $start = Carbon::parse($perm->start_date);
            $end   = Carbon::parse($perm->end_date);
            for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
                if ($d->month === now()->month && $d->year === now()->year) {
                    $exists = TeacherAttendance::where('teacher_id', $teacher->id)
                        ->where('date', $d->format('Y-m-d'))
                        ->whereIn('status', ['izin', 'sakit'])
                        ->exists();
                    if (!$exists) {
                        $statsThisMonth[$perm->type]++;
                    }
                }
            }
        }

        $schoolDaysThisMonth = $this->getSchoolDaysInMonth(now()->month, now()->year);
        $attendanceRate = $schoolDaysThisMonth > 0
            ? round((($statsThisMonth['hadir'] + $statsThisMonth['terlambat']) / $schoolDaysThisMonth) * 100, 1)
            : 0;

        $pendingRequests = TeacherPermissionRequest::where('teacher_id', $teacher->id)
            ->where('status', 'pending')->latest()->get();

        $recentRequests = TeacherPermissionRequest::where('teacher_id', $teacher->id)
            ->latest()->take(5)->get();

        // ── Homeroom (Wali Kelas) Data ──────────────────────────────────────
        $homeroomClass      = $teacher->homeroomClass;
        $homeroomStudents   = null;
        $pendingStudentPerms = null;

        if ($homeroomClass) {
            $homeroomStudents = Student::where('class_id', $homeroomClass->id)
                ->orderBy('name')
                ->get();

            // Pengajuan izin siswa di kelas ini yang masih pending
            $studentNisns = $homeroomStudents->pluck('nisn');
            $pendingStudentPerms = PermissionRequest::whereIn('nisn', $studentNisns)
                ->where('status', 'pending')
                ->with('student')
                ->latest()
                ->get();
        }

        $activeClasses = $homeroomClass
            ? ClassModel::where('id_kelas', $homeroomClass->id_kelas)->get()
            : collect();

        return view('teacher.dashboard', compact(
            'teacher',
            'settings',
            'todayAttendance',
            'recentAttendances',
            'statsThisMonth',
            'attendanceRate',
            'pendingRequests',
            'recentRequests',
            'homeroomClass',
            'homeroomStudents',
            'pendingStudentPerms'
        ));
    }

    // ──────────────────────────────────────────────────────────────────────────
    // Homeroom Teacher: Student Management
    // ──────────────────────────────────────────────────────────────────────────

    /**
     * Tambah siswa satu per satu ke kelas yang diampu.
     */
    public function storeStudent(Request $request, $id)
    {
        $teacher = $this->getActiveHomeroomTeacher($id);

        $validated = $request->validate([
            'nisn'         => 'required|string|size:10|unique:students,nisn',
            'name'         => 'required|string|max:255',
            'gender'       => 'required|in:L,P',
            'birth_date'   => 'nullable|date',
            'parent_phone' => 'nullable|string|max:20',
            'student_phone'=> 'nullable|string|max:20',
            'address'      => 'nullable|string|max:500',
        ], [
            'nisn.required' => 'NISN wajib diisi.',
            'nisn.size'     => 'NISN harus tepat 10 digit.',
            'nisn.unique'   => 'NISN sudah terdaftar.',
            'name.required' => 'Nama siswa wajib diisi.',
            'gender.required'=> 'Jenis kelamin wajib dipilih.',
        ]);

        $class = $teacher->homeroomClass;

        Student::create([
            'nisn'          => $validated['nisn'],
            'name'          => $validated['name'],
            'class_id'      => $class->id,
            'major'         => $class->major,
            'academic_year' => $class->academic_year,
            'gender'        => $validated['gender'],
            'birth_date'    => $validated['birth_date'] ?? null,
            'parent_phone'  => $validated['parent_phone'] ?? null,
            'student_phone' => $validated['student_phone'] ?? null,
            'address'       => $validated['address'] ?? null,
            'status'        => 'active',
        ]);

        return redirect()->route('teacher.dashboard', ['id' => $id])
            ->with('success_tab', 'siswa')
            ->with('success', "Siswa {$validated['name']} berhasil ditambahkan ke kelas {$class->name}.");
    }

    /**
     * Import siswa dari file Excel.
     */
    public function importStudents(Request $request, $id)
    {
        $teacher = $this->getActiveHomeroomTeacher($id);

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:5120',
        ], [
            'file.required' => 'File Excel wajib diunggah.',
            'file.mimes'    => 'File harus berformat Excel (.xlsx atau .xls).',
            'file.max'      => 'Ukuran file maksimal 5MB.',
        ]);

        $import = new StudentImport();
        Excel::import($import, $request->file('file'));

        $imported = $import->importedCount;
        $skipped  = $import->skippedCount;

        return redirect()->route('teacher.dashboard', ['id' => $id])
            ->with('success_tab', 'siswa')
            ->with('success', "Import selesai: {$imported} siswa berhasil, {$skipped} baris dilewati.");
    }

    /**
     * Download template Excel untuk import siswa.
     */
    public function downloadTemplate($id)
    {
        // Pastikan guru adalah wali kelas
        $teacher = Teacher::findOrFail($id);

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

    // ──────────────────────────────────────────────────────────────────────────
    // Homeroom Teacher: Student Permission Approval
    // ──────────────────────────────────────────────────────────────────────────

    /**
     * Setujui pengajuan izin siswa.
     */
    public function approveStudentPermission(Request $request, $id, $permId)
    {
        $teacher = $this->getActiveHomeroomTeacher($id);

        $perm = $this->findPermissionInClass($permId, $teacher->homeroomClass->id);

        $perm->update([
            'status'      => 'approved',
            'approved_by' => null, // teacher bukan user, simpan catatan di rejection_reason
            'rejection_reason' => null,
        ]);

        // Tandai dengan note bahwa disetujui oleh wali kelas
        $perm->update(['rejection_reason' => null]);

        return redirect()->route('teacher.dashboard', ['id' => $id])
            ->with('success_tab', 'izin')
            ->with('success', "Izin siswa {$perm->student->name} berhasil disetujui.");
    }

    /**
     * Tolak pengajuan izin siswa.
     */
    public function rejectStudentPermission(Request $request, $id, $permId)
    {
        $teacher = $this->getActiveHomeroomTeacher($id);

        $request->validate([
            'rejection_reason' => 'required|string|max:300',
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $perm = $this->findPermissionInClass($permId, $teacher->homeroomClass->id);

        $perm->update([
            'status'           => 'rejected',
            'approved_by'      => null,
            'rejection_reason' => $request->rejection_reason,
        ]);

        return redirect()->route('teacher.dashboard', ['id' => $id])
            ->with('success_tab', 'izin')
            ->with('success', "Izin siswa {$perm->student->name} ditolak.");
    }

    // ──────────────────────────────────────────────────────────────────────────
    // Teacher Self: Permission Requests
    // ──────────────────────────────────────────────────────────────────────────

    /**
     * Show form to create permission request.
     */
    public function createPermission($id)
    {
        $teacher  = Teacher::where('nip', $id)->where('status', 'active')->firstOrFail();
        $settings = SchoolSetting::getSettings();
        return view('teacher.permission-create', compact('teacher', 'settings'));
    }

    /**
     * Store permission request.
     */
    public function storePermission(Request $request, $id)
    {
        $teacher = Teacher::where('nip', $id)->where('status', 'active')->firstOrFail();

        $validated = $request->validate([
            'type'       => 'required|in:izin,sakit',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'reason'     => 'required|string|max:500',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('permissions', 'public');
        }

        TeacherPermissionRequest::create([
            'teacher_id' => $teacher->id,
            'type'       => $validated['type'],
            'start_date' => $validated['start_date'],
            'end_date'   => $validated['end_date'],
            'reason'     => $validated['reason'],
            'attachment' => $attachmentPath,
            'status'     => 'pending',
        ]);

        return redirect()->route('teacher.dashboard', ['id' => $teacher->id])
            ->with('success', 'Permohonan izin berhasil diajukan. Silakan tunggu persetujuan dari admin.');
    }

    // ──────────────────────────────────────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────────────────────────────────────

    /**
     * Get active teacher who has a homeroom class (wali kelas).
     */
    private function getActiveHomeroomTeacher($id): Teacher
    {
        $teacher = Teacher::where('nip', $id)
            ->where('status', 'active')
            ->with('homeroomClass')
            ->firstOrFail();

        if (!$teacher->homeroomClass) {
            abort(403, 'Anda bukan wali kelas.');
        }

        return $teacher;
    }

    /**
     * Find a permission request that belongs to a student in the given class.
     */
    private function findPermissionInClass(int $permId, int $classId): PermissionRequest
    {
        $studentNisns = Student::where('class_id', $classId)->pluck('nisn');

        $perm = PermissionRequest::whereIn('nisn', $studentNisns)
            ->where('id_izin', $permId)
            ->with('student')
            ->firstOrFail();

        return $perm;
    }

    /**
     * Get school days in a month (excluding weekends).
     */
    private function getSchoolDaysInMonth($month, $year)
    {
        $date       = Carbon::create($year, $month, 1);
        $daysInMonth = $date->daysInMonth;
        $schoolDays = 0;

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $currentDate = Carbon::create($year, $month, $day);
            if (!$currentDate->isWeekend()) {
                $schoolDays++;
            }
        }

        return $schoolDays;
    }
}
