<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FlashDealTranslationsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: flash_deal_translations
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'flash_deal_id' => 1,
    'title' => 'Big Is Comeing',
    'lang' => 'en',
    'created_at' => '2025-08-15 06:07:23',
    'updated_at' => '2025-08-15 06:07:23',
  ),
  1 => 
  array (
    'id' => 2,
    'flash_deal_id' => 2,
    'title' => 'Big Is Comeing',
    'lang' => 'en',
    'created_at' => '2025-08-15 06:07:23',
    'updated_at' => '2025-08-15 06:07:23',
  ),
  2 => 
  array (
    'id' => 3,
    'flash_deal_id' => 3,
    'title' => 'Big is coming',
    'lang' => 'en',
    'created_at' => '2025-08-15 06:11:46',
    'updated_at' => '2025-08-15 06:11:46',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('flash_deal_translations')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('flash_deal_translations')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}