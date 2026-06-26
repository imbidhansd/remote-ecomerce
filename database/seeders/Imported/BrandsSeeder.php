<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BrandsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: brands
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'name' => 'Gucci',
    'logo' => 18,
    'top' => 1,
    'slug' => 'gucci',
    'meta_title' => 'Gucci Brand',
    'meta_description' => 'Gucci Brand',
    'created_at' => '2019-03-12 06:05:56',
    'updated_at' => '2024-08-27 12:10:10',
  ),
  1 => 
  array (
    'id' => 2,
    'name' => 'Louis Vuitton',
    'logo' => 17,
    'top' => 1,
    'slug' => 'louis vuitton',
    'meta_title' => 'Louis Vuitton',
    'meta_description' => 'Louis Vuitton',
    'created_at' => '2019-03-12 06:06:13',
    'updated_at' => '2024-08-27 12:10:18',
  ),
  2 => 
  array (
    'id' => 3,
    'name' => 'Apple',
    'logo' => 16,
    'top' => 0,
    'slug' => 'apple-cub1x',
    'meta_title' => 'Apple',
    'meta_description' => 'Apple',
    'created_at' => '2024-06-09 19:24:46',
    'updated_at' => '2024-08-27 12:09:04',
  ),
  3 => 
  array (
    'id' => 4,
    'name' => 'Nike',
    'logo' => 19,
    'top' => 0,
    'slug' => 'nike',
    'meta_title' => 'Nike',
    'meta_description' => 'Nike',
    'created_at' => '2024-06-09 19:25:07',
    'updated_at' => '2024-08-27 12:10:24',
  ),
  4 => 
  array (
    'id' => 5,
    'name' => 'Ashley',
    'logo' => 15,
    'top' => 0,
    'slug' => 'ashley-pjfuo',
    'meta_title' => 'Ashley',
    'meta_description' => 'Ashley',
    'created_at' => '2024-06-09 19:25:40',
    'updated_at' => '2024-08-27 12:09:26',
  ),
  5 => 
  array (
    'id' => 6,
    'name' => 'Zara',
    'logo' => 14,
    'top' => 0,
    'slug' => 'zara-ccavf',
    'meta_title' => 'Zara',
    'meta_description' => 'Zara',
    'created_at' => '2024-06-10 02:16:15',
    'updated_at' => '2024-08-27 12:10:32',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('brands')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('brands')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}