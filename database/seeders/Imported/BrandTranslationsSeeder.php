<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BrandTranslationsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: brand_translations
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'brand_id' => 3,
    'name' => 'Apple',
    'lang' => 'en',
    'created_at' => '2024-08-27 12:09:04',
    'updated_at' => '2024-08-27 12:09:04',
  ),
  1 => 
  array (
    'id' => 2,
    'brand_id' => 5,
    'name' => 'Ashley',
    'lang' => 'en',
    'created_at' => '2024-08-27 12:09:26',
    'updated_at' => '2024-08-27 12:09:26',
  ),
  2 => 
  array (
    'id' => 3,
    'brand_id' => 1,
    'name' => 'Gucci',
    'lang' => 'en',
    'created_at' => '2024-08-27 12:10:10',
    'updated_at' => '2024-08-27 12:10:10',
  ),
  3 => 
  array (
    'id' => 4,
    'brand_id' => 2,
    'name' => 'Louis Vuitton',
    'lang' => 'en',
    'created_at' => '2024-08-27 12:10:18',
    'updated_at' => '2024-08-27 12:10:18',
  ),
  4 => 
  array (
    'id' => 5,
    'brand_id' => 4,
    'name' => 'Nike',
    'lang' => 'en',
    'created_at' => '2024-08-27 12:10:24',
    'updated_at' => '2024-08-27 12:10:24',
  ),
  5 => 
  array (
    'id' => 6,
    'brand_id' => 6,
    'name' => 'Zara',
    'lang' => 'en',
    'created_at' => '2024-08-27 12:10:32',
    'updated_at' => '2024-08-27 12:10:32',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('brand_translations')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('brand_translations')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}