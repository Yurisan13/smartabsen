<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teacher;
use Illuminate\Support\Facades\Storage;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Teacher::query();

        // Search
        if ($request->search) {
            $query->search($request->search);
        }

        // Filter by employee type
        if ($request->employee_type) {
            $query->byEmployeeType($request->employee_type);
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

        $teachers = $query->latest()->paginate(20);

        return view('admin.teachers.index', compact('teachers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.teachers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'required|string|max:20|unique:teachers,nip',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:teachers,email',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'employee_type' => 'required|in:pns,honorer,kontrak',
            'gender' => 'required|in:L,P',
            'birth_date' => 'required|date',
            'join_date' => 'required|date',
            'address' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        Teacher::create($validated);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Guru berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Teacher $teacher)
    {
        $teacher->load(['attendances' => function($q) {
            $q->latest()->take(30);
        }]);
        $attendanceStats = $teacher->getAttendanceStats();
        
        return view('admin.teachers.show', compact('teacher', 'attendanceStats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        return view('admin.teachers.edit', compact('teacher'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'nip' => 'required|string|max:20|unique:teachers,nip,' . $teacher->nip . ',nip',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:teachers,email,' . $teacher->nip . ',nip',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'employee_type' => 'required|in:pns,honorer,kontrak',
            'gender' => 'required|in:L,P',
            'birth_date' => 'required|date',
            'join_date' => 'required|date',
            'address' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $teacher->update($validated);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Data guru berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
        // Delete face photo if exists
        if ($teacher->face_photo) {
            Storage::delete($teacher->face_photo);
        }

        $teacher->delete();

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Guru berhasil dihapus');
    }

    /**
     * Show face registration form.
     */
    public function faceRegistration(Teacher $teacher)
    {
        return view('admin.teachers.face-registration', compact('teacher'));
    }

    /**
     * Store face descriptor.
     */
    public function storeFace(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'face_descriptor' => 'required|array|size:128',
            'face_descriptor.*' => 'numeric',
            'face_photo' => 'nullable|string', // Base64 image
        ]);

        $teacher->face_descriptor = $validated['face_descriptor'];

        // Save face photo
        if ($request->face_photo) {
            $photoPath = 'public/faces/teachers/' . ($teacher->nip ?? 'honorer_' . $teacher->id) . '.jpg';
            $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $request->face_photo));
            Storage::put($photoPath, $imageData);
            $teacher->face_photo = $photoPath;
        }

        $teacher->save();

        return response()->json([
            'success' => true,
            'message' => 'Data wajah berhasil disimpan'
        ]);
    }

    /**
     * Delete face descriptor.
     */
    public function deleteFace(Teacher $teacher)
    {
        $teacher->face_descriptor = null;
        
        if ($teacher->face_photo) {
            Storage::delete($teacher->face_photo);
            $teacher->face_photo = null;
        }

        $teacher->save();

        return redirect()->back()
            ->with('success', 'Data wajah berhasil dihapus');
    }
}
