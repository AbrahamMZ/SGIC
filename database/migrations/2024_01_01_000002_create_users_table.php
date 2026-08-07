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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parish_id')->nullable()->constrained('parishes')->cascadeOnDelete();
            $table->string('name', 255);
            $table->string('last_name', 255);
            $table->string('email', 255)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password', 255);
            // Se cambió de ENUM a STRING para permitir valores libres como 'admin', 'secretario', 'parroco', 'usuario', etc.
            $table->string('role', 50);
            $table->tinyInteger('is_active')->default(1);
            $table->rememberToken();
            $table->timestamps();

            // Índices
            $table->index('parish_id');
            $table->index('role');
            $table->index('is_active');
        });

        // Restricciones CHECK - Eliminada la restricción de role para permitir texto libre
        // Solo mantenemos la restricción para is_active
        DB::statement("ALTER TABLE users ADD CONSTRAINT check_users_is_active CHECK (is_active IN (0,1))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Eliminar restricción CHECK solo si existe (compatible con MySQL)
        try {
            DB::statement("ALTER TABLE users DROP CONSTRAINT check_users_is_active");
        } catch (\Exception $e) {
            // La restricción no existe, continuar silenciosamente
        }
        
        Schema::dropIfExists('users');
    }
};
