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
        Schema::create('parishes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('code', 50)->unique();
            $table->text('address')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('logo_path', 500)->nullable();
            $table->json('configuration_json')->nullable();
            $table->tinyInteger('is_active')->default(1);
            $table->timestamps();

            // Índices
            $table->index('is_active');
        });

        // Restricciones CHECK
        DB::statement("ALTER TABLE parishes ADD CONSTRAINT check_parishes_is_active CHECK (is_active IN (0,1))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Eliminar restricción CHECK solo si existe (compatible con MySQL)
        try {
            DB::statement("ALTER TABLE parishes DROP CONSTRAINT check_parishes_is_active");
        } catch (\Exception $e) {}
        
        Schema::dropIfExists('parishes');
    }
};
