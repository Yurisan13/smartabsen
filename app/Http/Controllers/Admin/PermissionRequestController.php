<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PermissionRequest;
use App\Models\TeacherPermissionRequest;
use App\Models\Attendance;
use App\Models\TeacherAttendance;
use App\Services\WhatsAppService;
use Carbon\Carbon;

class PermissionRequestController extends Controller
{
    /**
     * Display a listing of permission requests.
     */
    public function index(Request $request)
    {
        $type = $request->query('type', 'student'); // student or teacher
        $status = $request->query('status');
        $permissionType = $request->query('permission_type'); // izin or sakit
        $search = $request->query('search');

        if ($type === 'student') {
            $query = PermissionRequest::with(['student.class']);

            if ($status) {
                $query->where('status', $status);
            }
            if ($permissionType) {
                $query->where('type', $permissionType);
            }
            if ($search) {
                $query->whereHas('student', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('nisn', 'like', "%{$search}%");
                });
            }

            $permissions = $query->latest()->paginate(20);
        } else {
            $query = TeacherPermissionRequest::with(['teacher']);

            if ($status) {
                $query->where('status', $status);
            }
            if ($permissionType) {
                $query->where('type', $permissionType);
            }
            if ($search) {
                $query->whereHas('teacher', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('nip', 'like', "%{$search}%");
                });
            }

            $permissions = $query->latest()->paginate(20);
        }

        return view('admin.permissions.index', compact('permissions', 'type', 'status', 'permissionType', 'search'));
    }

    /**
     * Display the specified permission request.
     */
    public function show(Request $request, $id)
    {
        $type = $request->query('type', 'student');

        if ($type === 'student') {
            $permission = PermissionRequest::with(['student.class', 'approver'])->findOrFail($id);
        } else {
            $permission = TeacherPermissionRequest::with(['teacher', 'approver'])->findOrFail($id);
        }

        return view('admin.permissions.show', compact('permission', 'type'));
    }

    /**
     * Approve the permission request.
     */
    public function approve(Request $request, $id)
    {
        $type = $request->query('type', 'student');
        $request->validate([
            'note' => 'nullable|string|max:500',
        ]);

        if ($type === 'student') {
            $permission = PermissionRequest::with('student')->findOrFail($id);
        } else {
            $permission = TeacherPermissionRequest::with('teacher')->findOrFail($id);
        }

        if (!$permission->isPending()) {
            return back()->withErrors(['error' => 'Permohonan ini sudah diproses.']);
        }

        // Approve the request
        $permission->approve(auth()->id(), $request->note);

        // Create attendance records for the date range
        $startDate = Carbon::parse($permission->start_date);
        $endDate = Carbon::parse($permission->end_date);

        for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
            if ($type === 'student') {
                Attendance::updateOrCreate(
                    [
                        'nisn' => $permission->nisn,
                        'date' => $date->format('Y-m-d'),
                    ],
                    [
                        'status' => $permission->type,
                        'method' => 'manual',
                        'note' => "Permohonan #{$permission->id}",
                    ]
                );
            } else {
                TeacherAttendance::updateOrCreate(
                    [
                        'teacher_id' => $permission->teacher_id,
                        'date' => $date->format('Y-m-d'),
                    ],
                    [
                        'status' => $permission->type,
                        'method' => 'manual',
                        'note' => "Permohonan #{$permission->id}",
                    ]
                );
            }
        }

        // Send WhatsApp notification
        $whatsapp = new WhatsAppService();
        $whatsapp->sendPermissionStatusNotification($permission, $type);

        return redirect()->route('admin.permissions.index', ['type' => $type])
            ->with('success', 'Permohonan berhasil disetujui.');
    }

    /**
     * Reject the permission request.
     */
    public function reject(Request $request, $id)
    {
        $type = $request->query('type', 'student');
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        if ($type === 'student') {
            $permission = PermissionRequest::findOrFail($id);
        } else {
            $permission = TeacherPermissionRequest::findOrFail($id);
        }

        if (!$permission->isPending()) {
            return back()->withErrors(['error' => 'Permohonan ini sudah diproses.']);
        }

        $permission->reject(auth()->id(), $request->rejection_reason);

        // Send WhatsApp notification
        $whatsapp = new WhatsAppService();
        $whatsapp->sendPermissionStatusNotification($permission, $type);

        return redirect()->route('admin.permissions.index', ['type' => $type])
            ->with('success', 'Permohonan berhasil ditolak.');
    }

    /**
     * Remove the specified permission request.
     */
    public function destroy(Request $request, $id)
    {
        $type = $request->query('type', 'student');

        if ($type === 'student') {
            $permission = PermissionRequest::findOrFail($id);
        } else {
            $permission = TeacherPermissionRequest::findOrFail($id);
        }

        // Delete attachment if exists
        if ($permission->attachment && \Storage::exists($permission->attachment)) {
            \Storage::delete($permission->attachment);
        }

        $permission->delete();

        return redirect()->route('admin.permissions.index', ['type' => $type])
            ->with('success', 'Permohonan berhasil dihapus.');
    }
}
