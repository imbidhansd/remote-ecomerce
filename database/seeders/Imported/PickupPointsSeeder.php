<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PickupPointsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: pickup_points
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'staff_id' => 1,
    'name' => 'Bumppa Manager',
    'address' => 'South Africa',
    'phone' => 2712345678,
    'pick_up_status' => 1,
    'cash_on_pickup_status' => NULL,
    'created_at' => '2025-08-24 11:55:41',
    'updated_at' => '2025-08-24 11:55:41',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('pickup_points')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('pickup_points')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}