<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'user_id',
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
     */
    public function scopePrimary(Builder $query): Builder
    {
        return $query->where('is_primary_contact', 1);
    }

    /**
     * Scope a query to only include emergency contacts.
     */
    public function scopeEmergency(Builder $query): Builder
    {
        return $query->where('is_emergency_contact', 1);
    }

    /**
     * Scope a query to only include active family contacts.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', 1);
    }

    /**
     * Get the student associated with the family contact.
     *
     * @return BelongsTo<Student, FamilyContact>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Linked parent/family user account (for QR and portal access).
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
