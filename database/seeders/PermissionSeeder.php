<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    /**
     * Seed the Escuela Catequística permission catalog and role matrix.
     */
    public function run(): void
    {
        foreach (Permission::CATALOG as $name => $label) {
            Permission::query()->updateOrCreate(
                ['name' => $name],
                ['label' => $label],
            );
        }

        $permissions = Permission::query()->pluck('id', 'name');

        foreach (Permission::ROLE_MATRIX as $role => $names) {
            foreach ($names as $name) {
                $permissionId = $permissions[$name] ?? null;
                if (! $permissionId) {
                    continue;
                }

                DB::table('role_permissions')->updateOrInsert(
                    [
                        'role' => $role,
                        'permission_id' => $permissionId,
                    ],
                    [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                );
            }
        }
    }
}
