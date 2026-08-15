<?php

namespace App\Actions;

use App\Models\CurriculumSchedule;
use App\Models\CurriculumScheduleItem;
use App\Models\Group;
use App\Models\LiturgicalCalendar;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;

class MaterializeCurriculumScheduleAction
{
    /**
     * Create or update liturgical events for each schedule item and assign groups of the level.
     */
    public function handle(User $actor, CurriculumSchedule $schedule): CurriculumSchedule
    {
        if (! $actor->hasPermission('curriculum.manage')) {
            throw new HttpException(403, 'No autorizado para materializar la retícula.');
        }

        return DB::transaction(function () use ($schedule): CurriculumSchedule {
            $groups = Group::query()
                ->active()
                ->where('parish_id', $schedule->parish_id)
                ->where('school_year_id', $schedule->school_year_id)
                ->where('academic_level_id', $schedule->academic_level_id)
                ->get();

            $groupIds = $groups->pluck('id')->all();
            $catechistIds = $groups->load('catechists')
                ->flatMap(fn (Group $group) => $group->catechists->pluck('user_id'))
                ->unique()
                ->values()
                ->all();

            $schedule->items()->each(function (CurriculumScheduleItem $item) use ($schedule, $groupIds, $catechistIds): void {
                $event = $item->liturgical_calendar_id
                    ? LiturgicalCalendar::query()->find($item->liturgical_calendar_id)
                    : null;

                $payload = [
                    'parish_id' => $schedule->parish_id,
                    'event_name' => $item->title,
                    'event_type' => $item->event_type,
                    'event_date' => $item->scheduled_on->toDateString(),
                    'start_time' => $item->start_time,
                    'end_time' => $item->end_time,
                    'is_active' => true,
                ];

                if ($event) {
                    $event->update($payload);
                } else {
                    $event = LiturgicalCalendar::query()->create($payload);
                    $item->update(['liturgical_calendar_id' => $event->id]);
                }

                $event->groups()->sync($groupIds);
                $event->catechists()->sync($catechistIds);
            });

            return $schedule->fresh(['items.liturgicalCalendar.groups']) ?? $schedule;
        });
    }
}
