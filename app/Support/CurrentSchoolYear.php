<?php

namespace App\Support;

use App\Models\SchoolYear;
use Illuminate\Support\Carbon;

class CurrentSchoolYear
{
    /**
     * Calendar-based school year name used as fallback (August–July).
     */
    public static function inferredName(?Carbon $now = null): string
    {
        $now ??= Carbon::now();
        $year = (int) $now->year;
        $month = (int) $now->month;

        if ($month >= 8) {
            return $year.'-'.($year + 1);
        }

        return ($year - 1).'-'.$year;
    }

    /**
     * Current school year name for a parish, or the inferred calendar name.
     */
    public static function name(?int $parishId = null): string
    {
        $record = $parishId ? self::recordForParish($parishId) : null;

        return $record?->name ?? self::inferredName();
    }

    /**
     * Active current school year row for a parish.
     */
    public static function recordForParish(int $parishId): ?SchoolYear
    {
        return SchoolYear::query()
            ->where('parish_id', $parishId)
            ->where('is_current', true)
            ->where('is_active', true)
            ->first();
    }
}
