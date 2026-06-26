<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomAlertsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: custom_alerts
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'status' => 1,
    'type' => 'small',
    'banner' => NULL,
    'link' => '#',
    'description' => '<p>We use cookies for better user experience, check our policy <a href="https://bumppabd.com/">here</a>&nbsp;</p>',
    'text_color' => 'dark',
    'background_color' => '#ffffff',
    'created_at' => '2024-03-26 20:02:20',
    'updated_at' => '2024-08-27 18:15:34',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('custom_alerts')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('custom_alerts')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}