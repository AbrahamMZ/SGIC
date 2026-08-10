<?php

namespace App\Models;

use App\Models\Concerns\AuditsActions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class Transaction extends Model
{
    use AuditsActions;
    use HasFactory;

    public const TYPES = ['income', 'expense'];

    public const PAYMENT_METHODS = ['cash', 'transfer', 'card', 'check', 'other'];

    public const STATUSES = ['pending', 'paid', 'partial', 'cancelled', 'refunded'];

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'parish_id',
        'concept_id',
        'student_id',
        'enrollment_id',
        'amount',
        'type',
        'payment_method',
        'payment_reference',
        'description',
        'receipt_number',
        'receipt_path',
        'recorded_by',
        'recorded_at',
        'transaction_date',
        'due_date',
        'paid_date',
        'status',
        'balance_remaining',
        'notes',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'balance_remaining' => 'decimal:2',
        'recorded_at' => 'datetime',
        'transaction_date' => 'date',
        'due_date' => 'date',
        'paid_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Generate the next consecutive receipt number for a parish/year.
     */
    public static function nextReceiptNumber(int $parishId, string $typePrefix = 'INC'): string
    {
        $year = (int) now()->year;
        $prefix = strtoupper($typePrefix).'-'.$year.'-';

        return DB::transaction(function () use ($parishId, $prefix): string {
            $last = static::query()
                ->where('parish_id', $parishId)
                ->where('receipt_number', 'like', $prefix.'%')
                ->lockForUpdate()
                ->orderByDesc('receipt_number')
                ->value('receipt_number');

            $sequence = 1;
            if (is_string($last) && preg_match('/(\d+)$/', $last, $matches) === 1) {
                $sequence = ((int) $matches[1]) + 1;
            }

            return $prefix.str_pad((string) $sequence, 5, '0', STR_PAD_LEFT);
        });
    }

    /**
     * @param  Builder<Transaction>  $query
     * @return Builder<Transaction>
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
     * @return BelongsTo<FinancialConcept, $this>
     */
    public function concept(): BelongsTo
    {
        return $this->belongsTo(FinancialConcept::class, 'concept_id');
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
     * @return BelongsTo<User, $this>
     */
    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
