<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('liturgical_calendar_group', function (Blueprint $table) {
            $table->id();
            $table->foreignId('liturgical_calendar_id')->constrained('liturgical_calendars')->cascadeOnDelete();
            $table->foreignId('group_id')->constrained('groups')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['liturgical_calendar_id', 'group_id'], 'lc_group_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('liturgical_calendar_group');
    }
};
