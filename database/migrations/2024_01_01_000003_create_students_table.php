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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parish_id')->constrained('parishes')->cascadeOnDelete();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('second_last_name', 100)->nullable();
            $table->date('date_of_birth');
            $table->enum('gender', ['M', 'F']);
            $table->text('address')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('baptism_certificate_number', 100)->nullable();
            $table->date('baptism_date')->nullable();
            $table->string('baptism_parish', 255)->nullable();
            $table->date('first_communion_date')->nullable();
            $table->date('confirmation_date')->nullable();
            $table->string('photo_path', 500)->nullable();
            $table->boolean('is_baptized')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Índices
            $table->index('parish_id');
            $table->index('last_name');
            $table->index('date_of_birth');
            $table->index('gender');
            $table->index('is_baptized');
            $table->index('is_active');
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
