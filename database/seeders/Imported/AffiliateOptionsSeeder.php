<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AffiliateOptionsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: affiliate_options
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 2,
    'type' => 'user_registration_first_purchase',
    'details' => NULL,
    'percentage' => 20,
    'status' => 1,
    'created_at' => '2020-03-03 05:08:37',
    'updated_at' => '2020-03-05 03:56:30',
  ),
  1 => 
  array (
    'id' => 3,
    'type' => 'product_sharing',
    'details' => NULL,
    'percentage' => 20,
    'status' => 0,
    'created_at' => '2020-03-08 01:55:03',
    'updated_at' => '2020-03-10 02:12:32',
  ),
  2 => 
  array (
    'id' => 4,
    'type' => 'category_wise_affiliate',
    'details' => NULL,
    'percentage' => 0,
    'status' => 0,
    'created_at' => '2020-03-08 01:55:03',
    'updated_at' => '2020-03-10 02:12:32',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('affiliate_options')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('affiliate_options')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}