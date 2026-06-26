<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AttributesSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: attributes
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'name' => 'Size',
    'created_at' => '2020-02-24 05:55:07',
    'updated_at' => '2020-02-24 05:55:07',
  ),
  1 => 
  array (
    'id' => 2,
    'name' => 'Fabric',
    'created_at' => '2020-02-24 05:55:13',
    'updated_at' => '2020-02-24 05:55:13',
  ),
  2 => 
  array (
    'id' => 3,
    'name' => 'Color',
    'created_at' => '2024-09-29 07:00:27',
    'updated_at' => '2024-09-29 07:00:27',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('attributes')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('attributes')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}