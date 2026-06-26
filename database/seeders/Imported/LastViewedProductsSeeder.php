<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LastViewedProductsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: last_viewed_products
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'user_id' => 8,
    'product_id' => 4,
    'created_at' => '2024-09-10 20:04:33',
    'updated_at' => '2025-08-15 12:37:15',
  ),
  1 => 
  array (
    'id' => 2,
    'user_id' => 17,
    'product_id' => 5,
    'created_at' => '2024-10-10 16:37:20',
    'updated_at' => '2024-10-10 16:37:20',
  ),
  2 => 
  array (
    'id' => 3,
    'user_id' => 26,
    'product_id' => 1,
    'created_at' => '2024-11-24 05:29:10',
    'updated_at' => '2024-12-21 07:39:34',
  ),
  3 => 
  array (
    'id' => 4,
    'user_id' => 26,
    'product_id' => 4,
    'created_at' => '2024-11-24 08:03:33',
    'updated_at' => '2024-11-24 08:03:33',
  ),
  4 => 
  array (
    'id' => 5,
    'user_id' => 8,
    'product_id' => 26,
    'created_at' => '2025-08-21 05:35:19',
    'updated_at' => '2025-08-21 05:35:19',
  ),
  5 => 
  array (
    'id' => 6,
    'user_id' => 8,
    'product_id' => 32,
    'created_at' => '2025-08-22 09:57:37',
    'updated_at' => '2025-08-22 09:57:37',
  ),
  6 => 
  array (
    'id' => 7,
    'user_id' => 8,
    'product_id' => 21,
    'created_at' => '2025-08-22 10:00:06',
    'updated_at' => '2025-08-22 10:00:06',
  ),
  7 => 
  array (
    'id' => 8,
    'user_id' => 8,
    'product_id' => 15,
    'created_at' => '2025-08-22 10:30:40',
    'updated_at' => '2025-08-24 02:24:19',
  ),
  8 => 
  array (
    'id' => 9,
    'user_id' => 8,
    'product_id' => 30,
    'created_at' => '2025-08-23 06:35:42',
    'updated_at' => '2025-08-23 06:35:42',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('last_viewed_products')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('last_viewed_products')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}