<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoryTranslationsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: category_translations
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'category_id' => 38,
    'name' => 'Groceries & Household',
    'lang' => 'en',
    'created_at' => '2024-08-27 12:14:45',
    'updated_at' => '2024-08-27 12:14:45',
  ),
  1 => 
  array (
    'id' => 2,
    'category_id' => 39,
    'name' => 'Health & Personal Care',
    'lang' => 'en',
    'created_at' => '2024-08-27 12:16:29',
    'updated_at' => '2024-08-27 12:16:29',
  ),
  2 => 
  array (
    'id' => 3,
    'category_id' => 40,
    'name' => 'Home & Appliances',
    'lang' => 'en',
    'created_at' => '2024-08-27 12:16:38',
    'updated_at' => '2024-08-27 12:16:38',
  ),
  3 => 
  array (
    'id' => 4,
    'category_id' => 20,
    'name' => 'Beauty',
    'lang' => 'en',
    'created_at' => '2024-08-27 12:16:51',
    'updated_at' => '2024-08-27 12:16:51',
  ),
  4 => 
  array (
    'id' => 5,
    'category_id' => 33,
    'name' => 'Clothing, Shoes & Accessories',
    'lang' => 'en',
    'created_at' => '2024-08-27 12:17:01',
    'updated_at' => '2024-08-27 12:17:01',
  ),
  5 => 
  array (
    'id' => 6,
    'category_id' => 30,
    'name' => 'Electronics',
    'lang' => 'en',
    'created_at' => '2024-08-27 12:17:11',
    'updated_at' => '2024-08-27 12:17:11',
  ),
  6 => 
  array (
    'id' => 7,
    'category_id' => 35,
    'name' => 'Electronics',
    'lang' => 'en',
    'created_at' => '2024-08-27 12:18:01',
    'updated_at' => '2024-08-27 12:18:01',
  ),
  7 => 
  array (
    'id' => 8,
    'category_id' => 11,
    'name' => 'Virtual Shopping Assistants',
    'lang' => 'en',
    'created_at' => '2024-08-27 12:22:01',
    'updated_at' => '2024-08-27 12:22:01',
  ),
  8 => 
  array (
    'id' => 9,
    'category_id' => 14,
    'name' => 'Automotive & DIY',
    'lang' => 'en',
    'created_at' => '2024-08-27 12:22:23',
    'updated_at' => '2024-08-27 12:22:23',
  ),
  9 => 
  array (
    'id' => 10,
    'category_id' => 42,
    'name' => 'Office & Stationery',
    'lang' => 'en',
    'created_at' => '2024-09-06 14:38:32',
    'updated_at' => '2024-09-06 14:38:32',
  ),
  10 => 
  array (
    'id' => 11,
    'category_id' => 27,
    'name' => 'Books & Courses',
    'lang' => 'en',
    'created_at' => '2024-09-06 15:03:34',
    'updated_at' => '2024-09-06 15:03:34',
  ),
  11 => 
  array (
    'id' => 12,
    'category_id' => 32,
    'name' => 'Camping & Outdoor',
    'lang' => 'en',
    'created_at' => '2024-09-06 15:04:16',
    'updated_at' => '2024-09-06 15:04:16',
  ),
  12 => 
  array (
    'id' => 13,
    'category_id' => 36,
    'name' => 'Gaming & Media',
    'lang' => 'en',
    'created_at' => '2024-09-06 15:08:48',
    'updated_at' => '2024-09-06 15:08:48',
  ),
  13 => 
  array (
    'id' => 14,
    'category_id' => 37,
    'name' => 'Garden, Pool & Patio',
    'lang' => 'en',
    'created_at' => '2024-09-06 15:09:28',
    'updated_at' => '2024-09-06 15:09:28',
  ),
  14 => 
  array (
    'id' => 15,
    'category_id' => 44,
    'name' => 'Sport & Training',
    'lang' => 'en',
    'created_at' => '2025-08-15 06:01:09',
    'updated_at' => '2025-08-15 06:01:09',
  ),
  15 => 
  array (
    'id' => 16,
    'category_id' => 43,
    'name' => 'Pets',
    'lang' => 'en',
    'created_at' => '2025-08-15 06:03:34',
    'updated_at' => '2025-08-15 06:03:34',
  ),
  16 => 
  array (
    'id' => 17,
    'category_id' => 45,
    'name' => 'Toys',
    'lang' => 'en',
    'created_at' => '2025-08-15 06:03:51',
    'updated_at' => '2025-08-15 06:03:51',
  ),
  17 => 
  array (
    'id' => 18,
    'category_id' => 41,
    'name' => 'Liquor',
    'lang' => 'en',
    'created_at' => '2025-08-15 06:05:18',
    'updated_at' => '2025-08-15 06:05:18',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('category_translations')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('category_translations')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}