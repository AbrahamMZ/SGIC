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
        Schema::create('academic_levels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parish_id')->constrained('parishes')->cascadeOnDelete();
            $table->string('level_name', 100);
            $table->string('level_code', 50);
            $table->text('description')->nullable();
            $table->integer('duration_years')->default(1);
            $table->integer('min_age')->nullable();
            $table->integer('max_age')->nullable();
            $table->tinyInteger('is_active')->default(1);
            $table->timestamps();

            // Índices
            $table->index('parish_id');
            $table->index('level_code');
            $table->index('is_active');
            
            // Unique constraint
            $table->unique(['parish_id', 'level_code']);
        });

        // Restricciones CHECK
        DB::statement("ALTER TABLE academic_levels ADD CONSTRAINT check_academic_levels_is_active CHECK (is_active IN (0,1))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Eliminar restricción CHECK solo si existe (compatible con MySQL)
        try {
            DB::statement("ALTER TABLE academic_levels DROP CONSTRAINT check_academic_levels_is_active");
        } catch (\Exception $e) {}
        
        Schema::dropIfExists('academic_levels');
    }
};
