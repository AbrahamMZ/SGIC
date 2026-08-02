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
        Schema::create('family_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->enum('relationship', ['father', 'mother', 'godfather', 'godmother', 'guardian']);
            $table->string('full_name', 255);
            $table->string('phone', 20);
            $table->tinyInteger('whatsapp_enabled')->default(0);
            $table->string('email', 255)->nullable();
            $table->text('address')->nullable();
            $table->string('ine_path', 500)->nullable();
            $table->tinyInteger('is_primary')->default(0);
            $table->timestamps();

            // Índices
            $table->index('relationship');
            $table->index('whatsapp_enabled');
            $table->index('is_primary');
            
            // Restricciones
            $table->check('is_primary in (0,1)');
            $table->check('whatsapp_enabled in (0,1)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('family_contacts');
    }
};
