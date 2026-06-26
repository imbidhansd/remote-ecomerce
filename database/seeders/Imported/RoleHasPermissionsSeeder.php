<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleHasPermissionsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: role_has_permissions
        
        
        
        $rows = array (
  0 => 
  array (
    'permission_id' => 40,
    'role_id' => 2,
  ),
  1 => 
  array (
    'permission_id' => 41,
    'role_id' => 2,
  ),
  2 =>
  array (
    'permission_id' => 252,
    'role_id' => 1,
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('role_has_permissions')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('role_has_permissions')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}