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
        Schema::create('school_years', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parish_id')->constrained('parishes')->cascadeOnDelete();
            $table->string('name', 20);
            $table->date('starts_on');
            $table->date('ends_on');
            $table->timestamp('enrollment_opens_at')->nullable();
            $table->timestamp('enrollment_closes_at')->nullable();
            $table->boolean('is_current')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['parish_id', 'name']);
            $table->index(['parish_id', 'is_current']);
            $table->index('is_active');
        });

        $this->backfillFromEnrollments();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_years');
    }

    private function backfillFromEnrollments(): void
    {
        if (! Schema::hasTable('enrollments')) {
            return;
        }

        $inferred = $this->inferredName();

        $pairs = DB::table('enrollments')
            ->select('parish_id', 'school_year')
            ->whereNotNull('school_year')
            ->where('school_year', '!=', '')
            ->distinct()
            ->get();

        $now = now();

        foreach ($pairs as $pair) {
            $name = (string) $pair->school_year;
            [$startsOn, $endsOn] = $this->datesFromName($name);

            $exists = DB::table('school_years')
                ->where('parish_id', $pair->parish_id)
                ->where('name', $name)
                ->exists();

            if ($exists) {
                continue;
            }

            DB::table('school_years')->insert([
                'parish_id' => $pair->parish_id,
                'name' => $name,
                'starts_on' => $startsOn,
                'ends_on' => $endsOn,
                'enrollment_opens_at' => $startsOn.' 00:00:00',
                'enrollment_closes_at' => $endsOn.' 23:59:59',
                'is_current' => $name === $inferred,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    private function inferredName(): string
    {
        $currentYear = (int) date('Y');
        $month = (int) date('n');

        if ($month >= 8) {
            return $currentYear.'-'.($currentYear + 1);
        }

        return ($currentYear - 1).'-'.$currentYear;
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function datesFromName(string $name): array
    {
        if (preg_match('/^(\d{4})-(\d{4})$/', $name, $matches) === 1) {
            return [$matches[1].'-08-01', $matches[2].'-07-31'];
        }

        $year = (int) date('Y');

        return [$year.'-08-01', ($year + 1).'-07-31'];
    }
};
