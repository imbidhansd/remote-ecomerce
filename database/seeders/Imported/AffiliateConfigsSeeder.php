<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AffiliateConfigsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: affiliate_configs
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'type' => 'verification_form',
    'value' => '[{"type":"text","label":"Your name"},{"type":"text","label":"Email"},{"type":"text","label":"Full Address"},{"type":"text","label":"Phone Number"},{"type":"text","label":"How will you affiliate?"}]',
    'created_at' => '2024-08-27 11:18:57',
    'updated_at' => '2024-08-27 11:18:57',
  ),
  1 => 
  array (
    'id' => 2,
    'type' => 'minimum_affiliate_withdraw_amount',
    'value' => 0,
    'created_at' => '2024-08-27 11:18:57',
    'updated_at' => '2024-08-27 11:18:57',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('affiliate_configs')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('affiliate_configs')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}