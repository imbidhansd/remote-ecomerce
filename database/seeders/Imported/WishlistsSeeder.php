<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WishlistsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: wishlists
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'user_id' => 8,
    'product_id' => 9,
    'created_at' => '2025-08-19 05:47:31',
    'updated_at' => '2025-08-19 05:47:31',
  ),
  1 => 
  array (
    'id' => 2,
    'user_id' => 8,
    'product_id' => 13,
    'created_at' => '2025-08-21 04:10:16',
    'updated_at' => '2025-08-21 04:10:16',
  ),
  2 => 
  array (
    'id' => 4,
    'user_id' => 8,
    'product_id' => 26,
    'created_at' => '2025-08-21 05:34:05',
    'updated_at' => '2025-08-21 05:34:05',
  ),
  3 => 
  array (
    'id' => 5,
    'user_id' => 8,
    'product_id' => 15,
    'created_at' => '2025-08-23 04:37:40',
    'updated_at' => '2025-08-23 04:37:40',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('wishlists')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('wishlists')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}