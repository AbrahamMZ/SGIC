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
        Schema::create('special_review_processes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sacrament_eligibility_id')->constrained('sacrament_eligibilities')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->restrictOnDelete();
            $table->foreignId('parish_id')->constrained('parishes')->restrictOnDelete();
            $table->foreignId('reviewing_priest')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('doctrinal_knowledge_score', 5, 2)->nullable();
            $table->decimal('spiritual_maturity_score', 5, 2)->nullable();
            $table->decimal('community_participation_score', 5, 2)->nullable();
            $table->decimal('family_involvement_score', 5, 2)->nullable();
            $table->string('review_recommendation', 30)->nullable();
            $table->text('review_comments')->nullable();
            $table->date('review_date')->nullable();
            $table->string('status', 30)->default('pending');
            $table->string('final_decision', 40)->nullable();
            $table->foreignId('final_decision_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('final_decision_at')->nullable();
            $table->boolean('final_sacrament_eligible')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['parish_id', 'status']);
            $table->index('student_id');
            $table->index('final_decision');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('special_review_processes');
    }
};
