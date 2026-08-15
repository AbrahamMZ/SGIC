<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->foreignId('school_year_id')
                ->nullable()
                ->after('parish_id')
                ->constrained('school_years')
                ->nullOnDelete();
            $table->foreignId('payment_transaction_id')
                ->nullable()
                ->after('status')
                ->constrained('transactions')
                ->nullOnDelete();
            $table->foreignId('late_authorized_by')
                ->nullable()
                ->after('payment_transaction_id')
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('late_authorized_at')->nullable()->after('late_authorized_by');
        });

        if (Schema::hasTable('school_years')) {
            $years = DB::table('school_years')->select('id', 'parish_id', 'name')->get();

            foreach ($years as $year) {
                DB::table('enrollments')
                    ->where('parish_id', $year->parish_id)
                    ->where('school_year', $year->name)
                    ->whereNull('school_year_id')
                    ->update(['school_year_id' => $year->id]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('late_authorized_by');
            $table->dropColumn('late_authorized_at');
            $table->dropConstrainedForeignId('payment_transaction_id');
            $table->dropConstrainedForeignId('school_year_id');
        });
    }
};
