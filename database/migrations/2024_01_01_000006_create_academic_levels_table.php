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
        Schema::create('academic_levels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parish_id')->constrained('parishes')->cascadeOnDelete();
            $table->integer('level_number');
            $table->string('name', 100);
            $table->string('code', 50);
            $table->enum('level_type', ['kinder', 'process', 'process_mandatory', 'sacrament']);
            $table->enum('sacrament_type', ['first_communion', 'confirmation'])->nullable();
            $table->integer('min_age')->nullable();
            $table->integer('max_age')->nullable();
            $table->integer('recommended_age')->nullable();
            $table->integer('requires_previous_level')->nullable();
            $table->enum('requires_sacrament_completion', ['first_communion', 'confirmation'])->nullable();
            $table->decimal('min_attendance_percentage', 5, 2)->default(80.00);
            $table->tinyInteger('is_active')->default(1);
            $table->integer('order_index');
            $table->json('configuration_json')->nullable();
            $table->timestamps();

            // Índices
            $table->unique(['parish_id', 'level_number']);
            $table->index('level_type');
            $table->index('is_active');
            
            // Restricciones
            $table->check('level_number between 0 and 9');
            $table->check('is_active in (0,1)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_levels');
    }
};
