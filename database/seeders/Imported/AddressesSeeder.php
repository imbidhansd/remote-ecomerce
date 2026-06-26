<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AddressesSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: addresses
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'user_id' => 8,
    'address' => 'Abc Tower',
    'country_id' => 202,
    'state_id' => 4122,
    'city_id' => 48357,
    'longitude' => NULL,
    'latitude' => NULL,
    'postal_code' => 1200,
    'phone' => 2712345678,
    'set_default' => 0,
    'created_at' => '2024-09-10 20:12:44',
    'updated_at' => '2024-09-10 20:12:44',
  ),
  1 => 
  array (
    'id' => 2,
    'user_id' => 8,
    'address' => 'Address 2',
    'country_id' => 202,
    'state_id' => 4122,
    'city_id' => 48357,
    'longitude' => NULL,
    'latitude' => NULL,
    'postal_code' => 1300,
    'phone' => 271234567890,
    'set_default' => 0,
    'created_at' => '2024-09-10 20:13:11',
    'updated_at' => '2024-09-10 20:13:11',
  ),
  2 => 
  array (
    'id' => 3,
    'user_id' => 17,
    'address' => '6/B RN Road, Jashore',
    'country_id' => 202,
    'state_id' => 4122,
    'city_id' => 48357,
    'longitude' => NULL,
    'latitude' => NULL,
    'postal_code' => 6665,
    'phone' => 2701522109252,
    'set_default' => 0,
    'created_at' => '2024-10-10 16:40:28',
    'updated_at' => '2024-10-10 16:40:28',
  ),
  3 => 
  array (
    'id' => 4,
    'user_id' => 26,
    'address' => '219/Jha Vuyyanpara Auto Stand',
    'country_id' => 202,
    'state_id' => 4122,
    'city_id' => 48357,
    'longitude' => NULL,
    'latitude' => NULL,
    'postal_code' => 11435,
    'phone' => 2795945954,
    'set_default' => 0,
    'created_at' => '2024-11-24 05:31:21',
    'updated_at' => '2024-11-24 05:31:21',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('addresses')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('addresses')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}