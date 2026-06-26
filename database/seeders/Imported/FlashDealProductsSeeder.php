<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FlashDealProductsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: flash_deal_products
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'flash_deal_id' => 1,
    'product_id' => 52,
    'discount' => 0.0,
    'discount_type' => NULL,
    'created_at' => '2025-08-15 06:07:23',
    'updated_at' => '2025-08-15 06:07:23',
  ),
  1 => 
  array (
    'id' => 2,
    'flash_deal_id' => 1,
    'product_id' => 51,
    'discount' => 0.0,
    'discount_type' => NULL,
    'created_at' => '2025-08-15 06:07:23',
    'updated_at' => '2025-08-15 06:07:23',
  ),
  2 => 
  array (
    'id' => 3,
    'flash_deal_id' => 1,
    'product_id' => 50,
    'discount' => 0.0,
    'discount_type' => NULL,
    'created_at' => '2025-08-15 06:07:23',
    'updated_at' => '2025-08-15 06:07:23',
  ),
  3 => 
  array (
    'id' => 4,
    'flash_deal_id' => 1,
    'product_id' => 49,
    'discount' => 0.0,
    'discount_type' => NULL,
    'created_at' => '2025-08-15 06:07:23',
    'updated_at' => '2025-08-15 06:07:23',
  ),
  4 => 
  array (
    'id' => 5,
    'flash_deal_id' => 1,
    'product_id' => 48,
    'discount' => 0.0,
    'discount_type' => NULL,
    'created_at' => '2025-08-15 06:07:23',
    'updated_at' => '2025-08-15 06:07:23',
  ),
  5 => 
  array (
    'id' => 11,
    'flash_deal_id' => 2,
    'product_id' => 52,
    'discount' => 0.0,
    'discount_type' => NULL,
    'created_at' => '2025-08-15 06:10:11',
    'updated_at' => '2025-08-15 06:10:11',
  ),
  6 => 
  array (
    'id' => 12,
    'flash_deal_id' => 2,
    'product_id' => 51,
    'discount' => 0.0,
    'discount_type' => NULL,
    'created_at' => '2025-08-15 06:10:11',
    'updated_at' => '2025-08-15 06:10:11',
  ),
  7 => 
  array (
    'id' => 13,
    'flash_deal_id' => 2,
    'product_id' => 50,
    'discount' => 0.0,
    'discount_type' => NULL,
    'created_at' => '2025-08-15 06:10:11',
    'updated_at' => '2025-08-15 06:10:11',
  ),
  8 => 
  array (
    'id' => 14,
    'flash_deal_id' => 2,
    'product_id' => 49,
    'discount' => 0.0,
    'discount_type' => NULL,
    'created_at' => '2025-08-15 06:10:11',
    'updated_at' => '2025-08-15 06:10:11',
  ),
  9 => 
  array (
    'id' => 15,
    'flash_deal_id' => 2,
    'product_id' => 48,
    'discount' => 0.0,
    'discount_type' => NULL,
    'created_at' => '2025-08-15 06:10:11',
    'updated_at' => '2025-08-15 06:10:11',
  ),
  10 => 
  array (
    'id' => 16,
    'flash_deal_id' => 3,
    'product_id' => 17,
    'discount' => 0.0,
    'discount_type' => NULL,
    'created_at' => '2025-08-15 06:11:46',
    'updated_at' => '2025-08-15 06:11:46',
  ),
  11 => 
  array (
    'id' => 17,
    'flash_deal_id' => 3,
    'product_id' => 16,
    'discount' => 0.0,
    'discount_type' => NULL,
    'created_at' => '2025-08-15 06:11:46',
    'updated_at' => '2025-08-15 06:11:46',
  ),
  12 => 
  array (
    'id' => 18,
    'flash_deal_id' => 3,
    'product_id' => 15,
    'discount' => 0.0,
    'discount_type' => NULL,
    'created_at' => '2025-08-15 06:11:46',
    'updated_at' => '2025-08-15 06:11:46',
  ),
  13 => 
  array (
    'id' => 19,
    'flash_deal_id' => 3,
    'product_id' => 14,
    'discount' => 0.0,
    'discount_type' => NULL,
    'created_at' => '2025-08-15 06:11:46',
    'updated_at' => '2025-08-15 06:11:46',
  ),
  14 => 
  array (
    'id' => 20,
    'flash_deal_id' => 3,
    'product_id' => 13,
    'discount' => 0.0,
    'discount_type' => NULL,
    'created_at' => '2025-08-15 06:11:46',
    'updated_at' => '2025-08-15 06:11:46',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('flash_deal_products')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('flash_deal_products')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}