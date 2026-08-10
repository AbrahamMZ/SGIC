<?php

namespace App\Models;

use App\Models\Concerns\AuditsActions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use AuditsActions;
    use HasFactory;

    public const STATUSES = [
        'present',
        'late',
        'absent',
        'excused',
        'justified',
    ];

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'event_id',
        'student_id',
        'enrollment_id',
        'parish_id',
        'attendance_status',
        'check_in_time',
        'check_out_time',
        'points_earned',
        'max_points',
        'recorded_by',
        'recorded_at',
        'gps_lat',
        'gps_lng',
        'device_id',
        'is_verified',
        'justification_reason',
        'justification_document_path',
        'justified_by',
        'justified_at',
        'is_synced',
        'sync_attempts',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'check_in_time' => 'datetime',
        'check_out_time' => 'datetime',
        'recorded_at' => 'datetime',
        'justified_at' => 'datetime',
        'points_earned' => 'decimal:2',
        'max_points' => 'decimal:2',
        'gps_lat' => 'decimal:8',
        'gps_lng' => 'decimal:8',
        'is_verified' => 'boolean',
        'is_synced' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * @return BelongsTo<LiturgicalCalendar, $this>
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(LiturgicalCalendar::class, 'event_id');
    }

    /**
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * @return BelongsTo<Enrollment, $this>
     */
    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    /**
     * @return BelongsTo<Parish, $this>
     */
    public function parish(): BelongsTo
    {
        return $this->belongsTo(Parish::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function justifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'justified_by');
    }

    /**
     * @param  Builder<Attendance>  $query
     * @return Builder<Attendance>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
