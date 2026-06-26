<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderDetailsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: order_details
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'order_id' => 9,
    'seller_id' => 9,
    'product_id' => 1,
    'variation' => NULL,
    'price' => 1194.0,
    'tax' => 0.0,
    'shipping_cost' => 10.0,
    'quantity' => 6,
    'payment_status' => 'paid',
    'delivery_status' => 'delivered',
    'shipping_type' => 'home_delivery',
    'pickup_point_id' => NULL,
    'product_referral_code' => NULL,
    'earn_point' => NULL,
    'created_at' => '2024-11-24 07:56:18',
    'updated_at' => '2024-11-24 08:12:21',
  ),
  1 => 
  array (
    'id' => 2,
    'order_id' => 10,
    'seller_id' => 9,
    'product_id' => 4,
    'variation' => NULL,
    'price' => 660.0,
    'tax' => 0.0,
    'shipping_cost' => 10.0,
    'quantity' => 6,
    'payment_status' => 'paid',
    'delivery_status' => 'confirmed',
    'shipping_type' => 'home_delivery',
    'pickup_point_id' => NULL,
    'product_referral_code' => NULL,
    'earn_point' => NULL,
    'created_at' => '2024-11-24 08:03:49',
    'updated_at' => '2024-11-24 08:06:04',
  ),
  2 => 
  array (
    'id' => 3,
    'order_id' => 11,
    'seller_id' => 12,
    'product_id' => 26,
    'variation' => NULL,
    'price' => 510.0,
    'tax' => 0.0,
    'shipping_cost' => 20.0,
    'quantity' => 1,
    'payment_status' => 'unpaid',
    'delivery_status' => 'pending',
    'shipping_type' => 'home_delivery',
    'pickup_point_id' => NULL,
    'product_referral_code' => NULL,
    'earn_point' => NULL,
    'created_at' => '2025-08-24 12:26:35',
    'updated_at' => '2025-08-24 12:26:35',
  ),
  3 => 
  array (
    'id' => 4,
    'order_id' => 11,
    'seller_id' => 12,
    'product_id' => 24,
    'variation' => NULL,
    'price' => 510.0,
    'tax' => 0.0,
    'shipping_cost' => 20.0,
    'quantity' => 1,
    'payment_status' => 'unpaid',
    'delivery_status' => 'pending',
    'shipping_type' => 'home_delivery',
    'pickup_point_id' => NULL,
    'product_referral_code' => NULL,
    'earn_point' => NULL,
    'created_at' => '2025-08-24 12:26:35',
    'updated_at' => '2025-08-24 12:26:35',
  ),
  4 => 
  array (
    'id' => 5,
    'order_id' => 12,
    'seller_id' => 3,
    'product_id' => 17,
    'variation' => NULL,
    'price' => 585.0,
    'tax' => 0.0,
    'shipping_cost' => 20.0,
    'quantity' => 1,
    'payment_status' => 'unpaid',
    'delivery_status' => 'pending',
    'shipping_type' => 'home_delivery',
    'pickup_point_id' => NULL,
    'product_referral_code' => NULL,
    'earn_point' => NULL,
    'created_at' => '2025-08-24 12:26:35',
    'updated_at' => '2025-08-24 12:26:35',
  ),
  5 => 
  array (
    'id' => 6,
    'order_id' => 12,
    'seller_id' => 3,
    'product_id' => 21,
    'variation' => NULL,
    'price' => 510.0,
    'tax' => 0.0,
    'shipping_cost' => 20.0,
    'quantity' => 1,
    'payment_status' => 'unpaid',
    'delivery_status' => 'pending',
    'shipping_type' => 'home_delivery',
    'pickup_point_id' => NULL,
    'product_referral_code' => NULL,
    'earn_point' => NULL,
    'created_at' => '2025-08-24 12:26:35',
    'updated_at' => '2025-08-24 12:26:35',
  ),
  6 => 
  array (
    'id' => 7,
    'order_id' => 13,
    'seller_id' => 23,
    'product_id' => 32,
    'variation' => 'AliceBlue',
    'price' => 700.0,
    'tax' => 0.0,
    'shipping_cost' => 20.0,
    'quantity' => 1,
    'payment_status' => 'unpaid',
    'delivery_status' => 'pending',
    'shipping_type' => 'home_delivery',
    'pickup_point_id' => NULL,
    'product_referral_code' => NULL,
    'earn_point' => NULL,
    'created_at' => '2025-08-24 12:26:35',
    'updated_at' => '2025-08-24 12:26:35',
  ),
  7 => 
  array (
    'id' => 8,
    'order_id' => 14,
    'seller_id' => 3,
    'product_id' => 21,
    'variation' => NULL,
    'price' => 510.0,
    'tax' => 0.0,
    'shipping_cost' => 100.0,
    'quantity' => 1,
    'payment_status' => 'unpaid',
    'delivery_status' => 'pending',
    'shipping_type' => 'home_delivery',
    'pickup_point_id' => NULL,
    'product_referral_code' => NULL,
    'earn_point' => NULL,
    'created_at' => '2025-08-24 12:31:48',
    'updated_at' => '2025-08-24 12:31:48',
  ),
  8 => 
  array (
    'id' => 9,
    'order_id' => 15,
    'seller_id' => 12,
    'product_id' => 24,
    'variation' => NULL,
    'price' => 510.0,
    'tax' => 0.0,
    'shipping_cost' => 100.0,
    'quantity' => 1,
    'payment_status' => 'unpaid',
    'delivery_status' => 'pending',
    'shipping_type' => 'home_delivery',
    'pickup_point_id' => NULL,
    'product_referral_code' => NULL,
    'earn_point' => NULL,
    'created_at' => '2025-08-25 03:31:54',
    'updated_at' => '2025-08-25 03:31:54',
  ),
  9 => 
  array (
    'id' => 10,
    'order_id' => 16,
    'seller_id' => 9,
    'product_id' => 5,
    'variation' => NULL,
    'price' => 999.0,
    'tax' => 0.0,
    'shipping_cost' => 100.0,
    'quantity' => 1,
    'payment_status' => 'unpaid',
    'delivery_status' => 'pending',
    'shipping_type' => 'home_delivery',
    'pickup_point_id' => NULL,
    'product_referral_code' => NULL,
    'earn_point' => NULL,
    'created_at' => '2025-08-25 04:02:45',
    'updated_at' => '2025-08-25 04:02:45',
  ),
  10 => 
  array (
    'id' => 11,
    'order_id' => 17,
    'seller_id' => 3,
    'product_id' => 15,
    'variation' => 'Amethyst-L',
    'price' => 585.0,
    'tax' => 0.0,
    'shipping_cost' => 100.0,
    'quantity' => 1,
    'payment_status' => 'unpaid',
    'delivery_status' => 'pending',
    'shipping_type' => 'home_delivery',
    'pickup_point_id' => NULL,
    'product_referral_code' => NULL,
    'earn_point' => NULL,
    'created_at' => '2025-08-25 04:05:13',
    'updated_at' => '2025-08-25 04:05:13',
  ),
  11 => 
  array (
    'id' => 12,
    'order_id' => 18,
    'seller_id' => 3,
    'product_id' => 15,
    'variation' => 'Amethyst-L',
    'price' => 585.0,
    'tax' => 0.0,
    'shipping_cost' => 100.0,
    'quantity' => 1,
    'payment_status' => 'unpaid',
    'delivery_status' => 'pending',
    'shipping_type' => 'home_delivery',
    'pickup_point_id' => NULL,
    'product_referral_code' => NULL,
    'earn_point' => NULL,
    'created_at' => '2025-08-25 04:12:00',
    'updated_at' => '2025-08-25 04:12:00',
  ),
  12 => 
  array (
    'id' => 13,
    'order_id' => 19,
    'seller_id' => 3,
    'product_id' => 21,
    'variation' => NULL,
    'price' => 510.0,
    'tax' => 0.0,
    'shipping_cost' => 50.0,
    'quantity' => 1,
    'payment_status' => 'unpaid',
    'delivery_status' => 'pending',
    'shipping_type' => 'home_delivery',
    'pickup_point_id' => NULL,
    'product_referral_code' => NULL,
    'earn_point' => NULL,
    'created_at' => '2025-08-25 05:04:03',
    'updated_at' => '2025-08-25 05:04:03',
  ),
  13 => 
  array (
    'id' => 14,
    'order_id' => 19,
    'seller_id' => 3,
    'product_id' => 15,
    'variation' => 'Amethyst-L',
    'price' => 585.0,
    'tax' => 0.0,
    'shipping_cost' => 50.0,
    'quantity' => 1,
    'payment_status' => 'unpaid',
    'delivery_status' => 'pending',
    'shipping_type' => 'home_delivery',
    'pickup_point_id' => NULL,
    'product_referral_code' => NULL,
    'earn_point' => NULL,
    'created_at' => '2025-08-25 05:04:03',
    'updated_at' => '2025-08-25 05:04:03',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('order_details')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('order_details')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}