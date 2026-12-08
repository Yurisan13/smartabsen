<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentAttendanceController;
use App\Http\Controllers\TeacherAttendanceController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\TeacherDashboardController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\PermissionRequestController;
use App\Http\Controllers\Admin\ReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Redirect root to attendance selection
Route::get('/', function () {
    $settings = App\Models\SchoolSetting::getSettings();
    return view('attendance.landing', compact('settings'));
})->name('attendance.index');

// Get CSRF Token for debug tools
Route::get('/csrf-token', function () {
    return response()->json(['csrf_token' => csrf_token()]);
});

// Student Attendance Routes (Public - no auth required)
Route::prefix('absensi-siswa')->name('attendance.student.')->middleware('attendance.limit')->group(function () {
    Route::get('/', [StudentAttendanceController::class, 'index'])->name('index');
    Route::get('/input-nisn', [StudentAttendanceController::class, 'inputNisn'])->name('input-nisn');
    Route::post('/verify-nisn', [StudentAttendanceController::class, 'verifyNisn'])->name('verify-nisn');
    Route::get('/face/{nisn}', [StudentAttendanceController::class, 'faceDetection'])->name('face');
    Route::post('/verify-face', [StudentAttendanceController::class, 'verifyFace'])->name('verify-face');
    Route::get('/success', [StudentAttendanceController::class, 'success'])->name('success');
});

// Teacher Attendance Routes (Public - no auth required)
Route::prefix('absensi-guru')->name('attendance.teacher.')->middleware('attendance.limit')->group(function () {
    Route::get('/', [TeacherAttendanceController::class, 'index'])->name('index');
    Route::get('/input-nip', [TeacherAttendanceController::class, 'inputNip'])->name('input-nip');
    Route::post('/verify-nip', [TeacherAttendanceController::class, 'verifyNip'])->name('verify-nip');
    Route::get('/face/{teacher}', [TeacherAttendanceController::class, 'faceDetection'])->name('face');
    Route::post('/verify-face', [TeacherAttendanceController::class, 'verifyFace'])->name('verify-face');
    Route::get('/success', [TeacherAttendanceController::class, 'success'])->name('success');
});

// Student Dashboard Routes (Public - no auth required)
Route::prefix('siswa')->name('student.')->group(function () {
    Route::get('/login', [StudentDashboardController::class, 'login'])->name('login');
    Route::post('/verify', [StudentDashboardController::class, 'verify'])->name('verify');
    Route::get('/dashboard/{nisn}', [StudentDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/permission/{nisn}/create', [StudentDashboardController::class, 'createPermission'])->name('permission.create');
    Route::post('/permission/{nisn}', [StudentDashboardController::class, 'storePermission'])->name('permission.store');
});

// Teacher Dashboard Routes (Public - no auth required)
Route::prefix('guru')->name('teacher.')->group(function () {
    Route::get('/login', [TeacherDashboardController::class, 'login'])->name('login');
    Route::post('/verify', [TeacherDashboardController::class, 'verify'])->name('verify');
    Route::get('/dashboard/{id}', [TeacherDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/permission/{id}/create', [TeacherDashboardController::class, 'createPermission'])->name('permission.create');
    Route::post('/permission/{id}', [TeacherDashboardController::class, 'storePermission'])->name('permission.store');

    // Homeroom Teacher (Wali Kelas) Routes
    Route::post('/{id}/students', [TeacherDashboardController::class, 'storeStudent'])->name('homeroom.student.store');
    Route::post('/{id}/students/import', [TeacherDashboardController::class, 'importStudents'])->name('homeroom.student.import');
    Route::get('/{id}/students/template', [TeacherDashboardController::class, 'downloadTemplate'])->name('homeroom.student.template');
    Route::post('/{id}/permissions/{permId}/approve', [TeacherDashboardController::class, 'approveStudentPermission'])->name('homeroom.permission.approve');
    Route::post('/{id}/permissions/{permId}/reject', [TeacherDashboardController::class, 'rejectStudentPermission'])->name('homeroom.permission.reject');
});


// Admin Routes (requires auth and role:admin,operator)
Route::middleware(['auth', 'role:admin,operator'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Settings
    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    
    // Classes
    Route::resource('classes', ClassController::class);
    
    // Students
    Route::post('/students/import-excel', [StudentController::class, 'importExcel'])->name('students.import-excel');
    Route::get('/students/template-excel', [StudentController::class, 'downloadTemplate'])->name('students.template-excel');
    Route::resource('students', StudentController::class);
    Route::get('/students/{student}/face-registration', [StudentController::class, 'faceRegistration'])->name('students.face-registration');
    Route::post('/students/{student}/face', [StudentController::class, 'storeFace'])->name('students.store-face');
    Route::delete('/students/{student}/face', [StudentController::class, 'deleteFace'])->name('students.delete-face');
    
    // Teachers
    Route::resource('teachers', TeacherController::class);
    Route::get('/teachers/{teacher}/face-registration', [TeacherController::class, 'faceRegistration'])->name('teachers.face-registration');
    Route::post('/teachers/{teacher}/face', [TeacherController::class, 'storeFace'])->name('teachers.store-face');
    Route::delete('/teachers/{teacher}/face', [TeacherController::class, 'deleteFace'])->name('teachers.delete-face');
    
    // Permission Requests
    Route::get('/permissions', [PermissionRequestController::class, 'index'])->name('permissions.index');
    Route::get('/permissions/{id}', [PermissionRequestController::class, 'show'])->name('permissions.show');
    Route::post('/permissions/{id}/approve', [PermissionRequestController::class, 'approve'])->name('permissions.approve');
    Route::post('/permissions/{id}/reject', [PermissionRequestController::class, 'reject'])->name('permissions.reject');
    Route::delete('/permissions/{id}', [PermissionRequestController::class, 'destroy'])->name('permissions.destroy');
    
    // Reports
    Route::get('/reports/student', [ReportController::class, 'studentIndex'])->name('reports.student');
    Route::get('/reports/student/export-excel', [ReportController::class, 'studentExportExcel'])->name('reports.student.excel');
    Route::get('/reports/student/export-pdf', [ReportController::class, 'studentExportPdf'])->name('reports.student.pdf');
    Route::get('/reports/teacher', [ReportController::class, 'teacherIndex'])->name('reports.teacher');
    Route::get('/reports/teacher/export-excel', [ReportController::class, 'teacherExportExcel'])->name('reports.teacher.excel');
    Route::get('/reports/teacher/export-pdf', [ReportController::class, 'teacherExportPdf'])->name('reports.teacher.pdf');
});

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
