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
        Schema::create('liturgical_calendar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parish_id')->constrained('parishes')->cascadeOnDelete();
            $table->string('event_name', 255);
            $table->enum('event_type', [
                'class',
                'mass_ordinary',
                'mass_precept',
                'mass_festivity',
                'holy_hour',
                'retreat',
                'other'
            ]);
            $table->string('event_category', 100)->nullable();
            $table->date('event_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->tinyInteger('is_recurring')->default(0);
            $table->enum('recurrence_pattern', ['weekly', 'monthly', 'yearly'])->nullable();
            $table->string('location', 255)->nullable();
            $table->decimal('gps_lat', 10, 8)->nullable();
            $table->decimal('gps_lng', 11, 8)->nullable();
            $table->tinyInteger('is_mandatory')->default(0);
            $table->decimal('evaluation_weight', 5, 2)->nullable();
            $table->decimal('max_attendance_points', 5, 2)->default(10.00);
            $table->tinyInteger('is_published')->default(0);
            $table->tinyInteger('is_cancelled')->default(0);
            $table->text('cancellation_reason')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            // Índices
            $table->index('event_date');
            $table->index('event_type');
            $table->index('is_mandatory');
            $table->index('is_published');
            $table->index(['parish_id', 'event_date']);
            
            // Restricciones
            $table->check('gps_lat between -90 and 90');
            $table->check('gps_lng between -180 and 180');
            $table->check('evaluation_weight between 0 and 100');
            $table->check('is_recurring in (0,1)');
            $table->check('is_mandatory in (0,1)');
            $table->check('is_published in (0,1)');
            $table->check('is_cancelled in (0,1)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('liturgical_calendar');
    }
};
