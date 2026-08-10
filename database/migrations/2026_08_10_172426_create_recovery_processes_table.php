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
        Schema::create('recovery_processes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sacrament_eligibility_id')->constrained('sacrament_eligibilities')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->restrictOnDelete();
            $table->foreignId('parish_id')->constrained('parishes')->restrictOnDelete();
            $table->string('recovery_type', 50);
            $table->text('recovery_description')->nullable();
            $table->date('scheduled_date')->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('recovery_score', 5, 2)->nullable();
            $table->string('status', 30)->default('pending');
            $table->foreignId('evaluated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('evaluation_comments')->nullable();
            $table->timestamp('evaluated_at')->nullable();
            $table->decimal('final_compliance_percentage', 5, 2)->nullable();
            $table->boolean('final_sacrament_eligible')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['parish_id', 'status']);
            $table->index('student_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recovery_processes');
    }
};
