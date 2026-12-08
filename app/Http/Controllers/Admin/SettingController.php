<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SchoolSetting;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function edit()
    {
        $settings = SchoolSetting::getSettings();
        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'school_name' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'geofence_radius' => 'required|integer|min:10|max:5000',
            'student_check_in_times' => 'nullable|array',
            'student_check_out_times' => 'nullable|array',
            'teacher_check_in_times' => 'nullable|array',
            'teacher_check_out_times' => 'nullable|array',
            'student_tolerance_minutes' => 'required|integer|min:0|max:60',
            'teacher_tolerance_minutes' => 'required|integer|min:0|max:60',
            'attendance_enabled' => 'boolean',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:1024',
            'remove_logo' => 'nullable|boolean',
        ]);

        $settings = SchoolSetting::getSettings();
        // Handle logo removal
        if ($request->boolean('remove_logo')) {
            if ($settings->logo_path) {
                Storage::disk('public')->delete($settings->logo_path);
            }
            $validated['logo_path'] = null;
        }

        // Handle new logo upload
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('logos', 'public');
            if ($settings->logo_path) {
                Storage::disk('public')->delete($settings->logo_path);
            }
            $validated['logo_path'] = $path;
        }

        $settings->update($validated);

        return redirect()->route('admin.settings.edit')
            ->with('success', 'Pengaturan berhasil disimpan');
    }
}
