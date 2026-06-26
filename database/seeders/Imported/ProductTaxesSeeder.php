<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductTaxesSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: product_taxes
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 2,
    'product_id' => 2,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-08-27 12:04:34',
    'updated_at' => '2024-08-27 12:04:34',
  ),
  1 => 
  array (
    'id' => 3,
    'product_id' => 3,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-08-27 12:05:12',
    'updated_at' => '2024-08-27 12:05:12',
  ),
  2 => 
  array (
    'id' => 4,
    'product_id' => 4,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-08-27 12:05:58',
    'updated_at' => '2024-08-27 12:05:58',
  ),
  3 => 
  array (
    'id' => 5,
    'product_id' => 5,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-08-27 12:06:31',
    'updated_at' => '2024-08-27 12:06:31',
  ),
  4 => 
  array (
    'id' => 6,
    'product_id' => 6,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-08-27 12:07:08',
    'updated_at' => '2024-08-27 12:07:08',
  ),
  5 => 
  array (
    'id' => 7,
    'product_id' => 11,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-09-06 14:21:13',
    'updated_at' => '2024-09-06 14:21:13',
  ),
  6 => 
  array (
    'id' => 8,
    'product_id' => 12,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-09-06 14:24:28',
    'updated_at' => '2024-09-06 14:24:28',
  ),
  7 => 
  array (
    'id' => 10,
    'product_id' => 14,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-09-06 14:25:34',
    'updated_at' => '2024-09-06 14:25:34',
  ),
  8 => 
  array (
    'id' => 26,
    'product_id' => 1,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-11-04 08:05:25',
    'updated_at' => '2024-11-04 08:05:25',
  ),
  9 => 
  array (
    'id' => 33,
    'product_id' => 31,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-11-20 11:40:34',
    'updated_at' => '2024-11-20 11:40:34',
  ),
  10 => 
  array (
    'id' => 34,
    'product_id' => 30,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-11-20 11:41:15',
    'updated_at' => '2024-11-20 11:41:15',
  ),
  11 => 
  array (
    'id' => 35,
    'product_id' => 29,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-11-20 11:41:52',
    'updated_at' => '2024-11-20 11:41:52',
  ),
  12 => 
  array (
    'id' => 36,
    'product_id' => 28,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-11-20 11:42:27',
    'updated_at' => '2024-11-20 11:42:27',
  ),
  13 => 
  array (
    'id' => 37,
    'product_id' => 27,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-11-20 18:49:42',
    'updated_at' => '2024-11-20 18:49:42',
  ),
  14 => 
  array (
    'id' => 38,
    'product_id' => 26,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-11-20 18:50:00',
    'updated_at' => '2024-11-20 18:50:00',
  ),
  15 => 
  array (
    'id' => 39,
    'product_id' => 25,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-11-20 18:50:14',
    'updated_at' => '2024-11-20 18:50:14',
  ),
  16 => 
  array (
    'id' => 40,
    'product_id' => 24,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-11-20 18:50:29',
    'updated_at' => '2024-11-20 18:50:29',
  ),
  17 => 
  array (
    'id' => 41,
    'product_id' => 22,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-11-22 09:23:42',
    'updated_at' => '2024-11-22 09:23:42',
  ),
  18 => 
  array (
    'id' => 42,
    'product_id' => 21,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-11-22 09:24:17',
    'updated_at' => '2024-11-22 09:24:17',
  ),
  19 => 
  array (
    'id' => 43,
    'product_id' => 20,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-11-22 09:25:14',
    'updated_at' => '2024-11-22 09:25:14',
  ),
  20 => 
  array (
    'id' => 44,
    'product_id' => 19,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-11-22 09:25:35',
    'updated_at' => '2024-11-22 09:25:35',
  ),
  21 => 
  array (
    'id' => 45,
    'product_id' => 18,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-11-22 09:25:54',
    'updated_at' => '2024-11-22 09:25:54',
  ),
  22 => 
  array (
    'id' => 46,
    'product_id' => 17,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-11-22 09:26:11',
    'updated_at' => '2024-11-22 09:26:11',
  ),
  23 => 
  array (
    'id' => 47,
    'product_id' => 16,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-11-22 09:27:21',
    'updated_at' => '2024-11-22 09:27:21',
  ),
  24 => 
  array (
    'id' => 49,
    'product_id' => 13,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-11-22 09:27:55',
    'updated_at' => '2024-11-22 09:27:55',
  ),
  25 => 
  array (
    'id' => 54,
    'product_id' => 32,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2024-12-21 06:48:01',
    'updated_at' => '2024-12-21 06:48:01',
  ),
  26 => 
  array (
    'id' => 70,
    'product_id' => 38,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2025-08-14 08:33:22',
    'updated_at' => '2025-08-14 08:33:22',
  ),
  27 => 
  array (
    'id' => 71,
    'product_id' => 48,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2025-08-15 00:16:46',
    'updated_at' => '2025-08-15 00:16:46',
  ),
  28 => 
  array (
    'id' => 72,
    'product_id' => 49,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2025-08-15 00:17:14',
    'updated_at' => '2025-08-15 00:17:14',
  ),
  29 => 
  array (
    'id' => 73,
    'product_id' => 50,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2025-08-15 00:17:17',
    'updated_at' => '2025-08-15 00:17:17',
  ),
  30 => 
  array (
    'id' => 74,
    'product_id' => 51,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2025-08-15 00:17:21',
    'updated_at' => '2025-08-15 00:17:21',
  ),
  31 => 
  array (
    'id' => 75,
    'product_id' => 52,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2025-08-15 00:17:35',
    'updated_at' => '2025-08-15 00:17:35',
  ),
  32 => 
  array (
    'id' => 80,
    'product_id' => 15,
    'tax_id' => 3,
    'tax' => 0.0,
    'tax_type' => 'amount',
    'created_at' => '2025-09-09 01:20:50',
    'updated_at' => '2025-09-09 01:20:50',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('product_taxes')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('product_taxes')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}