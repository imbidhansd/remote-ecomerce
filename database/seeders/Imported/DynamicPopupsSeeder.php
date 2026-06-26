<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DynamicPopupsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: dynamic_popups
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'status' => 0,
    'title' => 'Subscribe to Our Newsletter',
    'summary' => 'Subscribe to our newsletter for coupons, offers and exciting promotional discounts',
    'banner' => 38,
    'btn_link' => '#',
    'btn_text' => 'Subscribe Now',
    'btn_text_color' => 'white',
    'btn_background_color' => '#baa185',
    'show_subscribe_form' => 'on',
    'created_at' => '2024-03-27 16:32:51',
    'updated_at' => '2025-08-15 09:30:40',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('dynamic_popups')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('dynamic_popups')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}