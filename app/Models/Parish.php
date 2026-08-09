<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Parish extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'code',
        'address',
        'phone',
        'email',
        'logo_path',
        'configuration_json',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'configuration_json' => 'array',
    ];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = true;

    /**
     * Scope a query to only include active parishes.
     *
     * @param  Builder<Parish>  $query
     * @return Builder<Parish>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', 1);
    }

    /**
     * Get the users associated with the parish.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<User>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get the students associated with the parish.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Student>
     */
    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    /**
     * Get the academic levels associated with the parish.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<AcademicLevel>
     */
    public function academicLevels(): HasMany
    {
        return $this->hasMany(AcademicLevel::class);
    }

    /**
     * Get the enrollments associated with the parish.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Enrollment>
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Get the liturgical calendar events associated with the parish.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<LiturgicalCalendar>
     */
    public function liturgicalCalendars(): HasMany
    {
        return $this->hasMany(LiturgicalCalendar::class);
    }
}
