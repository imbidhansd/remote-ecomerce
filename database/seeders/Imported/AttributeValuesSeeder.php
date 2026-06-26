<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AttributeValuesSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: attribute_values
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'attribute_id' => 1,
    'value' => 'L',
    'color_code' => NULL,
    'created_at' => '2025-08-23 04:45:47',
    'updated_at' => '2025-08-23 04:45:47',
  ),
  1 => 
  array (
    'id' => 2,
    'attribute_id' => 1,
    'value' => 'M',
    'color_code' => NULL,
    'created_at' => '2025-08-23 04:45:54',
    'updated_at' => '2025-08-23 04:45:54',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('attribute_values')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('attribute_values')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}