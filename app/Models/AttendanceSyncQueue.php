<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceSyncQueue extends Model
{
    use HasFactory;

    /**
     * Offline sync stub — full processor deferred.
     *
     * @var string
     */
    protected $table = 'attendance_sync_queue';

    public const SYNC_STATUSES = [
        'pending',
        'synced',
        'failed',
    ];

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'parish_id',
        'student_id',
        'event_id',
        'attendance_status',
        'check_in_time',
        'check_out_time',
        'points_earned',
        'max_points',
        'recorded_by',
        'gps_lat',
        'gps_lng',
        'device_id',
        'local_created_at',
        'sync_status',
        'sync_attempts',
        'last_sync_attempt_at',
        'sync_error',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'check_in_time' => 'datetime',
        'check_out_time' => 'datetime',
        'local_created_at' => 'datetime',
        'last_sync_attempt_at' => 'datetime',
        'points_earned' => 'decimal:2',
        'max_points' => 'decimal:2',
        'gps_lat' => 'decimal:8',
        'gps_lng' => 'decimal:8',
    ];

    /**
     * @return BelongsTo<Parish, $this>
     */
    public function parish(): BelongsTo
    {
        return $this->belongsTo(Parish::class);
    }
}
