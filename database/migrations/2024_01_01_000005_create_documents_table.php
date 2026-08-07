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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('document_type', 50); // Bautismo, Primera Comunión, Confirmación, etc.
            $table->string('document_number', 100)->nullable();
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('issuing_entity', 255)->nullable();
            $table->string('file_path', 500); // Cambiado de nullable() a requerido para evitar error NOT NULL
            $table->text('observation')->nullable();
            $table->boolean('is_valid')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Índices
            $table->index('student_id');
            $table->index('document_type');
            $table->index('is_valid');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
