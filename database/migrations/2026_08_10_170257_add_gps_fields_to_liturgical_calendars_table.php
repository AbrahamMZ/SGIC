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
        Schema::table('liturgical_calendars', function (Blueprint $table) {
            $table->decimal('gps_lat', 10, 8)->nullable()->after('location');
            $table->decimal('gps_lng', 11, 8)->nullable()->after('gps_lat');
            $table->unsignedInteger('gps_radius_meters')->default(50)->after('gps_lng');
            $table->boolean('is_mandatory')->default(false)->after('gps_radius_meters');
            $table->decimal('max_attendance_points', 5, 2)->default(10.00)->after('is_mandatory');

            $table->index('is_mandatory');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('liturgical_calendars', function (Blueprint $table) {
            $table->dropIndex(['is_mandatory']);
            $table->dropColumn([
                'gps_lat',
                'gps_lng',
                'gps_radius_meters',
                'is_mandatory',
                'max_attendance_points',
            ]);
        });
    }
};
