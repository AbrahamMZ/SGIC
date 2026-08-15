<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Roles available for user management in this iteration.
     *
     * @var list<string>
     */
    public const ALLOWED_ROLES = [
        'admin',
        'secretario',
        'catequista',
        'tesorera',
        'padre',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'parish_id',
        'name',
        'last_name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'password' => 'hashed',
    ];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = true;

    /**
     * Get the user's full name.
     */
    public function getFullNameAttribute(): string
    {
        return trim($this->name.' '.$this->last_name);
    }

    /**
     * Scope a query to only include users with a specific role.
     *
     * @param  Builder<User>  $query
     * @return Builder<User>
     */
    public function scopeRole(Builder $query, string $role): Builder
    {
        return $query->where('role', $role);
    }

    /**
     * Scope a query to only include active users.
     *
     * @param  Builder<User>  $query
     * @return Builder<User>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', 1);
    }

    /**
     * Get the parish associated with the user.
     *
     * @return BelongsTo<Parish, User>
     */
    public function parish(): BelongsTo
    {
        return $this->belongsTo(Parish::class);
    }

    /**
     * Get the liturgical calendar events where the user is responsible.
     *
     * @return HasMany<LiturgicalCalendar>
     */
    public function liturgicalCalendars(): HasMany
    {
        return $this->hasMany(LiturgicalCalendar::class, 'responsible_user_id');
    }

    /**
     * Extra permissions granted to this user beyond their role.
     *
     * @return BelongsToMany<Permission, $this>
     */
    public function extraPermissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'user_permissions')->withTimestamps();
    }

    /**
     * Whether the user has a named permission via role matrix or user override.
     */
    public function hasPermission(string $name): bool
    {
        $permission = Permission::query()->where('name', $name)->first();

        if (! $permission) {
            return false;
        }

        if ($this->extraPermissions()->where('permissions.id', $permission->id)->exists()) {
            return true;
        }

        return DB::table('role_permissions')
            ->where('permission_id', $permission->id)
            ->where('role', $this->role)
            ->exists();
    }
}
