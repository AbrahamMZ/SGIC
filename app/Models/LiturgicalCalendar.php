<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LiturgicalCalendar extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'parish_id',
        'event_name',
        'event_type',
        'event_date',
        'start_time',
        'end_time',
        'location',
        'gps_lat',
        'gps_lng',
        'gps_radius_meters',
        'is_mandatory',
        'max_attendance_points',
        'description',
        'responsible_user_id',
        'is_recurring',
        'recurrence_pattern',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'event_date' => 'date',
        'gps_lat' => 'decimal:8',
        'gps_lng' => 'decimal:8',
        'max_attendance_points' => 'decimal:2',
        'is_mandatory' => 'boolean',
        'is_recurring' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = true;

    /**
     * Scope a query to only include upcoming events.
     */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('event_date', '>=', Carbon::today());
    }

    /**
     * Scope a query to only include events of a specific type.
     */
    public function scopeEventType(Builder $query, string $type): Builder
    {
        return $query->where('event_type', $type);
    }

    /**
     * Scope a query to only include active events.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', 1);
    }

    /**
     * Get the parish associated with the liturgical calendar event.
     *
     * @return BelongsTo<Parish, LiturgicalCalendar>
     */
    public function parish(): BelongsTo
    {
        return $this->belongsTo(Parish::class);
    }

    /**
     * Get the user responsible for the liturgical calendar event.
     *
     * @return BelongsTo<User, LiturgicalCalendar>
     */
    public function responsibleUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_user_id');
    }

    /**
     * @return HasMany<Attendance>
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'event_id');
    }

    /**
     * @return BelongsToMany<Group, $this>
     */
    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'liturgical_calendar_group')->withTimestamps();
    }

    /**
     * @return BelongsToMany<User, $this>
     */
    public function catechists(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'liturgical_calendar_catechist')->withTimestamps();
    }
}
