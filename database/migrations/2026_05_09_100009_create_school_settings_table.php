<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('school_settings', function (Blueprint $table) {
            $table->id('id_pengaturan');
            $table->string('school_name')->default('SmartAbsen School');
            $table->text('school_address')->nullable();
            $table->decimal('latitude', 10, 8)->default(-6.175392);
            $table->decimal('longitude', 11, 8)->default(106.827153);
            $table->integer('geofence_radius')->default(100); // in meters
            $table->json('student_check_in_times')->nullable(); // {"monday": "07:00", ...}
            $table->json('student_check_out_times')->nullable();
            $table->json('teacher_check_in_times')->nullable();
            $table->json('teacher_check_out_times')->nullable();
            $table->integer('student_tolerance_minutes')->default(15);
            $table->integer('teacher_tolerance_minutes')->default(15);
            $table->boolean('attendance_enabled')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_settings');
    }
};
