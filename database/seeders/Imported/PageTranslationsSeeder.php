<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PageTranslationsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: page_translations
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 2,
    'page_id' => 8,
    'title' => 'Get Quote Now',
    'content' => '<p>Get Quote Now</p>',
    'lang' => 'en',
    'created_at' => '2024-12-07 18:24:21',
    'updated_at' => '2024-12-07 18:24:21',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('page_translations')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('page_translations')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}