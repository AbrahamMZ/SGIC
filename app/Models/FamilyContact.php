<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class FamilyContact extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'student_id',
        'relationship_type',
        'first_name',
        'last_name',
        'phone',
        'email',
        'address',
        'occupation',
        'is_emergency_contact',
        'is_primary_contact',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_emergency_contact' => 'boolean',
        'is_primary_contact' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = true;

    /**
     * Scope a query to only include primary contacts.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePrimary(Builder $query): Builder
    {
        return $query->where('is_primary_contact', 1);
    }

    /**
     * Scope a query to only include emergency contacts.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeEmergency(Builder $query): Builder
    {
        return $query->where('is_emergency_contact', 1);
    }

    /**
     * Scope a query to only include active family contacts.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', 1);
    }

    /**
     * Get the student associated with the family contact.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Student, FamilyContact>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
