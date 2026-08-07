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
            $table->enum('relationship_type', ['father', 'mother', 'grandparent', 'guardian', 'other']);
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('phone', 20);
            $table->string('email', 255)->nullable();
            $table->text('address')->nullable();
            $table->string('occupation', 255)->nullable();
            $table->tinyInteger('is_emergency_contact')->default(0);
            $table->tinyInteger('is_primary_contact')->default(1);
            $table->tinyInteger('is_active')->default(1);
            $table->timestamps();

            // Índices
            $table->index('student_id');
            $table->index('relationship_type');
            $table->index('is_primary_contact');
            $table->index('is_active');
        });

        // Restricciones CHECK
        DB::statement("ALTER TABLE family_contacts ADD CONSTRAINT check_family_contacts_relationship_type CHECK (relationship_type IN ('father','mother','grandparent','guardian','other'))");
        DB::statement("ALTER TABLE family_contacts ADD CONSTRAINT check_family_contacts_is_emergency_contact CHECK (is_emergency_contact IN (0,1))");
        DB::statement("ALTER TABLE family_contacts ADD CONSTRAINT check_family_contacts_is_primary_contact CHECK (is_primary_contact IN (0,1))");
        DB::statement("ALTER TABLE family_contacts ADD CONSTRAINT check_family_contacts_is_active CHECK (is_active IN (0,1))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Eliminar restricciones CHECK solo si existen (compatible con MySQL)
        try {
            DB::statement("ALTER TABLE family_contacts DROP CONSTRAINT check_family_contacts_relationship_type");
        } catch (\Exception $e) {}
        
        try {
            DB::statement("ALTER TABLE family_contacts DROP CONSTRAINT check_family_contacts_is_emergency_contact");
        } catch (\Exception $e) {}
        
        try {
            DB::statement("ALTER TABLE family_contacts DROP CONSTRAINT check_family_contacts_is_primary_contact");
        } catch (\Exception $e) {}
        
        try {
            DB::statement("ALTER TABLE family_contacts DROP CONSTRAINT check_family_contacts_is_active");
        } catch (\Exception $e) {}
        
        Schema::dropIfExists('family_contacts');
    }
};
