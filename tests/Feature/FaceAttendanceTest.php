<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\ClassModel;
use App\Models\SchoolSetting;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\TeacherAttendance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaceAttendanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('services.fonnte.token', null);
        config()->set('services.whatsapp.api_key', null);

        SchoolSetting::create([
            'school_name' => 'SmartAbsen Test School',
            'latitude' => -6.175392,
            'longitude' => 106.827153,
            'geofence_radius' => 100,
            'student_check_in_times' => $this->todayTimes('00:00'),
            'student_check_out_times' => $this->todayTimes('00:00'),
            'teacher_check_in_times' => $this->todayTimes('00:00'),
            'teacher_check_out_times' => $this->todayTimes('00:00'),
            'student_tolerance_minutes' => 15,
            'teacher_tolerance_minutes' => 15,
            'attendance_enabled' => true,
        ]);
    }

    public function test_student_face_check_in_creates_attendance(): void
    {
        $class = $this->createClassModel();
        $student = $this->createStudent($class->id, $this->descriptor());

        $response = $this->postJson(route('attendance.student.verify-face'), [
            'nisn' => $student->nisn,
            'face_descriptor' => $this->descriptor(),
            'type' => 'check_in',
        ]);

        $response->assertOk()->assertJson(['success' => true]);
        $this->assertDatabaseHas('attendances', [
            'nisn' => $student->nisn,
            'date' => today()->toDateString(),
            'method' => 'face_scan',
        ]);
    }

    public function test_student_face_check_out_updates_existing_attendance(): void
    {
        $class = $this->createClassModel();
        $student = $this->createStudent($class->id, $this->descriptor());
        Attendance::create([
            'nisn' => $student->nisn,
            'date' => today(),
            'check_in' => '07:00:00',
            'status' => 'hadir',
            'method' => 'face_scan',
        ]);

        $response = $this->postJson(route('attendance.student.verify-face'), [
            'nisn' => $student->nisn,
            'face_descriptor' => $this->descriptor(),
            'type' => 'check_out',
        ]);

        $response->assertOk()->assertJson(['success' => true]);
        $this->assertNotNull(Attendance::where('nisn', $student->nisn)->whereDate('date', today())->first()->check_out);
    }

    public function test_teacher_face_check_in_creates_attendance(): void
    {
        $teacher = $this->createTeacher($this->descriptor());

        $response = $this->postJson(route('attendance.teacher.verify-face'), [
            'teacher_id' => $teacher->id,
            'face_descriptor' => $this->descriptor(),
            'type' => 'check_in',
        ]);

        $response->assertOk()->assertJson(['success' => true]);
        $this->assertDatabaseHas('teacher_attendances', [
            'teacher_id' => $teacher->id,
            'date' => today()->toDateString(),
            'method' => 'face_scan',
        ]);
    }

    public function test_teacher_face_check_out_updates_existing_attendance(): void
    {
        $teacher = $this->createTeacher($this->descriptor());
        TeacherAttendance::create([
            'teacher_id' => $teacher->id,
            'date' => today(),
            'check_in' => '07:00:00',
            'status' => 'hadir',
            'method' => 'face_scan',
        ]);

        $response = $this->postJson(route('attendance.teacher.verify-face'), [
            'teacher_id' => $teacher->id,
            'face_descriptor' => $this->descriptor(),
            'type' => 'check_out',
        ]);

        $response->assertOk()->assertJson(['success' => true]);
        $this->assertNotNull(TeacherAttendance::where('teacher_id', $teacher->id)->whereDate('date', today())->first()->check_out);
    }

    public function test_invalid_descriptor_is_rejected(): void
    {
        $class = $this->createClassModel();
        $student = $this->createStudent($class->id, $this->descriptor());

        $response = $this->postJson(route('attendance.student.verify-face'), [
            'nisn' => $student->nisn,
            'face_descriptor' => [0.1, 0.2],
            'type' => 'check_in',
        ]);

        $response->assertStatus(422);
    }

    public function test_unmatched_face_is_rejected(): void
    {
        $class = $this->createClassModel();
        $student = $this->createStudent($class->id, $this->descriptor(0.0));

        $response = $this->postJson(route('attendance.student.verify-face'), [
            'nisn' => $student->nisn,
            'face_descriptor' => $this->descriptor(1.0),
            'type' => 'check_in',
        ]);

        $response->assertStatus(400)->assertJson(['success' => false]);
        $this->assertDatabaseMissing('attendances', ['nisn' => $student->nisn]);
    }

    private function descriptor(float $value = 0.1): array
    {
        return array_fill(0, 128, $value);
    }

    private function todayTimes(string $time): array
    {
        $times = [
            'monday' => null,
            'tuesday' => null,
            'wednesday' => null,
            'thursday' => null,
            'friday' => null,
            'saturday' => null,
            'sunday' => null,
        ];

        $times[strtolower(now()->locale('en')->dayName)] = $time;

        return $times;
    }

    private function createClassModel(): ClassModel
    {
        return ClassModel::create([
            'name' => 'X IPA 1',
            'grade' => 'X',
            'major' => 'IPA',
            'academic_year' => '2025/2026',
            'status' => 'active',
        ]);
    }

    private function createStudent(int $classId, array $descriptor): Student
    {
        return Student::create([
            'nisn' => '1234567890',
            'name' => 'Siswa Test',
            'class_id' => $classId,
            'major' => 'IPA',
            'academic_year' => '2025/2026',
            'face_descriptor' => $descriptor,
            'birth_date' => '2008-01-01',
            'gender' => 'L',
            'status' => 'active',
        ]);
    }

    private function createTeacher(array $descriptor): Teacher
    {
        return Teacher::create([
            'nip' => '1987654321',
            'name' => 'Guru Test',
            'email' => 'guru.test@example.com',
            'phone' => '081234567890',
            'subject' => 'Matematika',
            'employee_type' => 'pns',
            'face_descriptor' => $descriptor,
            'birth_date' => '1980-01-01',
            'gender' => 'L',
            'join_date' => '2010-01-01',
            'status' => 'active',
        ]);
    }
}
