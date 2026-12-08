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
        Schema::create('teacher_attendances', function (Blueprint $table) {
            $table->id('id_absensi_guru');
            $table->string('teacher_id', 20);
            $table->foreign('teacher_id')->references('nip')->on('teachers')->cascadeOnUpdate()->restrictOnDelete();
            $table->date('date');
            $table->time('check_in')->nullable();
            $table->time('check_out')->nullable();
            $table->enum('status', ['hadir', 'terlambat', 'izin', 'sakit', 'alpha'])->default('hadir');
            $table->enum('method', ['face_scan', 'manual'])->default('face_scan');
            $table->decimal('gps_lat', 10, 8)->nullable();
            $table->decimal('gps_long', 11, 8)->nullable();
            $table->float('face_confidence')->nullable();
            $table->integer('late_minutes')->nullable()->default(0);
            $table->text('note')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            
            $table->unique(['teacher_id', 'date']); // One attendance per teacher per day
            $table->index(['date', 'status']);
            $table->index('teacher_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teacher_attendances');
    }
};
