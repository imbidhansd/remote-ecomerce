<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OtpConfigurationsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: otp_configurations
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'type' => 'nexmo',
    'value' => 0,
    'created_at' => '2020-03-22 09:19:07',
    'updated_at' => '2024-09-26 18:22:27',
  ),
  1 => 
  array (
    'id' => 5,
    'type' => 'twillo',
    'value' => 0,
    'created_at' => '2020-03-22 09:54:03',
    'updated_at' => '2020-03-22 03:54:20',
  ),
  2 => 
  array (
    'id' => 6,
    'type' => 'ssl_wireless',
    'value' => 0,
    'created_at' => '2020-03-22 09:54:03',
    'updated_at' => '2020-03-22 03:54:20',
  ),
  3 => 
  array (
    'id' => 7,
    'type' => 'fast2sms',
    'value' => 0,
    'created_at' => '2020-03-22 09:54:03',
    'updated_at' => '2020-03-22 03:54:20',
  ),
  4 => 
  array (
    'id' => 8,
    'type' => 'mimsms',
    'value' => 1,
    'created_at' => '2020-03-22 09:54:03',
    'updated_at' => '2024-12-03 19:12:09',
  ),
  5 => 
  array (
    'id' => 9,
    'type' => 'mimo',
    'value' => 0,
    'created_at' => '2020-12-27 09:54:03',
    'updated_at' => '2020-12-28 03:54:20',
  ),
  6 => 
  array (
    'id' => 10,
    'type' => 'msegat',
    'value' => 0,
    'created_at' => '2020-12-27 09:54:03',
    'updated_at' => '2020-12-28 03:54:20',
  ),
  7 => 
  array (
    'id' => 11,
    'type' => 'sparrow',
    'value' => 0,
    'created_at' => '2020-12-27 09:54:03',
    'updated_at' => '2020-12-28 03:54:20',
  ),
  8 => 
  array (
    'id' => 12,
    'type' => 'zender',
    'value' => 0,
    'created_at' => '2020-12-27 09:54:03',
    'updated_at' => '2020-12-28 03:54:20',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('otp_configurations')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('otp_configurations')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}