<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('curriculum_schedule_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curriculum_schedule_id')->constrained('curriculum_schedules')->cascadeOnDelete();
            $table->date('scheduled_on');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('event_type', 50)->default('class');
            $table->string('title');
            $table->foreignId('liturgical_calendar_id')->nullable()->constrained('liturgical_calendars')->nullOnDelete();
            $table->timestamps();

            $table->index('scheduled_on');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_schedule_items');
    }
};
