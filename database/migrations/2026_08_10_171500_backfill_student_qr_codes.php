<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Backfill qr_code for students created before the column existed.
     */
    public function up(): void
    {
        $students = DB::table('students')->whereNull('qr_code')->pluck('id');

        foreach ($students as $id) {
            do {
                $code = 'STU-'.Str::upper(Str::random(24));
            } while (DB::table('students')->where('qr_code', $code)->exists());

            DB::table('students')->where('id', $id)->update(['qr_code' => $code]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentionally left blank: do not clear generated QR codes.
    }
};
