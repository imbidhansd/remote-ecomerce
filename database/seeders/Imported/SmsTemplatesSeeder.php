<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SmsTemplatesSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: sms_templates
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'identifier' => 'phone_number_verification',
    'sms_body' => '[[code]] is your verification code for [[site_name]].',
    'template_id' => NULL,
    'status' => 0,
    'created_at' => '2021-06-07 13:29:22',
    'updated_at' => '2021-06-08 02:38:18',
  ),
  1 => 
  array (
    'id' => 2,
    'identifier' => 'password_reset',
    'sms_body' => 'Your password reset code is [[code]].',
    'template_id' => NULL,
    'status' => 1,
    'created_at' => '2021-06-07 13:29:34',
    'updated_at' => '2021-06-07 13:29:34',
  ),
  2 => 
  array (
    'id' => 3,
    'identifier' => 'order_placement',
    'sms_body' => 'Your order has been placed and Order Code is [[order_code]]',
    'template_id' => NULL,
    'status' => 1,
    'created_at' => '2021-06-07 13:32:22',
    'updated_at' => '2021-06-08 02:39:25',
  ),
  3 => 
  array (
    'id' => 4,
    'identifier' => 'delivery_status_change',
    'sms_body' => 'Your delivery status has been updated to [[delivery_status]]  for Order code : [[order_code]]',
    'template_id' => NULL,
    'status' => 1,
    'created_at' => '2021-06-07 13:33:14',
    'updated_at' => '2021-06-08 02:39:28',
  ),
  4 => 
  array (
    'id' => 5,
    'identifier' => 'payment_status_change',
    'sms_body' => 'Your payment status has been updated to [[payment_status]] for Order code : [[order_code]]',
    'template_id' => NULL,
    'status' => 1,
    'created_at' => '2021-06-07 13:35:23',
    'updated_at' => '2021-06-08 02:39:31',
  ),
  5 => 
  array (
    'id' => 6,
    'identifier' => 'assign_delivery_boy',
    'sms_body' => 'You are assigned to deliver an order. Order code : [[order_code]]',
    'template_id' => NULL,
    'status' => 1,
    'created_at' => '2021-06-07 13:38:10',
    'updated_at' => '2021-06-08 02:39:34',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('sms_templates')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('sms_templates')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}