<?php

namespace App\Actions;

use App\Models\Group;
use App\Models\GroupCatechist;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;

class CreateGroupAction
{
    public function __construct(private AssignGroupCatechistAction $assignCatechist) {}

    /**
     * @param  array{
     *     parish_id: int,
     *     school_year_id: int,
     *     academic_level_id: int,
     *     name: string,
     *     max_capacity: int,
     *     titular_user_id: int,
     *     is_active?: bool
     * }  $data
     */
    public function handle(User $actor, array $data): Group
    {
        if (! $actor->hasPermission('groups.manage')) {
            throw new HttpException(403, 'No autorizado para administrar grupos.');
        }

        return DB::transaction(function () use ($actor, $data): Group {
            $parishId = $actor->role === 'admin' ? (int) $data['parish_id'] : (int) $actor->parish_id;

            $group = Group::query()->create([
                'parish_id' => $parishId,
                'school_year_id' => $data['school_year_id'],
                'academic_level_id' => $data['academic_level_id'],
                'name' => $data['name'],
                'max_capacity' => $data['max_capacity'],
                'is_active' => $data['is_active'] ?? true,
            ]);

            $this->assignCatechist->handle($actor, $group, [
                'user_id' => $data['titular_user_id'],
                'role' => GroupCatechist::ROLE_TITULAR,
                'replace_titular' => true,
            ]);

            return $group->fresh(['catechists.user', 'academicLevel', 'schoolYear']) ?? $group;
        });
    }
}
