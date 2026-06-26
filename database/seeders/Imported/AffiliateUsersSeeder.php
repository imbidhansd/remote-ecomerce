<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AffiliateUsersSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: affiliate_users
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'paypal_email' => 'demo@gmail.com',
    'bank_information' => 123456,
    'user_id' => 8,
    'informations' => '[{"type":"text","label":"Your name","value":"Nostrum dicta sint l"},{"type":"text","label":"Email","value":"Aut perferendis null"},{"type":"text","label":"Full Address","value":"Voluptatem Sit dolo"},{"type":"text","label":"Phone Number","value":"Ut ad beatae occaeca"},{"type":"text","label":"How will you affiliate?","value":"Porro sint soluta u"}]',
    'balance' => 30.0,
    'status' => 1,
    'created_at' => '2020-03-09 05:35:07',
    'updated_at' => '2020-03-10 02:04:30',
  ),
  1 => 
  array (
    'id' => 2,
    'paypal_email' => NULL,
    'bank_information' => NULL,
    'user_id' => 275,
    'informations' => '[{"type":"text","label":"Your name","value":"fr7l5o"},{"type":"text","label":"Email","value":"pazapz@mailbox.in.ua"},{"type":"text","label":"Full Address","value":"ymtizo"},{"type":"text","label":"Phone Number","value":"148840880062"},{"type":"text","label":"How will you affiliate?","value":"6bzz2h"}]',
    'balance' => 0.0,
    'status' => 0,
    'created_at' => '2025-06-13 00:08:14',
    'updated_at' => '2025-06-13 00:08:14',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('affiliate_users')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('affiliate_users')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}