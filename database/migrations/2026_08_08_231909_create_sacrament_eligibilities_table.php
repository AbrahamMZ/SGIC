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
        Schema::create('sacrament_eligibilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('parish_id')->constrained('parishes')->cascadeOnDelete();
            $table->string('sacrament_type', 40);
            $table->decimal('attendance_pct', 5, 2)->nullable();
            $table->decimal('evaluation_pct', 5, 2)->default(0);
            $table->decimal('overall_pct', 5, 2)->default(0);
            $table->string('threshold_status', 40);
            $table->timestamp('computed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('review_notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('parish_id');
            $table->index('student_id');
            $table->index('sacrament_type');
            $table->index('threshold_status');
            $table->index('is_active');
            $table->unique(
                ['student_id', 'sacrament_type'],
                'sacrament_eligibilities_student_type_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sacrament_eligibilities');
    }
};
