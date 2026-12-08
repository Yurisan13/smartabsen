<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\ClassModel;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Student::with('class');

        // Search
        if ($request->search) {
            $query->search($request->search);
        }

        // Filter by class
        if ($request->class_id) {
            $query->byClass($request->class_id);
        }

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filter by face registration
        if ($request->face_registered === 'yes') {
            $query->hasFaceDescriptor();
        } elseif ($request->face_registered === 'no') {
            $query->whereNull('face_descriptor');
        }

        $students = $query->latest()->paginate(20);
        $classes = ClassModel::active()->orderBy('name')->get();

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
            'nisn' => 'required|string|size:10|unique:students,nisn',
            'name' => 'required|string|max:255',
            'class_id' => 'required|exists:classes,id',
            'gender' => 'required|in:L,P',
            'birth_date' => 'required|date',
            'parent_phone' => 'nullable|string|max:20',
            'student_phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $class = ClassModel::find($validated['class_id']);
        $validated['major'] = $class->major;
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
        $student->load(['class', 'attendances' => function($q) {
            $q->latest()->take(30);
        }]);
        $attendanceStats = $student->getAttendanceStats();
        
        return view('admin.students.show', compact('student', 'attendanceStats'));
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
            'nisn' => 'required|string|size:10|unique:students,nisn,' . $student->nisn . ',nisn',
            'name' => 'required|string|max:255',
            'class_id' => 'required|exists:classes,id',
            'gender' => 'required|in:L,P',
            'birth_date' => 'required|date',
            'parent_phone' => 'nullable|string|max:20',
            'student_phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $class = ClassModel::find($validated['class_id']);
        $validated['major'] = $class->major;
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
        // Delete face photo if exists
        if ($student->face_photo) {
            Storage::delete($student->face_photo);
        }

        $student->delete();

        return redirect()->route('admin.students.index')
            ->with('success', 'Siswa berhasil dihapus');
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
            'face_descriptor' => 'required|array|size:128',
            'face_descriptor.*' => 'numeric',
            'face_photo' => 'nullable|string', // Base64 image
        ]);

        $student->face_descriptor = $validated['face_descriptor'];

        // Save face photo
        if ($request->face_photo) {
            $photoPath = 'public/faces/students/' . $student->nisn . '.jpg';
            $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $request->face_photo));
            Storage::put($photoPath, $imageData);
            $student->face_photo = $photoPath;
        }

        $student->save();

        return response()->json([
            'success' => true,
            'message' => 'Data wajah berhasil disimpan'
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
