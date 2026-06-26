<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: roles
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'name' => 'Super Admin',
    'guard_name' => 'web',
    'created_at' => '2022-06-13 00:29:58',
    'updated_at' => '2022-06-12 12:00:00',
  ),
  1 => 
  array (
    'id' => 2,
    'name' => 'Pickup Manager',
    'guard_name' => 'web',
    'created_at' => '2025-08-24 11:54:00',
    'updated_at' => '2025-08-24 11:54:00',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('roles')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('roles')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}