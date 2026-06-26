<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogCategoriesSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: blog_categories
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'category_name' => 'Test',
    'slug' => 'Test',
    'created_at' => '2024-11-13 09:23:50',
    'updated_at' => '2024-11-13 09:23:50',
    'deleted_at' => NULL,
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('blog_categories')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('blog_categories')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}