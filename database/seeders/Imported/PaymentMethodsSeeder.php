<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentMethodsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: payment_methods
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'name' => 'paypal',
    'active' => 1,
    'addon_identifier' => NULL,
    'created_at' => '2024-05-18 23:31:18',
    'updated_at' => '2025-08-24 12:19:56',
  ),
  1 => 
  array (
    'id' => 2,
    'name' => 'stripe',
    'active' => 1,
    'addon_identifier' => NULL,
    'created_at' => '2024-05-18 23:31:18',
    'updated_at' => '2025-08-24 12:18:44',
  ),
  2 => 
  array (
    'id' => 3,
    'name' => 'sslcommerz',
    'active' => 0,
    'addon_identifier' => NULL,
    'created_at' => '2024-05-18 23:31:18',
    'updated_at' => '2024-05-18 23:31:18',
  ),
  3 => 
  array (
    'id' => 4,
    'name' => 'instamojo',
    'active' => 0,
    'addon_identifier' => NULL,
    'created_at' => '2024-05-18 23:31:18',
    'updated_at' => '2024-05-18 23:31:18',
  ),
  4 => 
  array (
    'id' => 5,
    'name' => 'razorpay',
    'active' => 0,
    'addon_identifier' => NULL,
    'created_at' => '2024-05-18 23:31:18',
    'updated_at' => '2024-05-18 23:31:18',
  ),
  5 => 
  array (
    'id' => 6,
    'name' => 'paystack',
    'active' => 0,
    'addon_identifier' => NULL,
    'created_at' => '2024-05-18 23:31:18',
    'updated_at' => '2024-05-18 23:31:18',
  ),
  6 => 
  array (
    'id' => 7,
    'name' => 'voguepay',
    'active' => 0,
    'addon_identifier' => NULL,
    'created_at' => '2024-05-18 23:31:18',
    'updated_at' => '2024-05-18 23:31:18',
  ),
  7 => 
  array (
    'id' => 8,
    'name' => 'payhere',
    'active' => 0,
    'addon_identifier' => NULL,
    'created_at' => '2024-05-18 23:31:18',
    'updated_at' => '2024-05-18 23:31:18',
  ),
  8 => 
  array (
    'id' => 9,
    'name' => 'ngenius',
    'active' => 0,
    'addon_identifier' => NULL,
    'created_at' => '2024-05-18 23:31:18',
    'updated_at' => '2024-05-18 23:31:18',
  ),
  9 => 
  array (
    'id' => 10,
    'name' => 'iyzico',
    'active' => 0,
    'addon_identifier' => NULL,
    'created_at' => '2024-05-18 23:31:18',
    'updated_at' => '2024-05-18 23:31:18',
  ),
  10 => 
  array (
    'id' => 11,
    'name' => 'nagad',
    'active' => 0,
    'addon_identifier' => NULL,
    'created_at' => '2024-05-18 23:31:18',
    'updated_at' => '2025-08-24 12:22:46',
  ),
  11 => 
  array (
    'id' => 12,
    'name' => 'bkash',
    'active' => 1,
    'addon_identifier' => NULL,
    'created_at' => '2024-05-18 23:31:18',
    'updated_at' => '2025-08-24 12:19:46',
  ),
  12 => 
  array (
    'id' => 13,
    'name' => 'aamarpay',
    'active' => 0,
    'addon_identifier' => NULL,
    'created_at' => '2024-05-18 23:31:18',
    'updated_at' => '2024-05-18 23:31:18',
  ),
  13 => 
  array (
    'id' => 14,
    'name' => 'authorizenet',
    'active' => 0,
    'addon_identifier' => NULL,
    'created_at' => '2024-05-18 23:31:18',
    'updated_at' => '2024-05-18 23:31:18',
  ),
  14 => 
  array (
    'id' => 15,
    'name' => 'payku',
    'active' => 0,
    'addon_identifier' => NULL,
    'created_at' => '2024-05-18 23:31:18',
    'updated_at' => '2024-05-18 23:31:18',
  ),
  15 => 
  array (
    'id' => 16,
    'name' => 'mercadopago',
    'active' => 0,
    'addon_identifier' => NULL,
    'created_at' => '2024-05-18 23:31:18',
    'updated_at' => '2024-05-18 23:31:18',
  ),
  16 => 
  array (
    'id' => 17,
    'name' => 'paymob',
    'active' => 0,
    'addon_identifier' => NULL,
    'created_at' => '2024-05-18 23:31:18',
    'updated_at' => '2024-05-18 23:31:18',
  ),
  17 => 
  array (
    'id' => 18,
    'name' => 'paytm',
    'active' => 0,
    'addon_identifier' => 'paytm',
    'created_at' => '2024-05-18 23:35:13',
    'updated_at' => '2024-05-18 23:35:13',
  ),
  18 => 
  array (
    'id' => 19,
    'name' => 'toyyibpay',
    'active' => 0,
    'addon_identifier' => 'paytm',
    'created_at' => '2024-05-18 23:35:13',
    'updated_at' => '2024-05-18 23:35:13',
  ),
  19 => 
  array (
    'id' => 20,
    'name' => 'myfatoorah',
    'active' => 0,
    'addon_identifier' => 'paytm',
    'created_at' => '2024-05-18 23:35:13',
    'updated_at' => '2024-05-18 23:35:13',
  ),
  20 => 
  array (
    'id' => 21,
    'name' => 'khalti',
    'active' => 0,
    'addon_identifier' => 'paytm',
    'created_at' => '2024-05-18 23:35:13',
    'updated_at' => '2024-05-18 23:35:13',
  ),
  21 => 
  array (
    'id' => 22,
    'name' => 'phonepe',
    'active' => 0,
    'addon_identifier' => 'paytm',
    'created_at' => '2024-05-18 23:35:13',
    'updated_at' => '2024-05-18 23:35:13',
  ),
  22 => 
  array (
    'id' => 23,
    'name' => 'flutterwave',
    'active' => 0,
    'addon_identifier' => 'african_pg',
    'created_at' => '2024-05-18 23:36:10',
    'updated_at' => '2024-05-18 23:36:10',
  ),
  23 => 
  array (
    'id' => 24,
    'name' => 'payfast',
    'active' => 0,
    'addon_identifier' => 'african_pg',
    'created_at' => '2024-05-18 23:36:10',
    'updated_at' => '2024-05-18 23:36:10',
  ),
  24 => 
  array (
    'id' => 25,
    'name' => 'tap',
    'active' => 0,
    'addon_identifier' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('payment_methods')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('payment_methods')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}