<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaxesSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: taxes
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 3,
    'name' => 'Tax',
    'tax_status' => 1,
    'created_at' => '2021-03-07 11:45:33',
    'updated_at' => '2021-03-07 11:45:33',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('taxes')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('taxes')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}