<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleTranslationsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: role_translations
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'role_id' => 2,
    'name' => 'Pickup Manager',
    'lang' => 'en',
    'created_at' => '2025-08-24 11:54:00',
    'updated_at' => '2025-08-24 11:54:00',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('role_translations')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('role_translations')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}