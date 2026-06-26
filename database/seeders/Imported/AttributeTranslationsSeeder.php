<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AttributeTranslationsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: attribute_translations
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'attribute_id' => 3,
    'name' => 'Color',
    'lang' => 'en',
    'created_at' => '2024-09-29 07:00:27',
    'updated_at' => '2024-09-29 07:00:27',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('attribute_translations')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('attribute_translations')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}