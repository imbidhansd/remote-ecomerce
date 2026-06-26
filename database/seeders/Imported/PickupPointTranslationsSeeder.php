<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PickupPointTranslationsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: pickup_point_translations
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'pickup_point_id' => 1,
    'name' => 'Bumppa Manager',
    'address' => 'South Africa',
    'lang' => 'en',
    'created_at' => '2025-08-24 11:55:41',
    'updated_at' => '2025-08-24 11:55:41',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('pickup_point_translations')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('pickup_point_translations')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}