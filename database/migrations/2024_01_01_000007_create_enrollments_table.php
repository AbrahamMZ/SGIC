<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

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
            $table->foreignId('academic_level_id')->constrained('academic_levels')->cascadeOnDelete();
            $table->foreignId('parish_id')->constrained('parishes')->cascadeOnDelete();
            $table->date('enrollment_date');
            $table->string('school_year', 9);
            $table->enum('status', ['active', 'inactive', 'graduated', 'transferred', 'dropped_out']);
            $table->text('observation')->nullable();
            $table->tinyInteger('is_active')->default(1);
            $table->timestamps();

            // Índices
            $table->index('student_id');
            $table->index('academic_level_id');
            $table->index('parish_id');
            $table->index('school_year');
            $table->index('status');
            $table->index('is_active');
        });

        // Restricciones CHECK
        DB::statement("ALTER TABLE enrollments ADD CONSTRAINT check_enrollments_status CHECK (status IN ('active','inactive','graduated','transferred','dropped_out'))");
        DB::statement("ALTER TABLE enrollments ADD CONSTRAINT check_enrollments_is_active CHECK (is_active IN (0,1))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Eliminar restricciones CHECK solo si existen (compatible con MySQL)
        try {
            DB::statement("ALTER TABLE enrollments DROP CONSTRAINT check_enrollments_status");
        } catch (\Exception $e) {}
        
        try {
            DB::statement("ALTER TABLE enrollments DROP CONSTRAINT check_enrollments_is_active");
        } catch (\Exception $e) {}
        
        Schema::dropIfExists('enrollments');
    }
};
