<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CombinedOrdersSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: combined_orders
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'user_id' => 8,
    'shipping_address' => '{"name":"Mr. Customer","email":"customer@example.com","address":"Abc Tower","country":"South Africa","state":"Captown","city":"City","postal_code":"1200","phone":"+2712345678"}',
    'grand_total' => 0.0,
    'request' => NULL,
    'receipt' => NULL,
    'created_at' => '2024-09-10 20:14:08',
    'updated_at' => '2024-09-10 20:14:08',
  ),
  1 => 
  array (
    'id' => 2,
    'user_id' => 8,
    'shipping_address' => '{"name":"Mr. Customer","email":"customer@example.com","address":"Abc Tower","country":"South Africa","state":"Captown","city":"City","postal_code":"1200","phone":"+2712345678"}',
    'grand_total' => 0.0,
    'request' => NULL,
    'receipt' => NULL,
    'created_at' => '2024-09-10 20:14:30',
    'updated_at' => '2024-09-10 20:14:30',
  ),
  2 => 
  array (
    'id' => 3,
    'user_id' => 8,
    'shipping_address' => '{"name":"Mr. Customer","email":"customer@example.com","address":"Address 2","country":"South Africa","state":"Captown","city":"City","postal_code":"1300","phone":"+271234567890"}',
    'grand_total' => 0.0,
    'request' => NULL,
    'receipt' => NULL,
    'created_at' => '2024-09-15 05:43:29',
    'updated_at' => '2024-09-15 05:43:29',
  ),
  3 => 
  array (
    'id' => 4,
    'user_id' => 17,
    'shipping_address' => '{"name":"Rupom Ahmed","email":"venomfate939@gmail.com","address":"6\\/B RN Road, Jashore","country":"South Africa","state":"Captown","city":"City","postal_code":"6665","phone":"+2701522109252"}',
    'grand_total' => 0.0,
    'request' => NULL,
    'receipt' => NULL,
    'created_at' => '2024-10-10 16:40:45',
    'updated_at' => '2024-10-10 16:40:45',
  ),
  4 => 
  array (
    'id' => 5,
    'user_id' => 17,
    'shipping_address' => '{"name":"Rupom Ahmed","email":"venomfate939@gmail.com","address":"6\\/B RN Road, Jashore","country":"South Africa","state":"Captown","city":"City","postal_code":"6665","phone":"+2701522109252"}',
    'grand_total' => 0.0,
    'request' => NULL,
    'receipt' => NULL,
    'created_at' => '2024-10-10 16:40:55',
    'updated_at' => '2024-10-10 16:40:55',
  ),
  5 => 
  array (
    'id' => 6,
    'user_id' => 26,
    'shipping_address' => '{"name":"Hasan Zobaer","email":"h.zobaer460@gmail.com","address":"219\\/Jha Vuyyanpara Auto Stand","country":"South Africa","state":"Captown","city":"City","postal_code":"11435","phone":"+2795945954"}',
    'grand_total' => 0.0,
    'request' => NULL,
    'receipt' => NULL,
    'created_at' => '2024-11-24 05:31:47',
    'updated_at' => '2024-11-24 05:31:47',
  ),
  6 => 
  array (
    'id' => 7,
    'user_id' => 26,
    'shipping_address' => '{"name":"Hasan Zobaer","email":"h.zobaer460@gmail.com","address":"219\\/Jha Vuyyanpara Auto Stand","country":"South Africa","state":"Captown","city":"City","postal_code":"11435","phone":"+2795945954"}',
    'grand_total' => 0.0,
    'request' => NULL,
    'receipt' => NULL,
    'created_at' => '2024-11-24 05:32:31',
    'updated_at' => '2024-11-24 05:32:31',
  ),
  7 => 
  array (
    'id' => 8,
    'user_id' => 26,
    'shipping_address' => '{"name":"Hasan Zobaer","email":"h.zobaer460@gmail.com","address":"219\\/Jha Vuyyanpara Auto Stand","country":"South Africa","state":"Captown","city":"City","postal_code":"11435","phone":"+2795945954"}',
    'grand_total' => 0.0,
    'request' => NULL,
    'receipt' => NULL,
    'created_at' => '2024-11-24 07:55:25',
    'updated_at' => '2024-11-24 07:55:25',
  ),
  8 => 
  array (
    'id' => 9,
    'user_id' => 26,
    'shipping_address' => '{"name":"Hasan Zobaer","email":"h.zobaer460@gmail.com","address":"219\\/Jha Vuyyanpara Auto Stand","country":"South Africa","state":"Captown","city":"City","postal_code":"11435","phone":"+2795945954"}',
    'grand_total' => 1204.0,
    'request' => NULL,
    'receipt' => NULL,
    'created_at' => '2024-11-24 07:56:18',
    'updated_at' => '2024-11-24 07:56:18',
  ),
  9 => 
  array (
    'id' => 10,
    'user_id' => 26,
    'shipping_address' => '{"name":"Hasan Zobaer","email":"h.zobaer460@gmail.com","address":"219\\/Jha Vuyyanpara Auto Stand","country":"South Africa","state":"Captown","city":"City","postal_code":"11435","phone":"+2795945954"}',
    'grand_total' => 670.0,
    'request' => NULL,
    'receipt' => NULL,
    'created_at' => '2024-11-24 08:03:49',
    'updated_at' => '2024-11-24 08:03:49',
  ),
  10 => 
  array (
    'id' => 11,
    'user_id' => 8,
    'shipping_address' => '{"name":"Mr. Bumppa","email":"customer@example.com","address":"Abc Tower","country":"South Africa","state":"Captown","city":"City","postal_code":"1200","phone":"+2712345678"}',
    'grand_total' => 2915.0,
    'request' => NULL,
    'receipt' => NULL,
    'created_at' => '2025-08-24 12:26:34',
    'updated_at' => '2025-08-24 12:26:35',
  ),
  11 => 
  array (
    'id' => 12,
    'user_id' => 8,
    'shipping_address' => '{"name":"Mr. Bumppa","email":"customer@example.com","address":"Abc Tower","country":"South Africa","state":"Captown","city":"City","postal_code":"1200","phone":"+2712345678"}',
    'grand_total' => 610.0,
    'request' => NULL,
    'receipt' => NULL,
    'created_at' => '2025-08-24 12:31:48',
    'updated_at' => '2025-08-24 12:31:48',
  ),
  12 => 
  array (
    'id' => 13,
    'user_id' => 8,
    'shipping_address' => '{"name":"Mr. Bumppa","email":"customer@example.com","address":"Abc Tower","country":"South Africa","state":"Captown","city":"City","postal_code":"1200","phone":"+2712345678"}',
    'grand_total' => 610.0,
    'request' => NULL,
    'receipt' => NULL,
    'created_at' => '2025-08-25 03:31:54',
    'updated_at' => '2025-08-25 03:31:54',
  ),
  13 => 
  array (
    'id' => 14,
    'user_id' => 8,
    'shipping_address' => '{"name":"Mr. Bumppa","email":"customer@example.com","address":"Abc Tower","country":"South Africa","state":"Captown","city":"City","postal_code":"1200","phone":"+2712345678"}',
    'grand_total' => 1099.0,
    'request' => NULL,
    'receipt' => NULL,
    'created_at' => '2025-08-25 04:02:45',
    'updated_at' => '2025-08-25 04:02:45',
  ),
  14 => 
  array (
    'id' => 15,
    'user_id' => 8,
    'shipping_address' => '{"name":"Mr. Bumppa","email":"customer@example.com","address":"Abc Tower","country":"South Africa","state":"Captown","city":"City","postal_code":"1200","phone":"+2712345678"}',
    'grand_total' => 685.0,
    'request' => NULL,
    'receipt' => NULL,
    'created_at' => '2025-08-25 04:05:13',
    'updated_at' => '2025-08-25 04:05:13',
  ),
  15 => 
  array (
    'id' => 16,
    'user_id' => 8,
    'shipping_address' => '{"name":"Mr. Bumppa","email":"customer@example.com","address":"Abc Tower","country":"South Africa","state":"Captown","city":"City","postal_code":"1200","phone":"+2712345678"}',
    'grand_total' => 685.0,
    'request' => NULL,
    'receipt' => NULL,
    'created_at' => '2025-08-25 04:12:00',
    'updated_at' => '2025-08-25 04:12:00',
  ),
  16 => 
  array (
    'id' => 17,
    'user_id' => 8,
    'shipping_address' => '{"name":"Mr. Bumppa","email":"customer@example.com","address":"Abc Tower","country":"South Africa","state":"Captown","city":"City","postal_code":"1200","phone":"+2712345678"}',
    'grand_total' => 1195.0,
    'request' => NULL,
    'receipt' => NULL,
    'created_at' => '2025-08-25 05:04:03',
    'updated_at' => '2025-08-25 05:04:03',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('combined_orders')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('combined_orders')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}