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
            $table->enum('document_type', ['birth_certificate', 'baptism_certificate', 'id_card', 'passport', 'health_certificate', 'photo', 'other']);
            $table->string('document_number', 100)->nullable();
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('issuing_entity', 255)->nullable();
            $table->string('file_path', 500);
            $table->text('observation')->nullable();
            $table->tinyInteger('is_valid')->default(0);
            $table->tinyInteger('is_active')->default(1);
            $table->timestamps();

            // Índices
            $table->index('student_id');
            $table->index('document_type');
            $table->index('is_valid');
            $table->index('is_active');
        });

        // Restricciones CHECK
        DB::statement("ALTER TABLE documents ADD CONSTRAINT check_documents_document_type CHECK (document_type IN ('birth_certificate','baptism_certificate','id_card','passport','health_certificate','photo','other'))");
        DB::statement("ALTER TABLE documents ADD CONSTRAINT check_documents_is_valid CHECK (is_valid IN (0,1))");
        DB::statement("ALTER TABLE documents ADD CONSTRAINT check_documents_is_active CHECK (is_active IN (0,1))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Eliminar restricciones CHECK solo si existen (compatible con MySQL)
        try {
            DB::statement("ALTER TABLE documents DROP CONSTRAINT check_documents_document_type");
        } catch (\Exception $e) {}
        
        try {
            DB::statement("ALTER TABLE documents DROP CONSTRAINT check_documents_is_valid");
        } catch (\Exception $e) {}
        
        try {
            DB::statement("ALTER TABLE documents DROP CONSTRAINT check_documents_is_active");
        } catch (\Exception $e) {}
        
        Schema::dropIfExists('documents');
    }
};
