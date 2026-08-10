<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class SacramentCertificate extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'sacrament_id',
        'student_id',
        'parish_id',
        'certificate_folio',
        'certificate_type',
        'issue_date',
        'pdf_path',
        'verification_code',
        'issued_by',
        'is_cancelled',
        'cancelled_by',
        'cancelled_at',
        'cancellation_reason',
        'reprint_count',
        'last_reprinted_at',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'issue_date' => 'datetime',
        'is_cancelled' => 'boolean',
        'cancelled_at' => 'datetime',
        'last_reprinted_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * @var array<int, string>
     */
    protected $appends = [
        'certificate_type_label',
        'is_valid',
    ];

    /**
     * @param  Builder<SacramentCertificate>  $query
     * @return Builder<SacramentCertificate>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getCertificateTypeLabelAttribute(): string
    {
        return match ($this->certificate_type) {
            'bautismo' => 'Bautismo',
            'primera_comunion' => 'Primera Comunión',
            'confirmacion' => 'Confirmación',
            default => (string) $this->certificate_type,
        };
    }

    public function getIsValidAttribute(): bool
    {
        return ! $this->is_cancelled && $this->is_active;
    }

    public static function generateVerificationCode(): string
    {
        do {
            $code = Str::upper(Str::random(16));
        } while (static::query()->where('verification_code', $code)->exists());

        return $code;
    }

    public static function nextFolio(string $sacramentType, int $year): string
    {
        $prefix = match ($sacramentType) {
            'bautismo' => 'BAU',
            'primera_comunion' => 'COM',
            'confirmacion' => 'CON',
            default => 'SAC',
        };

        $pattern = "{$prefix}-{$year}-%";
        $last = static::query()
            ->where('certificate_folio', 'like', $pattern)
            ->orderByDesc('certificate_folio')
            ->value('certificate_folio');

        $sequence = 1;
        if (is_string($last) && preg_match('/-(\d+)$/', $last, $matches)) {
            $sequence = ((int) $matches[1]) + 1;
        }

        return sprintf('%s-%d-%05d', $prefix, $year, $sequence);
    }

    /**
     * @return BelongsTo<Sacrament, $this>
     */
    public function sacrament(): BelongsTo
    {
        return $this->belongsTo(Sacrament::class);
    }

    /**
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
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
    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }
}
