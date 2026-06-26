<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AffiliatePaymentsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: affiliate_payments
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 2,
    'affiliate_user_id' => 1,
    'amount' => 20.0,
    'payment_method' => 'Paypal',
    'payment_details' => NULL,
    'created_at' => '2020-03-10 02:04:30',
    'updated_at' => '2020-03-10 02:04:30',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('affiliate_payments')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('affiliate_payments')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}