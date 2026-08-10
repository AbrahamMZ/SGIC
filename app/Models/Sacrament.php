<?php

namespace App\Models;

use App\Models\Concerns\AuditsActions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

class Sacrament extends Model
{
    use AuditsActions;
    use HasFactory;

    public const TYPES = [
        'bautismo',
        'primera_comunion',
        'confirmacion',
    ];

    public const MIN_AGE_PRIMERA_COMUNION = 9;

    public const MIN_AGE_CONFIRMACION = 12;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'student_id',
        'parish_id',
        'sacrament_type',
        'sacrament_date',
        'church_name',
        'minister_name',
        'minister_title',
        'certificate_number',
        'godfather_name',
        'godmother_name',
        'baptism_parish',
        'baptism_date',
        'baptism_certificate_number',
        'notes',
        'is_verified',
        'verified_by',
        'verified_at',
        'registered_by',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'sacrament_date' => 'date',
        'baptism_date' => 'date',
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * @var array<int, string>
     */
    protected $appends = [
        'sacrament_type_label',
    ];

    /**
     * @param  Builder<Sacrament>  $query
     * @return Builder<Sacrament>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getSacramentTypeLabelAttribute(): string
    {
        return match ($this->sacrament_type) {
            'bautismo' => 'Bautismo',
            'primera_comunion' => 'Primera Comunión',
            'confirmacion' => 'Confirmación',
            default => (string) $this->sacrament_type,
        };
    }

    public static function minAgeFor(string $sacramentType): ?int
    {
        return match ($sacramentType) {
            'primera_comunion' => self::MIN_AGE_PRIMERA_COMUNION,
            'confirmacion' => self::MIN_AGE_CONFIRMACION,
            default => null,
        };
    }

    public function ageAtSacrament(?Student $student = null): ?int
    {
        $student ??= $this->student;
        if (! $student?->date_of_birth || ! $this->sacrament_date) {
            return null;
        }

        return Carbon::parse($student->date_of_birth)->diffInYears(Carbon::parse($this->sacrament_date));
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
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function registrar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    /**
     * @return HasMany<SacramentCertificate, $this>
     */
    public function certificates(): HasMany
    {
        return $this->hasMany(SacramentCertificate::class);
    }

    /**
     * @return HasOne<SacramentCertificate, $this>
     */
    public function activeCertificate(): HasOne
    {
        return $this->hasOne(SacramentCertificate::class)
            ->where('is_cancelled', false)
            ->where('is_active', true)
            ->latestOfMany();
    }
}
