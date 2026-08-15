<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CurriculumScheduleItem extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'curriculum_schedule_id',
        'scheduled_on',
        'start_time',
        'end_time',
        'event_type',
        'title',
        'liturgical_calendar_id',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'scheduled_on' => 'date',
    ];

    /**
     * @return BelongsTo<CurriculumSchedule, $this>
     */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(CurriculumSchedule::class, 'curriculum_schedule_id');
    }

    /**
     * @return BelongsTo<LiturgicalCalendar, $this>
     */
    public function liturgicalCalendar(): BelongsTo
    {
        return $this->belongsTo(LiturgicalCalendar::class);
    }
}
