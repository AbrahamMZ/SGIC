<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Stub for offline sync (Phase 2 MVP). Full IndexedDB sync is deferred to a later phase.
     * API contract: records stay sync_status=pending until a sync processor exists.
     */
    public function up(): void
    {
        Schema::create('attendance_sync_queue', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parish_id')->constrained('parishes')->cascadeOnDelete();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('event_id');
            $table->string('attendance_status', 50);
            $table->timestamp('check_in_time')->nullable();
            $table->timestamp('check_out_time')->nullable();
            $table->decimal('points_earned', 5, 2)->default(0);
            $table->decimal('max_points', 5, 2)->default(10);
            $table->unsignedBigInteger('recorded_by');
            $table->decimal('gps_lat', 10, 8)->nullable();
            $table->decimal('gps_lng', 11, 8)->nullable();
            $table->string('device_id', 255)->nullable();
            $table->timestamp('local_created_at')->useCurrent();
            $table->string('sync_status', 20)->default('pending');
            $table->unsignedInteger('sync_attempts')->default(0);
            $table->timestamp('last_sync_attempt_at')->nullable();
            $table->text('sync_error')->nullable();
            $table->timestamps();

            $table->index('sync_status');
            $table->index('local_created_at');
            $table->index('sync_attempts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_sync_queue');
    }
};
