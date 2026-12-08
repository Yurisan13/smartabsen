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
        Schema::create('permission_requests', function (Blueprint $table) {
            $table->id('id_izin');
            $table->string('nisn', 10);
            $table->enum('type', ['izin', 'sakit']);
            $table->date('start_date');
            $table->date('end_date');
            $table->text('reason');
            $table->string('attachment')->nullable(); // Path to attachment file
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('approved_by')->nullable(); // User who approved/rejected
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
            
            $table->foreign('nisn')->references('nisn')->on('students')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('approved_by')->references('id_user')->on('users')->nullOnDelete();
            $table->index(['nisn', 'status']);
            $table->index(['start_date', 'end_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permission_requests');
    }
};
