<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('liturgical_calendar_catechist', function (Blueprint $table) {
            $table->id();
            $table->foreignId('liturgical_calendar_id')->constrained('liturgical_calendars')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['liturgical_calendar_id', 'user_id'], 'lc_catechist_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('liturgical_calendar_catechist');
    }
};
