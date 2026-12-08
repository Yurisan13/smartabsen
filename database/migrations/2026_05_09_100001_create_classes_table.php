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
        Schema::create('classes', function (Blueprint $table) {
            $table->id('id_kelas');
            $table->string('name'); // e.g., "X IPA 1", "XII IPS 2"
            $table->string('grade'); // e.g., "X", "XI", "XII"
            $table->string('major')->nullable(); // e.g., "IPA", "IPS"
            $table->string('academic_year'); // e.g., "2024/2025"
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            
            $table->index(['grade', 'major']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
