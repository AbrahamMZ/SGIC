<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class Student extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'parish_id',
        'first_name',
        'last_name',
        'second_last_name',
        'date_of_birth',
        'gender',
        'address',
        'phone',
        'email',
        'baptism_certificate_number',
        'baptism_date',
        'baptism_parish',
        'first_communion_date',
        'confirmation_date',
        'photo_path',
        'is_baptized',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_of_birth' => 'date',
        'baptism_date' => 'date',
        'first_communion_date' => 'date',
        'confirmation_date' => 'date',
        'is_baptized' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = true;

    /**
     * Get the student's full name.
     *
     * @return string
     */
    public function getFullNameAttribute(): string
    {
        $fullName = trim($this->first_name . ' ' . $this->last_name);
        if ($this->second_last_name) {
            $fullName .= ' ' . $this->second_last_name;
        }
        return $fullName;
    }

    /**
     * Get the student's age based on date of birth.
     *
     * @return int
     */
    public function getAgeAttribute(): int
    {
        return Carbon::parse($this->date_of_birth)->age;
    }

    /**
     * Scope a query to only include active students.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', 1);
    }

    /**
     * Scope a query to only include baptized students.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeBaptized(Builder $query): Builder
    {
        return $query->where('is_baptized', 1);
    }

    /**
     * Scope a query to only include students of a specific gender.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $gender
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeGender(Builder $query, string $gender): Builder
    {
        return $query->where('gender', $gender);
    }

    /**
     * Get the parish associated with the student.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Parish, Student>
     */
    public function parish(): BelongsTo
    {
        return $this->belongsTo(Parish::class);
    }

    /**
     * Get the family contacts associated with the student.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<FamilyContact>
     */
    public function familyContacts(): HasMany
    {
        return $this->hasMany(FamilyContact::class);
    }

    /**
     * Get the documents associated with the student.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Document>
     */
    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    /**
     * Get the enrollments associated with the student.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Enrollment>
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }
}
