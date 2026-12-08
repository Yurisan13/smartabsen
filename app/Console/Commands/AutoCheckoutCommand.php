<?php

namespace App\Console\Commands;

use App\Models\Attendance;
use App\Models\TeacherAttendance;
use App\Models\SchoolSetting;
use Illuminate\Console\Command;
use Carbon\Carbon;

class AutoCheckoutCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'attendance:auto-checkout';

    /**
     * The console command description.
     */
    protected $description = 'Automatically check out all students and teachers who have not checked out today at checkout time';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $settings = SchoolSetting::getSettings();
        $now = now();

        $studentCheckOutTime = $settings->getTodayCheckOutTime('student');
        $teacherCheckOutTime = $settings->getTodayCheckOutTime('teacher');

        $studentCount = 0;
        $teacherCount = 0;

        // Auto checkout students
        if ($studentCheckOutTime) {
            $checkOutTime = Carbon::parse($studentCheckOutTime);

            if ($now->gte($checkOutTime)) {
                $students = Attendance::where('date', $now->toDateString())
                    ->whereNotNull('check_in')
                    ->whereNull('check_out')
                    ->get();

                foreach ($students as $attendance) {
                    $attendance->update([
                        'check_out' => $studentCheckOutTime,
                    ]);
                    $studentCount++;
                }
            }
        }

        // Auto checkout teachers
        if ($teacherCheckOutTime) {
            $checkOutTime = Carbon::parse($teacherCheckOutTime);

            if ($now->gte($checkOutTime)) {
                $teachers = TeacherAttendance::where('date', $now->toDateString())
                    ->whereNotNull('check_in')
                    ->whereNull('check_out')
                    ->get();

                foreach ($teachers as $attendance) {
                    $attendance->update([
                        'check_out' => $teacherCheckOutTime,
                    ]);
                    $teacherCount++;
                }
            }
        }

        if ($studentCount > 0 || $teacherCount > 0) {
            $this->info("Auto checkout completed: {$studentCount} students, {$teacherCount} teachers");
        } else {
            $this->info('No pending checkouts found.');
        }

        return 0;
    }
}
