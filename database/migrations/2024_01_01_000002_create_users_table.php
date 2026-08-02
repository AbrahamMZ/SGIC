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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parish_id')->nullable()->constrained('parishes')->nullOnDelete();
            $table->string('name', 255);
            $table->string('email', 255)->unique();
            $table->string('password', 255);
            $table->enum('role', ['super_admin', 'diocesan_admin', 'parish_admin', 'catechist', 'treasurer', 'parent']);
            $table->string('phone', 20)->nullable();
            $table->tinyInteger('is_active')->default(1);
            $table->timestamp('last_login_at')->nullable();
            $table->timestamps();

            // Índices
            $table->index('role');
            $table->index('is_active');
            
            // Restricciones
            $table->check('is_active in (0,1)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
