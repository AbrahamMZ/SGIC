<?php

namespace App\Actions;

use App\Models\SchoolYear;
use Illuminate\Support\Facades\DB;

class ActivateSchoolYearAction
{
    /**
     * Mark a school year as the unique current year for its parish.
     */
    public function handle(SchoolYear $schoolYear): SchoolYear
    {
        return DB::transaction(function () use ($schoolYear): SchoolYear {
            SchoolYear::query()
                ->where('parish_id', $schoolYear->parish_id)
                ->where('id', '!=', $schoolYear->id)
                ->lockForUpdate()
                ->update(['is_current' => false]);

            $locked = SchoolYear::query()
                ->whereKey($schoolYear->id)
                ->lockForUpdate()
                ->firstOrFail();

            $locked->update([
                'is_current' => true,
                'is_active' => true,
            ]);

            return $locked->fresh() ?? $locked;
        });
    }
}
