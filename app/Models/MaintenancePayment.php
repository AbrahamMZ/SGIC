<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenancePayment extends Model
{
    use HasFactory;

    public const STATUSES = ['pending', 'paid', 'partial', 'waived', 'cancelled'];

    public const PAYMENT_METHODS = ['cash', 'transfer', 'card', 'other'];

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'parish_id',
        'student_id',
        'enrollment_id',
        'amount',
        'payment_month',
        'payment_year',
        'due_date',
        'paid_date',
        'status',
        'payment_method',
        'transaction_id',
        'waiver_reason',
        'recorded_by',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'payment_month' => 'integer',
        'payment_year' => 'integer',
        'due_date' => 'date',
        'paid_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * @param  Builder<MaintenancePayment>  $query
     * @return Builder<MaintenancePayment>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @return BelongsTo<Parish, $this>
     */
    public function parish(): BelongsTo
    {
        return $this->belongsTo(Parish::class);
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
     * @return BelongsTo<Transaction, $this>
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
