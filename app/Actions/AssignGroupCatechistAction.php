<?php

namespace App\Actions;

use App\Models\Group;
use App\Models\GroupCatechist;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AssignGroupCatechistAction
{
    /**
     * @param  array{user_id: int, role: string, replace_titular?: bool}  $data
     */
    public function handle(User $actor, Group $group, array $data): GroupCatechist
    {
        if (! $actor->hasPermission('groups.assign') && ! $actor->hasPermission('groups.manage')) {
            throw new HttpException(403, 'No autorizado para asignar catequistas.');
        }

        if ($actor->role !== 'admin' && $actor->parish_id !== $group->parish_id) {
            throw new HttpException(403, 'No autorizado para esta parroquia.');
        }

        return DB::transaction(function () use ($group, $data): GroupCatechist {
            $locked = Group::query()->lockForUpdate()->findOrFail($group->id);
            $role = $data['role'] ?? GroupCatechist::ROLE_AUXILIAR;
            $replace = (bool) ($data['replace_titular'] ?? true);

            if ($role === GroupCatechist::ROLE_TITULAR) {
                $current = GroupCatechist::query()
                    ->where('group_id', $locked->id)
                    ->where('role', GroupCatechist::ROLE_TITULAR)
                    ->lockForUpdate()
                    ->first();

                if ($current && (int) $current->user_id !== (int) $data['user_id']) {
                    if (! $replace) {
                        throw ValidationException::withMessages([
                            'user_id' => 'El grupo ya tiene un catequista titular.',
                        ]);
                    }

                    $current->update(['role' => GroupCatechist::ROLE_AUXILIAR]);
                }
            }

            $assignment = GroupCatechist::query()->updateOrCreate(
                [
                    'group_id' => $locked->id,
                    'user_id' => $data['user_id'],
                ],
                ['role' => $role],
            );

            return $assignment->fresh('user') ?? $assignment;
        });
    }
}
