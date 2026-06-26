<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReviewsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: reviews
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'product_id' => 32,
    'user_id' => 9,
    'rating' => 4,
    'comment' => 'Test Review',
    'photos' => NULL,
    'status' => 1,
    'viewed' => 0,
    'name' => NULL,
    'position' => NULL,
    'created_at' => '2024-12-21 07:04:44',
    'updated_at' => '2024-12-21 07:04:44',
  ),
  1 => 
  array (
    'id' => 2,
    'product_id' => 32,
    'user_id' => 9,
    'rating' => 4,
    'comment' => 'Try THis Product',
    'photos' => NULL,
    'status' => 1,
    'viewed' => 0,
    'name' => 'Mehedi hasan Sabuj',
    'position' => 'CTO',
    'created_at' => '2024-12-21 07:05:45',
    'updated_at' => '2024-12-21 07:05:45',
  ),
  2 => 
  array (
    'id' => 3,
    'product_id' => 32,
    'user_id' => NULL,
    'rating' => 5,
    'comment' => 'Another without login review',
    'photos' => NULL,
    'status' => 1,
    'viewed' => 0,
    'name' => 'Developer',
    'position' => 'CTO',
    'created_at' => '2024-12-21 07:08:23',
    'updated_at' => '2024-12-21 07:08:23',
  ),
  3 => 
  array (
    'id' => 4,
    'product_id' => 1,
    'user_id' => 26,
    'rating' => 5,
    'comment' => 'Best Product',
    'photos' => NULL,
    'status' => 1,
    'viewed' => 0,
    'name' => 'Lalin Sheikh',
    'position' => 'Chairman',
    'created_at' => '2024-12-21 07:39:34',
    'updated_at' => '2024-12-21 07:39:34',
  ),
  4 => 
  array (
    'id' => 5,
    'product_id' => 32,
    'user_id' => 9,
    'rating' => 1,
    'comment' => 'Last Review',
    'photos' => NULL,
    'status' => 1,
    'viewed' => 0,
    'name' => 'Reviewer',
    'position' => 'Test',
    'created_at' => '2024-12-21 16:51:38',
    'updated_at' => '2024-12-21 16:51:38',
  ),
  5 => 
  array (
    'id' => 6,
    'product_id' => 15,
    'user_id' => 8,
    'rating' => 5,
    'comment' => 'Good Product',
    'photos' => NULL,
    'status' => 1,
    'viewed' => 0,
    'name' => 'Mohsin Sk',
    'position' => 'Team Leader',
    'created_at' => '2025-08-23 05:13:51',
    'updated_at' => '2025-08-23 05:13:51',
  ),
  6 => 
  array (
    'id' => 7,
    'product_id' => 15,
    'user_id' => 8,
    'rating' => 5,
    'comment' => 'Problems trying to resolve the conflict between the two major realms of Classical physics: Newtonian mechanics.Problems trying to resolve',
    'photos' => NULL,
    'status' => 1,
    'viewed' => 0,
    'name' => 'Lalin',
    'position' => 'Sk',
    'created_at' => '2025-08-23 05:14:43',
    'updated_at' => '2025-08-23 05:14:43',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('reviews')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('reviews')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}