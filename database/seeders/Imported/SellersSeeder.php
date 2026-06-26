<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SellersSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: sellers
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'user_id' => 3,
    'rating' => 0.0,
    'num_of_reviews' => 0,
    'num_of_sale' => 7,
    'verification_status' => 1,
    'verification_info' => '[{"type":"text","label":"Name","value":"Mr. Seller"},{"type":"select","label":"Marital Status","value":"Married"},{"type":"multi_select","label":"Company","value":"[\\"Company\\"]"},{"type":"select","label":"Gender","value":"Male"},{"type":"file","label":"Image","value":"uploads\\/verification_form\\/CRWqFifcbKqibNzllBhEyUSkV6m1viknGXMEhtiW.png"}]',
    'cash_on_delivery_status' => 1,
    'admin_to_pay' => 78.4,
    'bank_name' => NULL,
    'bank_acc_name' => NULL,
    'bank_acc_no' => NULL,
    'bank_routing_no' => NULL,
    'bank_payment_status' => 0,
    'created_at' => '2018-10-07 04:42:57',
    'updated_at' => '2025-08-25 05:04:03',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('sellers')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('sellers')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}