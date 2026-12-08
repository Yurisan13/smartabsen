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
        Schema::create('teacher_permission_requests', function (Blueprint $table) {
            $table->id('id_izin_guru');
            $table->string('teacher_id', 20);
            $table->foreign('teacher_id')->references('nip')->on('teachers')->cascadeOnUpdate()->restrictOnDelete();
            $table->enum('type', ['izin', 'sakit']);
            $table->date('start_date');
            $table->date('end_date');
            $table->text('reason');
            $table->string('attachment')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('approved_by')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
            
            $table->foreign('approved_by')->references('id_user')->on('users')->nullOnDelete();
            $table->index(['teacher_id', 'status']);
            $table->index(['start_date', 'end_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teacher_permission_requests');
    }
};
