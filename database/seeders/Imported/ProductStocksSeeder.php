<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductStocksSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: product_stocks
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 2,
    'product_id' => 2,
    'variant' => NULL,
    'sku' => NULL,
    'price' => 1200.0,
    'qty' => 99,
    'image' => NULL,
    'created_at' => '2024-08-27 12:04:34',
    'updated_at' => '2024-08-27 12:04:34',
  ),
  1 => 
  array (
    'id' => 3,
    'product_id' => 3,
    'variant' => NULL,
    'sku' => NULL,
    'price' => 2500.0,
    'qty' => 100,
    'image' => NULL,
    'created_at' => '2024-08-27 12:05:12',
    'updated_at' => '2024-08-27 12:05:12',
  ),
  2 => 
  array (
    'id' => 4,
    'product_id' => 4,
    'variant' => NULL,
    'sku' => NULL,
    'price' => 110.0,
    'qty' => 86,
    'image' => NULL,
    'created_at' => '2024-08-27 12:05:58',
    'updated_at' => '2024-11-24 08:03:49',
  ),
  3 => 
  array (
    'id' => 5,
    'product_id' => 5,
    'variant' => NULL,
    'sku' => NULL,
    'price' => 999.0,
    'qty' => 97,
    'image' => NULL,
    'created_at' => '2024-08-27 12:06:31',
    'updated_at' => '2025-08-25 04:02:45',
  ),
  4 => 
  array (
    'id' => 6,
    'product_id' => 6,
    'variant' => NULL,
    'sku' => NULL,
    'price' => 1780.0,
    'qty' => 100,
    'image' => NULL,
    'created_at' => '2024-08-27 12:07:08',
    'updated_at' => '2024-08-27 12:07:08',
  ),
  5 => 
  array (
    'id' => 7,
    'product_id' => 11,
    'variant' => NULL,
    'sku' => NULL,
    'price' => 500.0,
    'qty' => 0,
    'image' => NULL,
    'created_at' => '2024-09-06 14:21:13',
    'updated_at' => '2024-09-06 14:21:13',
  ),
  6 => 
  array (
    'id' => 8,
    'product_id' => 12,
    'variant' => NULL,
    'sku' => NULL,
    'price' => 500.0,
    'qty' => 50,
    'image' => NULL,
    'created_at' => '2024-09-06 14:24:28',
    'updated_at' => '2024-09-06 14:24:28',
  ),
  7 => 
  array (
    'id' => 10,
    'product_id' => 14,
    'variant' => NULL,
    'sku' => NULL,
    'price' => 600.0,
    'qty' => 49,
    'image' => NULL,
    'created_at' => '2024-09-06 14:25:34',
    'updated_at' => '2024-09-06 14:25:34',
  ),
  8 => 
  array (
    'id' => 26,
    'product_id' => 1,
    'variant' => NULL,
    'sku' => NULL,
    'price' => 199.0,
    'qty' => 76,
    'image' => NULL,
    'created_at' => '2024-11-04 08:05:25',
    'updated_at' => '2024-11-24 07:56:18',
  ),
  9 => 
  array (
    'id' => 39,
    'product_id' => 31,
    'variant' => 'AliceBlue',
    'sku' => NULL,
    'price' => 700.0,
    'qty' => 10,
    'image' => NULL,
    'created_at' => '2024-11-20 11:40:34',
    'updated_at' => '2024-11-20 11:40:34',
  ),
  10 => 
  array (
    'id' => 40,
    'product_id' => 31,
    'variant' => 'DarkGreen',
    'sku' => NULL,
    'price' => 700.0,
    'qty' => 10,
    'image' => NULL,
    'created_at' => '2024-11-20 11:40:34',
    'updated_at' => '2024-11-20 11:40:34',
  ),
  11 => 
  array (
    'id' => 41,
    'product_id' => 30,
    'variant' => 'AliceBlue',
    'sku' => NULL,
    'price' => 700.0,
    'qty' => 10,
    'image' => NULL,
    'created_at' => '2024-11-20 11:41:15',
    'updated_at' => '2024-11-20 11:41:15',
  ),
  12 => 
  array (
    'id' => 42,
    'product_id' => 30,
    'variant' => 'DarkGreen',
    'sku' => NULL,
    'price' => 700.0,
    'qty' => 10,
    'image' => NULL,
    'created_at' => '2024-11-20 11:41:15',
    'updated_at' => '2024-11-20 11:41:15',
  ),
  13 => 
  array (
    'id' => 43,
    'product_id' => 29,
    'variant' => 'AliceBlue',
    'sku' => NULL,
    'price' => 700.0,
    'qty' => 10,
    'image' => NULL,
    'created_at' => '2024-11-20 11:41:52',
    'updated_at' => '2024-11-20 11:41:52',
  ),
  14 => 
  array (
    'id' => 44,
    'product_id' => 29,
    'variant' => 'DarkGreen',
    'sku' => NULL,
    'price' => 700.0,
    'qty' => 10,
    'image' => NULL,
    'created_at' => '2024-11-20 11:41:52',
    'updated_at' => '2024-11-20 11:41:52',
  ),
  15 => 
  array (
    'id' => 45,
    'product_id' => 28,
    'variant' => 'AliceBlue',
    'sku' => NULL,
    'price' => 700.0,
    'qty' => 10,
    'image' => NULL,
    'created_at' => '2024-11-20 11:42:27',
    'updated_at' => '2024-11-20 11:42:27',
  ),
  16 => 
  array (
    'id' => 46,
    'product_id' => 28,
    'variant' => 'DarkGreen',
    'sku' => NULL,
    'price' => 700.0,
    'qty' => 10,
    'image' => NULL,
    'created_at' => '2024-11-20 11:42:27',
    'updated_at' => '2024-11-20 11:42:27',
  ),
  17 => 
  array (
    'id' => 47,
    'product_id' => 27,
    'variant' => NULL,
    'sku' => 7,
    'price' => 100.0,
    'qty' => 10,
    'image' => NULL,
    'created_at' => '2024-11-20 18:49:42',
    'updated_at' => '2024-11-20 18:49:42',
  ),
  18 => 
  array (
    'id' => 48,
    'product_id' => 26,
    'variant' => NULL,
    'sku' => NULL,
    'price' => 600.0,
    'qty' => 48,
    'image' => NULL,
    'created_at' => '2024-11-20 18:50:00',
    'updated_at' => '2025-08-24 12:26:35',
  ),
  19 => 
  array (
    'id' => 49,
    'product_id' => 25,
    'variant' => NULL,
    'sku' => NULL,
    'price' => 600.0,
    'qty' => 49,
    'image' => NULL,
    'created_at' => '2024-11-20 18:50:14',
    'updated_at' => '2024-11-20 18:50:14',
  ),
  20 => 
  array (
    'id' => 50,
    'product_id' => 24,
    'variant' => NULL,
    'sku' => NULL,
    'price' => 600.0,
    'qty' => 47,
    'image' => NULL,
    'created_at' => '2024-11-20 18:50:29',
    'updated_at' => '2025-08-25 03:31:54',
  ),
  21 => 
  array (
    'id' => 51,
    'product_id' => 22,
    'variant' => NULL,
    'sku' => NULL,
    'price' => 600.0,
    'qty' => 49,
    'image' => NULL,
    'created_at' => '2024-11-22 09:23:42',
    'updated_at' => '2024-11-22 09:23:42',
  ),
  22 => 
  array (
    'id' => 52,
    'product_id' => 21,
    'variant' => NULL,
    'sku' => NULL,
    'price' => 600.0,
    'qty' => 46,
    'image' => NULL,
    'created_at' => '2024-11-22 09:24:17',
    'updated_at' => '2025-08-25 05:04:03',
  ),
  23 => 
  array (
    'id' => 53,
    'product_id' => 20,
    'variant' => NULL,
    'sku' => NULL,
    'price' => 600.0,
    'qty' => 49,
    'image' => NULL,
    'created_at' => '2024-11-22 09:25:14',
    'updated_at' => '2024-11-22 09:25:14',
  ),
  24 => 
  array (
    'id' => 54,
    'product_id' => 19,
    'variant' => NULL,
    'sku' => NULL,
    'price' => 600.0,
    'qty' => 49,
    'image' => NULL,
    'created_at' => '2024-11-22 09:25:35',
    'updated_at' => '2024-11-22 09:25:35',
  ),
  25 => 
  array (
    'id' => 55,
    'product_id' => 18,
    'variant' => NULL,
    'sku' => NULL,
    'price' => 600.0,
    'qty' => 49,
    'image' => NULL,
    'created_at' => '2024-11-22 09:25:54',
    'updated_at' => '2024-11-22 09:25:54',
  ),
  26 => 
  array (
    'id' => 56,
    'product_id' => 17,
    'variant' => NULL,
    'sku' => NULL,
    'price' => 600.0,
    'qty' => 48,
    'image' => NULL,
    'created_at' => '2024-11-22 09:26:11',
    'updated_at' => '2025-08-24 12:26:35',
  ),
  27 => 
  array (
    'id' => 57,
    'product_id' => 16,
    'variant' => NULL,
    'sku' => NULL,
    'price' => 600.0,
    'qty' => 49,
    'image' => NULL,
    'created_at' => '2024-11-22 09:27:21',
    'updated_at' => '2024-11-22 09:27:21',
  ),
  28 => 
  array (
    'id' => 59,
    'product_id' => 13,
    'variant' => NULL,
    'sku' => NULL,
    'price' => 600.0,
    'qty' => 49,
    'image' => NULL,
    'created_at' => '2024-11-22 09:27:55',
    'updated_at' => '2024-11-22 09:27:55',
  ),
  29 => 
  array (
    'id' => 66,
    'product_id' => 32,
    'variant' => 'AliceBlue',
    'sku' => NULL,
    'price' => 700.0,
    'qty' => 9,
    'image' => NULL,
    'created_at' => '2024-12-21 06:48:01',
    'updated_at' => '2025-08-24 12:26:35',
  ),
  30 => 
  array (
    'id' => 67,
    'product_id' => 32,
    'variant' => 'DarkGreen',
    'sku' => NULL,
    'price' => 700.0,
    'qty' => 10,
    'image' => NULL,
    'created_at' => '2024-12-21 06:48:01',
    'updated_at' => '2024-12-21 06:48:01',
  ),
  31 => 
  array (
    'id' => 83,
    'product_id' => 38,
    'variant' => NULL,
    'sku' => NULL,
    'price' => 25.0,
    'qty' => 10,
    'image' => NULL,
    'created_at' => '2025-08-14 08:33:22',
    'updated_at' => '2025-08-14 08:33:22',
  ),
  32 => 
  array (
    'id' => 84,
    'product_id' => 48,
    'variant' => NULL,
    'sku' => '01k',
    'price' => 100.0,
    'qty' => 100,
    'image' => NULL,
    'created_at' => '2025-08-15 00:16:46',
    'updated_at' => '2025-08-15 00:16:46',
  ),
  33 => 
  array (
    'id' => 85,
    'product_id' => 49,
    'variant' => NULL,
    'sku' => '01k',
    'price' => 100.0,
    'qty' => 100,
    'image' => NULL,
    'created_at' => '2025-08-15 00:17:14',
    'updated_at' => '2025-08-15 00:17:14',
  ),
  34 => 
  array (
    'id' => 86,
    'product_id' => 50,
    'variant' => NULL,
    'sku' => '01k',
    'price' => 100.0,
    'qty' => 100,
    'image' => NULL,
    'created_at' => '2025-08-15 00:17:17',
    'updated_at' => '2025-08-15 00:17:17',
  ),
  35 => 
  array (
    'id' => 87,
    'product_id' => 51,
    'variant' => NULL,
    'sku' => '01k',
    'price' => 100.0,
    'qty' => 100,
    'image' => NULL,
    'created_at' => '2025-08-15 00:17:21',
    'updated_at' => '2025-08-15 00:17:21',
  ),
  36 => 
  array (
    'id' => 88,
    'product_id' => 52,
    'variant' => NULL,
    'sku' => '01k',
    'price' => 100.0,
    'qty' => 100,
    'image' => NULL,
    'created_at' => '2025-08-15 00:17:35',
    'updated_at' => '2025-08-15 00:17:35',
  ),
  37 => 
  array (
    'id' => 102,
    'product_id' => 15,
    'variant' => 'Amethyst-L',
    'sku' => 'Amethyst-L',
    'price' => 600.0,
    'qty' => 7,
    'image' => NULL,
    'created_at' => '2025-09-09 01:20:50',
    'updated_at' => '2025-09-09 01:20:50',
  ),
  38 => 
  array (
    'id' => 103,
    'product_id' => 15,
    'variant' => 'Amethyst-M',
    'sku' => 'Amethyst-M',
    'price' => 800.0,
    'qty' => 10,
    'image' => NULL,
    'created_at' => '2025-09-09 01:20:50',
    'updated_at' => '2025-09-09 01:20:50',
  ),
  39 => 
  array (
    'id' => 104,
    'product_id' => 15,
    'variant' => 'Aqua-L',
    'sku' => 'Aqua-L',
    'price' => 600.0,
    'qty' => 10,
    'image' => NULL,
    'created_at' => '2025-09-09 01:20:50',
    'updated_at' => '2025-09-09 01:20:50',
  ),
  40 => 
  array (
    'id' => 105,
    'product_id' => 15,
    'variant' => 'Aqua-M',
    'sku' => 'Aqua-M',
    'price' => 600.0,
    'qty' => 10,
    'image' => NULL,
    'created_at' => '2025-09-09 01:20:50',
    'updated_at' => '2025-09-09 01:20:50',
  ),
  41 => 
  array (
    'id' => 106,
    'product_id' => 15,
    'variant' => 'Aqua-L',
    'sku' => 'Aqua-L',
    'price' => 600.0,
    'qty' => 10,
    'image' => NULL,
    'created_at' => '2025-09-09 01:20:50',
    'updated_at' => '2025-09-09 01:20:50',
  ),
  42 => 
  array (
    'id' => 107,
    'product_id' => 15,
    'variant' => 'Aqua-M',
    'sku' => 'Aqua-M',
    'price' => 600.0,
    'qty' => 10,
    'image' => NULL,
    'created_at' => '2025-09-09 01:20:50',
    'updated_at' => '2025-09-09 01:20:50',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('product_stocks')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('product_stocks')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}