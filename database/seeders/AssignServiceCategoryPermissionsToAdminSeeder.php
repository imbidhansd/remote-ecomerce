<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class AssignServiceCategoryPermissionsToAdminSeeder extends Seeder
{
	/**
	 * Ensure service category permissions exist and assign them to Admin.
	 */
	public function run(): void
	{
		// Clear cached roles/permissions to avoid stale lookups
		app(PermissionRegistrar::class)->forgetCachedPermissions();

		// Define required permissions for managing service categories
		$names = [
			'view_service_categories',
			'create_service_categories',
			'edit_service_categories',
			'delete_service_categories',
		];

		$permissions = [];
		foreach ($names as $name) {
			$permissions[] = Permission::firstOrCreate([
				'name' => $name,
				'guard_name' => 'web',
			]);
		}

		// Resolve an Admin role (try common names, then fallback to first)
		$role = Role::where('name', 'Admin')
			->orWhere('name', 'admin')
			->orWhere('name', 'Administrator')
			->first();

		if (! $role) {
			$role = Role::first();
		}

		if (! $role) {
			$this->command?->info('No role found; skipping service category permission assignment.');
			return;
		}

		// Grant these specific permissions (non-destructive, preserves others)
		$role->givePermissionTo($permissions);

		$this->command?->info('Assigned service category permissions to role: '. $role->name);
	}
}
