<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;
use App\Models\Teacher;

class ResetFaceDescriptorsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'face:reset-descriptors {--force : Skip confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset all face descriptors (required after library change)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (!$this->option('force')) {
            $this->warn('This will delete ALL face descriptors and photos.');
            $this->warn('Students and teachers will need to re-register their faces.');
            if (!$this->confirm('Do you wish to continue?')) {
                $this->info('Operation cancelled.');
                return 0;
            }
        }

        $studentCount = Student::whereNotNull('face_descriptor')->count();
        $teacherCount = Teacher::whereNotNull('face_descriptor')->count();

        // Reset students
        $students = Student::whereNotNull('face_descriptor')->get();
        foreach ($students as $student) {
            $student->face_descriptor = null;
            $student->face_photo = null;
            $student->save();
        }

        // Reset teachers
        $teachers = Teacher::whereNotNull('face_descriptor')->get();
        foreach ($teachers as $teacher) {
            $teacher->face_descriptor = null;
            $teacher->face_photo = null;
            $teacher->save();
        }

        $this->info("Reset complete!");
        $this->info("- Students: {$studentCount} descriptors cleared");
        $this->info("- Teachers: {$teacherCount} descriptors cleared");
        $this->newLine();
        $this->warn('Please re-register all faces through the admin panel.');

        return 0;
    }
}
