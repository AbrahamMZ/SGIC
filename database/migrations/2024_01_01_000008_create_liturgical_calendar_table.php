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
        Schema::create('liturgical_calendar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parish_id')->constrained('parishes')->cascadeOnDelete();
            $table->string('event_name', 255);
            $table->enum('event_type', ['mass', 'sacrament', 'meeting', 'celebration', 'retreat', 'other']);
            $table->date('event_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('location', 255)->nullable();
            $table->text('description')->nullable();
            $table->foreignId('responsible_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->tinyInteger('is_recurring')->default(0);
            $table->string('recurrence_pattern', 50)->nullable();
            $table->tinyInteger('is_active')->default(1);
            $table->timestamps();

            // Índices
            $table->index('parish_id');
            $table->index('event_type');
            $table->index('event_date');
            $table->index('responsible_user_id');
            $table->index('is_active');
        });

        // Restricciones CHECK
        DB::statement("ALTER TABLE liturgical_calendar ADD CONSTRAINT check_liturgical_calendar_event_type CHECK (event_type IN ('mass','sacrament','meeting','celebration','retreat','other'))");
        DB::statement("ALTER TABLE liturgical_calendar ADD CONSTRAINT check_liturgical_calendar_is_recurring CHECK (is_recurring IN (0,1))");
        DB::statement("ALTER TABLE liturgical_calendar ADD CONSTRAINT check_liturgical_calendar_is_active CHECK (is_active IN (0,1))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Eliminar restricciones CHECK solo si existen (compatible con MySQL)
        try {
            DB::statement("ALTER TABLE liturgical_calendar DROP CONSTRAINT check_liturgical_calendar_event_type");
        } catch (\Exception $e) {}
        
        try {
            DB::statement("ALTER TABLE liturgical_calendar DROP CONSTRAINT check_liturgical_calendar_is_recurring");
        } catch (\Exception $e) {}
        
        try {
            DB::statement("ALTER TABLE liturgical_calendar DROP CONSTRAINT check_liturgical_calendar_is_active");
        } catch (\Exception $e) {}
        
        Schema::dropIfExists('liturgical_calendar');
    }
};
