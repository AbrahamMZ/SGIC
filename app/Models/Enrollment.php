<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PENDING_PAYMENT = 'pending_payment';

    public const STATUS_LATE_PENDING = 'late_pending';

    public const STATUS_ACTIVE = 'active';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_COMPLETED = 'completed';

    /**
     * @var list<string>
     */
    public const STATUSES = [
        self::STATUS_DRAFT,
        self::STATUS_PENDING_PAYMENT,
        self::STATUS_LATE_PENDING,
        self::STATUS_ACTIVE,
        self::STATUS_REJECTED,
        self::STATUS_CANCELLED,
        self::STATUS_COMPLETED,
    ];

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'student_id',
        'academic_level_id',
        'parish_id',
        'school_year_id',
        'enrollment_date',
        'school_year',
        'status',
        'observation',
        'is_active',
        'payment_transaction_id',
        'late_authorized_by',
        'late_authorized_at',
        'group_id',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'enrollment_date' => 'date',
        'late_authorized_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * @var array<int, string>
     */
    protected $appends = [
        'status_label',
    ];

    /**
     * Spanish label for enrollment status.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT => 'Borrador',
            self::STATUS_PENDING_PAYMENT => 'Pendiente de pago',
            self::STATUS_LATE_PENDING => 'Extemporánea pendiente',
            self::STATUS_ACTIVE => 'Activa',
            self::STATUS_REJECTED => 'Rechazada',
            self::STATUS_CANCELLED => 'Cancelada',
            self::STATUS_COMPLETED => 'Completada',
            default => (string) $this->status,
        };
    }

    /**
     * @param  Builder<Enrollment>  $query
     * @return Builder<Enrollment>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', 1);
    }

    /**
     * @param  Builder<Enrollment>  $query
     * @return Builder<Enrollment>
     */
    public function scopeSchoolYear(Builder $query, string $year): Builder
    {
        return $query->where('school_year', $year);
    }

    /**
     * @param  Builder<Enrollment>  $query
     * @return Builder<Enrollment>
     */
    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * @return BelongsTo<AcademicLevel, $this>
     */
    public function academicLevel(): BelongsTo
    {
        return $this->belongsTo(AcademicLevel::class);
    }

    /**
     * @return BelongsTo<Parish, $this>
     */
    public function parish(): BelongsTo
    {
        return $this->belongsTo(Parish::class);
    }

    /**
     * @return BelongsTo<SchoolYear, $this>
     */
    public function schoolYearRecord(): BelongsTo
    {
        return $this->belongsTo(SchoolYear::class, 'school_year_id');
    }

    /**
     * @return BelongsTo<Transaction, $this>
     */
    public function paymentTransaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class, 'payment_transaction_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function lateAuthorizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'late_authorized_by');
    }

    /**
     * @return BelongsTo<Group, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }
}
