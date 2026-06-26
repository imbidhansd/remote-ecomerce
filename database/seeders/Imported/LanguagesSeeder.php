<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LanguagesSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: languages
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'name' => 'English',
    'code' => 'en',
    'app_lang_code' => 'en',
    'rtl' => 0,
    'status' => 1,
    'created_at' => '2019-01-20 12:13:20',
    'updated_at' => '2019-01-20 12:13:20',
  ),
  1 => 
  array (
    'id' => 3,
    'name' => 'Bangla',
    'code' => 'bd',
    'app_lang_code' => 'bn',
    'rtl' => 0,
    'status' => 0,
    'created_at' => '2019-02-17 06:35:37',
    'updated_at' => '2024-11-21 05:41:47',
  ),
  2 => 
  array (
    'id' => 4,
    'name' => 'Arabic',
    'code' => 'sa',
    'app_lang_code' => 'ar',
    'rtl' => 1,
    'status' => 0,
    'created_at' => '2019-04-28 18:34:12',
    'updated_at' => '2024-11-21 05:41:51',
  ),
  3 => 
  array (
    'id' => 5,
    'name' => 'China',
    'code' => 'cn',
    'app_lang_code' => 3166,
    'rtl' => 0,
    'status' => 1,
    'created_at' => '2024-11-21 05:51:15',
    'updated_at' => '2024-11-21 05:51:15',
  ),
  4 => 
  array (
    'id' => 6,
    'name' => 'Spanish',
    'code' => 'es',
    'app_lang_code' => 3166,
    'rtl' => 0,
    'status' => 1,
    'created_at' => '2024-11-21 05:56:43',
    'updated_at' => '2024-11-21 05:56:43',
  ),
  5 => 
  array (
    'id' => 7,
    'name' => 'French',
    'code' => 'fr',
    'app_lang_code' => 3166,
    'rtl' => 0,
    'status' => 1,
    'created_at' => '2024-11-21 05:57:43',
    'updated_at' => '2024-11-21 05:57:43',
  ),
  6 => 
  array (
    'id' => 8,
    'name' => 'Portuguese',
    'code' => 'pt',
    'app_lang_code' => 3166,
    'rtl' => 0,
    'status' => 1,
    'created_at' => '2024-11-21 05:58:33',
    'updated_at' => '2024-11-21 05:58:33',
  ),
  7 => 
  array (
    'id' => 9,
    'name' => 'Hindi',
    'code' => 'in',
    'app_lang_code' => 3166,
    'rtl' => 0,
    'status' => 1,
    'created_at' => '2024-11-21 05:58:52',
    'updated_at' => '2024-11-21 05:58:52',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('languages')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('languages')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}