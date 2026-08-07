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
        Schema::create('family_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('relationship_type', 100); // Padre, Madre, Tutor, Abuelo, etc.
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('phone', 20);
            $table->string('email', 255)->nullable();
            $table->text('address')->nullable();
            $table->string('occupation', 255)->nullable();
            $table->boolean('is_emergency_contact')->default(false);
            $table->boolean('is_primary_contact')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Índices
            $table->index('student_id');
            $table->index('relationship_type');
            $table->index('is_primary_contact');
            $table->index('is_active');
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
