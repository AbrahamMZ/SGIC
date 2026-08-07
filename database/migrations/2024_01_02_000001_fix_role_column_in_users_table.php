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
        Schema::table('users', function (Blueprint $table) {
            // Eliminar la restricción CHECK existente si existe
            DB::statement("ALTER TABLE users DROP CONSTRAINT IF EXISTS check_users_role");
            
            // Modificar la columna role para aceptar texto libre hasta 50 caracteres
            // Esto elimina la restricción ENUM y permite cualquier valor de texto
            $table->string('role', 50)->change();
        });
        
        // Nota: No agregamos ninguna restricción CHECK para permitir valores libres como:
        // 'admin', 'secretario', 'parroco', 'usuario', 'catequista', etc.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Revertir a ENUM con los valores originales
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'catechist', 'secretary', 'treasurer', 'coordinator')");
            
            // Restaurar la restricción CHECK original
            DB::statement("ALTER TABLE users ADD CONSTRAINT check_users_role CHECK (role IN ('admin','catechist','secretary','treasurer','coordinator'))");
        });
    }
};
