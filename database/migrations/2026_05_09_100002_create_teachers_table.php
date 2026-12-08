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
        Schema::create('teachers', function (Blueprint $table) {
            $table->string('nip', 20)->primary(); // NIP as primary key
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone');
            $table->string('subject')->nullable();
            $table->string('position')->nullable(); // Jabatan: Guru, Wali Kelas, Kepala Sekolah
            $table->enum('employee_type', ['pns', 'honorer', 'kontrak'])->default('honorer');
            $table->string('face_photo')->nullable();
            $table->json('face_descriptor')->nullable();
            $table->text('address')->nullable();
            $table->date('birth_date');
            $table->enum('gender', ['L', 'P']);
            $table->date('join_date');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            
            $table->index('name');
            $table->index('status');
            $table->index('employee_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
