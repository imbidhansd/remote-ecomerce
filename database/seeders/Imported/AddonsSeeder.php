<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AddonsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: addons
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'name' => 'affiliate',
    'unique_identifier' => 'affiliate_system',
    'version' => 2.0,
    'activated' => 1,
    'image' => 'affiliate_banner.jpg',
    'purchase_code' => 'affiliate',
    'created_at' => '2024-08-27 05:18:57',
    'updated_at' => '2024-08-27 05:18:57',
  ),
  1 => 
  array (
    'id' => 2,
    'name' => 'African Payment Gateways',
    'unique_identifier' => 'african_pg',
    'version' => 1.5,
    'activated' => 1,
    'image' => 'africanpg.jpg',
    'purchase_code' => 'africanPayment',
    'created_at' => '2024-08-27 05:19:23',
    'updated_at' => '2024-08-27 05:19:23',
  ),
  2 => 
  array (
    'id' => 3,
    'name' => 'auction',
    'unique_identifier' => 'auction',
    'version' => 1.8,
    'activated' => 0,
    'image' => 'auction.png',
    'purchase_code' => 3,
    'created_at' => '2024-08-27 05:19:48',
    'updated_at' => '2025-08-14 11:04:56',
  ),
  3 => 
  array (
    'id' => 4,
    'name' => 'club_point',
    'unique_identifier' => 'club_point',
    'version' => 1.6,
    'activated' => 1,
    'image' => 'club_points.png',
    'purchase_code' => 4,
    'created_at' => '2024-08-27 05:20:05',
    'updated_at' => '2024-08-27 05:20:05',
  ),
  4 => 
  array (
    'id' => 5,
    'name' => 'OTP',
    'unique_identifier' => 'otp_system',
    'version' => 2.3,
    'activated' => 1,
    'image' => 'otp_system.png',
    'purchase_code' => 5,
    'created_at' => '2024-08-27 05:20:36',
    'updated_at' => '2024-08-27 05:20:36',
  ),
  5 => 
  array (
    'id' => 6,
    'name' => 'Offline Payment',
    'unique_identifier' => 'offline_payment',
    'version' => 1.5,
    'activated' => 1,
    'image' => 'offline_banner.jpg',
    'purchase_code' => 6,
    'created_at' => '2024-08-27 05:20:57',
    'updated_at' => '2024-08-27 05:20:57',
  ),
  6 => 
  array (
    'id' => 7,
    'name' => 'Point of Sale',
    'unique_identifier' => 'pos_system',
    'version' => 2.3,
    'activated' => 1,
    'image' => 'pos_banner.png',
    'purchase_code' => 7,
    'created_at' => '2024-08-27 05:21:16',
    'updated_at' => '2024-08-27 05:21:16',
  ),
  7 => 
  array (
    'id' => 8,
    'name' => 'refund',
    'unique_identifier' => 'refund_request',
    'version' => 1.6,
    'activated' => 1,
    'image' => 'refund_request.png',
    'purchase_code' => 8,
    'created_at' => '2024-08-27 05:21:53',
    'updated_at' => '2024-08-27 05:21:53',
  ),
  8 => 
  array (
    'id' => 9,
    'name' => 'Wholesale',
    'unique_identifier' => 'wholesale',
    'version' => 1.6,
    'activated' => 1,
    'image' => 'wholesale.png',
    'purchase_code' => 9,
    'created_at' => '2024-08-27 05:22:47',
    'updated_at' => '2024-08-27 05:22:47',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('addons')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('addons')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}