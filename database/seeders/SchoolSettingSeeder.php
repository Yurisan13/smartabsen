<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SchoolSetting;

class SchoolSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SchoolSetting::create([
            'school_name' => 'SMA SmartAbsen',
            'school_address' => 'Jl. Pendidikan No. 123, Jakarta Selatan, DKI Jakarta 12345',
            'latitude' => -6.175392,
            'longitude' => 106.827153,
            'geofence_radius' => 100,
            'student_check_in_times' => [
                'monday' => '07:00',
                'tuesday' => '07:00',
                'wednesday' => '07:00',
                'thursday' => '07:00',
                'friday' => '07:00',
                'saturday' => '07:00',
                'sunday' => null,
            ],
            'student_check_out_times' => [
                'monday' => '14:00',
                'tuesday' => '14:00',
                'wednesday' => '14:00',
                'thursday' => '14:00',
                'friday' => '14:00',
                'saturday' => '12:00',
                'sunday' => null,
            ],
            'teacher_check_in_times' => [
                'monday' => '06:45',
                'tuesday' => '06:45',
                'wednesday' => '06:45',
                'thursday' => '06:45',
                'friday' => '06:45',
                'saturday' => '06:45',
                'sunday' => null,
            ],
            'teacher_check_out_times' => [
                'monday' => '14:30',
                'tuesday' => '14:30',
                'wednesday' => '14:30',
                'thursday' => '14:30',
                'friday' => '14:30',
                'saturday' => '12:30',
                'sunday' => null,
            ],
            'student_tolerance_minutes' => 15,
            'teacher_tolerance_minutes' => 15,
            'attendance_enabled' => true,
        ]);
    }
}
