<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AssignPermissionsToAdminSeeder extends Seeder
{
    /**
     * Assign all permissions to the Admin role (case-insensitive match).
     * If no Admin role is found, it will attempt to use the first available role.
     */
    public function run()
    {
        // Try common admin role names first
        $role = Role::where('name', 'Admin')
            ->orWhere('name', 'admin')
            ->orWhere('name', 'Administrator')
            ->first();

        if (! $role) {
            // Fallback: pick the first role in the table
            $role = Role::first();
        }

        if (! $role) {
            $this->command->info('No role found to assign permissions to. Create an Admin role and re-run this seeder.');
            return;
        }

        // Assign all permissions to this role
        $permissions = Permission::all();
        if ($permissions->isEmpty()) {
            $this->command->info('No permissions found in the database to assign.');
            return;
        }

        $role->syncPermissions($permissions);

        $this->command->info('Assigned '. $permissions->count() .' permissions to role: '. $role->name);
    }
}
