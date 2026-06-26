<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FlashDealsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: flash_deals
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'title' => 'Big Is Comeing',
    'start_date' => 1755194400,
    'end_date' => 1757959140,
    'status' => 1,
    'featured' => 1,
    'background_color' => NULL,
    'text_color' => NULL,
    'banner' => 193,
    'slug' => 'big-is-comeing-bSWcx',
    'created_at' => '2025-08-15 06:07:23',
    'updated_at' => '2025-08-15 06:12:04',
  ),
  1 => 
  array (
    'id' => 2,
    'title' => 'Big Is Comeing',
    'start_date' => 1755194400,
    'end_date' => 1757959140,
    'status' => 1,
    'featured' => 0,
    'background_color' => NULL,
    'text_color' => NULL,
    'banner' => 200,
    'slug' => 'big-is-comeing-ixfEk',
    'created_at' => '2025-08-15 06:07:23',
    'updated_at' => '2025-08-15 06:12:04',
  ),
  2 => 
  array (
    'id' => 3,
    'title' => 'Big is coming',
    'start_date' => 1755194400,
    'end_date' => 1757959140,
    'status' => 1,
    'featured' => 0,
    'background_color' => NULL,
    'text_color' => NULL,
    'banner' => 187,
    'slug' => 'big-is-coming-OWdAh',
    'created_at' => '2025-08-15 06:11:46',
    'updated_at' => '2025-08-15 06:11:57',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('flash_deals')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('flash_deals')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}