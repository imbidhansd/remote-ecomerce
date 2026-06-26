<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StaffSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: staff
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'user_id' => 356,
    'role_id' => 2,
    'created_at' => '2025-08-24 11:54:45',
    'updated_at' => '2025-08-24 11:54:45',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('staff')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('staff')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}