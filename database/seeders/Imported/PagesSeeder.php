<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PagesSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: pages
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'type' => 'home_page',
    'title' => 'Home Page',
    'slug' => 'home',
    'content' => NULL,
    'meta_title' => NULL,
    'meta_description' => NULL,
    'keywords' => NULL,
    'meta_image' => NULL,
    'created_at' => '2020-11-04 10:13:20',
    'updated_at' => '2020-11-04 10:13:20',
  ),
  1 => 
  array (
    'id' => 2,
    'type' => 'seller_policy_page',
    'title' => 'Seller Policy Pages',
    'slug' => 'seller-policy',
    'content' => NULL,
    'meta_title' => NULL,
    'meta_description' => NULL,
    'keywords' => NULL,
    'meta_image' => NULL,
    'created_at' => '2020-11-04 10:14:41',
    'updated_at' => '2020-11-04 12:19:30',
  ),
  2 => 
  array (
    'id' => 3,
    'type' => 'return_policy_page',
    'title' => 'Return Policy Page',
    'slug' => 'return-policy',
    'content' => NULL,
    'meta_title' => NULL,
    'meta_description' => NULL,
    'keywords' => NULL,
    'meta_image' => NULL,
    'created_at' => '2020-11-04 10:14:41',
    'updated_at' => '2020-11-04 10:14:41',
  ),
  3 => 
  array (
    'id' => 4,
    'type' => 'support_policy_page',
    'title' => 'Support Policy Page',
    'slug' => 'support-policy',
    'content' => NULL,
    'meta_title' => NULL,
    'meta_description' => NULL,
    'keywords' => NULL,
    'meta_image' => NULL,
    'created_at' => '2020-11-04 10:14:59',
    'updated_at' => '2020-11-04 10:14:59',
  ),
  4 => 
  array (
    'id' => 5,
    'type' => 'terms_conditions_page',
    'title' => 'Term Conditions Page',
    'slug' => 'terms',
    'content' => NULL,
    'meta_title' => NULL,
    'meta_description' => NULL,
    'keywords' => NULL,
    'meta_image' => NULL,
    'created_at' => '2020-11-04 10:15:29',
    'updated_at' => '2020-11-04 10:15:29',
  ),
  5 => 
  array (
    'id' => 6,
    'type' => 'privacy_policy_page',
    'title' => 'Privacy Policy Page',
    'slug' => 'privacy-policy',
    'content' => NULL,
    'meta_title' => NULL,
    'meta_description' => NULL,
    'keywords' => NULL,
    'meta_image' => NULL,
    'created_at' => '2020-11-04 10:15:55',
    'updated_at' => '2020-11-04 10:15:55',
  ),
  6 => 
  array (
    'id' => 8,
    'type' => 'custom_page',
    'title' => 'Get Quote Now',
    'slug' => 'quote',
    'content' => '<p>Get Quote Now</p>',
    'meta_title' => 'Get Quote Now',
    'meta_description' => 'Get Quote Now',
    'keywords' => NULL,
    'meta_image' => NULL,
    'created_at' => '2024-12-07 18:24:21',
    'updated_at' => '2024-12-07 18:24:21',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('pages')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('pages')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}