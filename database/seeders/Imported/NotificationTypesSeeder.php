<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NotificationTypesSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: notification_types
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'user_type' => 'admin',
    'type' => 'order_placed_admin',
    'name' => 'Order Placed',
    'image' => NULL,
    'default_text' => 'Order: [[order_code]] has been Placed',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  1 => 
  array (
    'id' => 2,
    'user_type' => 'seller',
    'type' => 'order_placed_seller',
    'name' => 'Order Placed',
    'image' => NULL,
    'default_text' => 'Order: [[order_code]] has been Placed',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  2 => 
  array (
    'id' => 3,
    'user_type' => 'customer',
    'type' => 'order_placed_customer',
    'name' => 'Order Placed',
    'image' => NULL,
    'default_text' => 'Your Order: [[order_code]] has been Placed',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  3 => 
  array (
    'id' => 4,
    'user_type' => 'admin',
    'type' => 'order_confirmed_admin',
    'name' => 'Order Confirmed',
    'image' => NULL,
    'default_text' => 'Order: [[order_code]] has been Confirmed',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  4 => 
  array (
    'id' => 5,
    'user_type' => 'seller',
    'type' => 'order_confirmed_seller',
    'name' => 'Order Confirmed',
    'image' => NULL,
    'default_text' => 'Order: [[order_code]] has been Confirmed',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  5 => 
  array (
    'id' => 6,
    'user_type' => 'customer',
    'type' => 'order_confirmed_customer',
    'name' => 'Order Confirmed',
    'image' => NULL,
    'default_text' => 'Your Order: [[order_code]] has been Confirmed',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  6 => 
  array (
    'id' => 7,
    'user_type' => 'admin',
    'type' => 'order_picked_up_admin',
    'name' => 'Order Picked Up',
    'image' => NULL,
    'default_text' => 'Order: [[order_code]] has been picked up',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  7 => 
  array (
    'id' => 8,
    'user_type' => 'seller',
    'type' => 'order_picked_up_seller',
    'name' => 'Order Picked Up',
    'image' => NULL,
    'default_text' => 'Order: [[order_code]] has been picked up',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  8 => 
  array (
    'id' => 9,
    'user_type' => 'customer',
    'type' => 'order_picked_up_customer',
    'name' => 'Order Picked Up',
    'image' => NULL,
    'default_text' => 'Your Order: [[order_code]] has been picked up',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  9 => 
  array (
    'id' => 10,
    'user_type' => 'admin',
    'type' => 'order_on_the_way_admin',
    'name' => 'Order On the Way',
    'image' => NULL,
    'default_text' => 'Order: [[order_code]] is on the way',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  10 => 
  array (
    'id' => 11,
    'user_type' => 'seller',
    'type' => 'order_on_the_way_seller',
    'name' => 'Order On the Wayrn',
    'image' => NULL,
    'default_text' => 'Order: [[order_code]] is on the way',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  11 => 
  array (
    'id' => 12,
    'user_type' => 'customer',
    'type' => 'order_on_the_way_customer',
    'name' => 'Order On the Wayrn',
    'image' => NULL,
    'default_text' => 'Your Order: [[order_code]] is on the way',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  12 => 
  array (
    'id' => 13,
    'user_type' => 'admin',
    'type' => 'order_delivered_admin',
    'name' => 'Order Delivered',
    'image' => NULL,
    'default_text' => 'Order: [[order_code]] has been delivered',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  13 => 
  array (
    'id' => 14,
    'user_type' => 'seller',
    'type' => 'order_delivered_seller',
    'name' => 'Order Delivered',
    'image' => NULL,
    'default_text' => 'Order: [[order_code]] has been delivered',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  14 => 
  array (
    'id' => 15,
    'user_type' => 'customer',
    'type' => 'order_delivered_customer',
    'name' => 'Order Delivered',
    'image' => NULL,
    'default_text' => 'Your Order: [[order_code]] has been delivered',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  15 => 
  array (
    'id' => 16,
    'user_type' => 'admin',
    'type' => 'order_cancelled_admin',
    'name' => 'Order Cancelled',
    'image' => NULL,
    'default_text' => 'Order: [[order_code]] has been cancelled',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  16 => 
  array (
    'id' => 17,
    'user_type' => 'seller',
    'type' => 'order_cancelled_seller',
    'name' => 'Order Cancelled',
    'image' => NULL,
    'default_text' => 'Order: [[order_code]] has been cancelled',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  17 => 
  array (
    'id' => 18,
    'user_type' => 'customer',
    'type' => 'order_cancelled_customer',
    'name' => 'Order Cancelled',
    'image' => NULL,
    'default_text' => 'Your Order: [[order_code]] has been cancelled',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  18 => 
  array (
    'id' => 19,
    'user_type' => 'admin',
    'type' => 'order_paid_admin',
    'name' => 'Successful Payment',
    'image' => NULL,
    'default_text' => 'Payment for order: [[order_code]] is successful',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  19 => 
  array (
    'id' => 20,
    'user_type' => 'seller',
    'type' => 'order_paid_seller',
    'name' => 'Successful Payment',
    'image' => NULL,
    'default_text' => 'Payment for order: [[order_code]] is successful',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  20 => 
  array (
    'id' => 21,
    'user_type' => 'customer',
    'type' => 'order_paid_customer',
    'name' => 'Successful Payment',
    'image' => NULL,
    'default_text' => 'Your payment for order: [[order_code]] is successful',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  21 => 
  array (
    'id' => 22,
    'user_type' => 'admin',
    'type' => 'seller_product_upload',
    'name' => 'Seller Product Upload',
    'image' => NULL,
    'default_text' => 'Product : [[product_name]] is pending',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  22 => 
  array (
    'id' => 23,
    'user_type' => 'seller',
    'type' => 'seller_product_approved',
    'name' => 'Product Approved',
    'image' => NULL,
    'default_text' => 'Product : [[product_name]] is approved',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  23 => 
  array (
    'id' => 24,
    'user_type' => 'admin',
    'type' => 'seller_payout_request',
    'name' => 'Seller Payout Request',
    'image' => NULL,
    'default_text' => '[[shop_name]] request for payment : [[amount]]',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  24 => 
  array (
    'id' => 25,
    'user_type' => 'seller',
    'type' => 'seller_payout',
    'name' => 'Payout',
    'image' => NULL,
    'default_text' => '[[shop_name]] : payment [[amount]] is paid',
    'status' => 1,
    'created_at' => '2024-05-14 15:35:09',
    'updated_at' => '2024-05-14 15:35:09',
  ),
  25 => 
  array (
    'id' => 26,
    'user_type' => 'admin',
    'type' => 'shop_verify_request_submitted',
    'name' => 'Shop Verification Request Submitted',
    'image' => NULL,
    'default_text' => '[[shop_name]] submitted the verification request.',
    'status' => 1,
    'created_at' => '2024-05-20 12:22:20',
    'updated_at' => '2024-05-20 12:22:20',
  ),
  26 => 
  array (
    'id' => 27,
    'user_type' => 'seller',
    'type' => 'shop_verify_request_approved',
    'name' => 'Shop Verification Request Approved',
    'image' => NULL,
    'default_text' => 'Your shop verification request has been Approved.',
    'status' => 1,
    'created_at' => '2024-05-20 12:22:20',
    'updated_at' => '2024-05-20 12:22:20',
  ),
  27 => 
  array (
    'id' => 28,
    'user_type' => 'seller',
    'type' => 'shop_verify_request_rejected',
    'name' => 'Shop Verification Request Rejected',
    'image' => NULL,
    'default_text' => 'Your shop verification request has been Rejected.',
    'status' => 1,
    'created_at' => '2024-05-20 12:22:20',
    'updated_at' => '2024-05-20 12:22:20',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('notification_types')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('notification_types')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}