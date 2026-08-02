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
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('level_id')->constrained('academic_levels')->restrictOnDelete();
            $table->integer('academic_year');
            $table->date('enrollment_date')->useCurrent();
            $table->enum('status', ['active', 'completed', 'withdrawn', 'transferred'])->default('active');
            $table->enum('payment_status', ['pending', 'paid', 'partial'])->default('pending');
            $table->timestamps();

            // Índices
            $table->unique(['student_id', 'level_id', 'academic_year']);
            $table->index('academic_year');
            $table->index('status');
            $table->index('payment_status');
            
            // Restricciones
            $table->check('academic_year > 2020');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
