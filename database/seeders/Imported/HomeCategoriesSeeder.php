<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HomeCategoriesSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: home_categories
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'category_id' => 1,
    'subsubcategories' => '["1"]',
    'status' => 1,
    'created_at' => '2019-03-12 06:38:23',
    'updated_at' => '2019-03-12 06:38:23',
  ),
  1 => 
  array (
    'id' => 2,
    'category_id' => 2,
    'subsubcategories' => '["10"]',
    'status' => 1,
    'created_at' => '2019-03-12 06:44:54',
    'updated_at' => '2019-03-12 06:44:54',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('home_categories')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('home_categories')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}