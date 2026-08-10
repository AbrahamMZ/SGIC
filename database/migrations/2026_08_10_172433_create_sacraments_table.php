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
        Schema::create('sacraments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->restrictOnDelete();
            $table->foreignId('parish_id')->constrained('parishes')->restrictOnDelete();
            $table->string('sacrament_type', 40);
            $table->date('sacrament_date');
            $table->string('church_name', 255)->nullable();
            $table->string('minister_name', 255)->nullable();
            $table->string('minister_title', 100)->nullable();
            $table->string('certificate_number', 100)->nullable()->unique();
            $table->string('godfather_name', 255)->nullable();
            $table->string('godmother_name', 255)->nullable();
            $table->string('baptism_parish', 255)->nullable();
            $table->date('baptism_date')->nullable();
            $table->string('baptism_certificate_number', 100)->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('registered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['student_id', 'sacrament_type']);
            $table->index(['parish_id', 'sacrament_date']);
            $table->index('sacrament_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sacraments');
    }
};
