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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id('id_absensi');
            $table->string('nisn', 10);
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
            
            $table->foreign('nisn')->references('nisn')->on('students')->cascadeOnUpdate()->restrictOnDelete();
            $table->unique(['nisn', 'date']); // One attendance per student per day
            $table->index(['date', 'status']);
            $table->index('nisn');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
