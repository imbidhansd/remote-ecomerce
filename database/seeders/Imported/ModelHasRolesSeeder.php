<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModelHasRolesSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: model_has_roles
        
        
        
        $rows = array (
  0 => 
  array (
    'role_id' => 1,
    'model_type' => 'App\\Models\\User',
    'model_id' => 9,
  ),
  1 => 
  array (
    'role_id' => 2,
    'model_type' => 'App\\Models\\User',
    'model_id' => 356,
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('model_has_roles')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('model_has_roles')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}