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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parish_id')->constrained('parishes')->restrictOnDelete();
            $table->string('qr_code', 255)->unique();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->date('birth_date');
            $table->enum('gender', ['M', 'F'])->nullable();
            $table->text('address')->nullable();
            $table->string('blood_type', 10)->nullable();
            $table->text('allergies')->nullable();
            $table->text('medical_conditions')->nullable();
            $table->string('photo_path', 500)->nullable();
            $table->integer('current_level')->default(0);
            $table->enum('status', ['active', 'graduated', 'transferred', 'inactive'])->default('active');
            $table->timestamps();

            // Índices
            $table->index('birth_date');
            $table->index('current_level');
            $table->index('status');
            $table->index(['parish_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
