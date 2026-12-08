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
        Schema::create('students', function (Blueprint $table) {
            $table->string('nisn', 10)->primary(); // NISN as primary key
            $table->string('name');
            $table->foreignId('class_id')->constrained('classes', 'id_kelas')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('major')->nullable();
            $table->string('academic_year');
            $table->string('face_photo')->nullable(); // Path to face photo
            $table->json('face_descriptor')->nullable(); // 128-float array for face recognition
            $table->string('parent_phone')->nullable();
            $table->string('student_phone')->nullable();
            $table->text('address')->nullable();
            $table->date('birth_date');
            $table->enum('gender', ['L', 'P']);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            
            $table->index('name');
            $table->index('class_id');
            $table->index('status');
            $table->index('academic_year');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
