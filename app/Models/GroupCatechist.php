<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GroupCatechist extends Model
{
    use HasFactory;

    public const ROLE_TITULAR = 'titular';

    public const ROLE_AUXILIAR = 'auxiliar';

    /**
     * @var list<string>
     */
    public const ROLES = [
        self::ROLE_TITULAR,
        self::ROLE_AUXILIAR,
    ];

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'group_id',
        'user_id',
        'role',
    ];

    /**
     * @return BelongsTo<Group, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
