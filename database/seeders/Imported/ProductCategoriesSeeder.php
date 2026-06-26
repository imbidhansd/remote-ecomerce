<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductCategoriesSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: product_categories
        
        
        
        $rows = array (
  0 => 
  array (
    'product_id' => 1,
    'category_id' => 33,
  ),
  1 => 
  array (
    'product_id' => 2,
    'category_id' => 33,
  ),
  2 => 
  array (
    'product_id' => 3,
    'category_id' => 33,
  ),
  3 => 
  array (
    'product_id' => 4,
    'category_id' => 33,
  ),
  4 => 
  array (
    'product_id' => 5,
    'category_id' => 35,
  ),
  5 => 
  array (
    'product_id' => 6,
    'category_id' => 40,
  ),
  6 => 
  array (
    'product_id' => 11,
    'category_id' => 11,
  ),
  7 => 
  array (
    'product_id' => 12,
    'category_id' => 14,
  ),
  8 => 
  array (
    'product_id' => 13,
    'category_id' => 35,
  ),
  9 => 
  array (
    'product_id' => 14,
    'category_id' => 39,
  ),
  10 => 
  array (
    'product_id' => 15,
    'category_id' => 42,
  ),
  11 => 
  array (
    'product_id' => 16,
    'category_id' => 20,
  ),
  12 => 
  array (
    'product_id' => 17,
    'category_id' => 27,
  ),
  13 => 
  array (
    'product_id' => 18,
    'category_id' => 32,
  ),
  14 => 
  array (
    'product_id' => 19,
    'category_id' => 33,
  ),
  15 => 
  array (
    'product_id' => 20,
    'category_id' => 36,
  ),
  16 => 
  array (
    'product_id' => 21,
    'category_id' => 37,
  ),
  17 => 
  array (
    'product_id' => 22,
    'category_id' => 45,
  ),
  18 => 
  array (
    'product_id' => 24,
    'category_id' => 11,
  ),
  19 => 
  array (
    'product_id' => 24,
    'category_id' => 14,
  ),
  20 => 
  array (
    'product_id' => 24,
    'category_id' => 45,
  ),
  21 => 
  array (
    'product_id' => 25,
    'category_id' => 20,
  ),
  22 => 
  array (
    'product_id' => 25,
    'category_id' => 45,
  ),
  23 => 
  array (
    'product_id' => 26,
    'category_id' => 27,
  ),
  24 => 
  array (
    'product_id' => 26,
    'category_id' => 45,
  ),
  25 => 
  array (
    'product_id' => 27,
    'category_id' => 20,
  ),
  26 => 
  array (
    'product_id' => 28,
    'category_id' => 35,
  ),
  27 => 
  array (
    'product_id' => 29,
    'category_id' => 35,
  ),
  28 => 
  array (
    'product_id' => 30,
    'category_id' => 35,
  ),
  29 => 
  array (
    'product_id' => 31,
    'category_id' => 35,
  ),
  30 => 
  array (
    'product_id' => 32,
    'category_id' => 35,
  ),
  31 => 
  array (
    'product_id' => 38,
    'category_id' => 11,
  ),
  32 => 
  array (
    'product_id' => 48,
    'category_id' => 20,
  ),
  33 => 
  array (
    'product_id' => 49,
    'category_id' => 20,
  ),
  34 => 
  array (
    'product_id' => 50,
    'category_id' => 20,
  ),
  35 => 
  array (
    'product_id' => 51,
    'category_id' => 20,
  ),
  36 => 
  array (
    'product_id' => 52,
    'category_id' => 20,
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('product_categories')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('product_categories')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}