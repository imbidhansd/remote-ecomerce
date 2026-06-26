<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: blogs
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'category_id' => 1,
    'title' => 'New Test',
    'slug' => 'new-test',
    'short_description' => 'Behind every stock image there’s a creative mind.',
    'description' => '<p><span style="color: rgb(66, 66, 66); font-family: __Inter_aa45b7, __Inter_Fallback_aa45b7, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 17px; text-align: center;">Behind every stock image there’s a creative mind.&nbsp;</span><i style="border: 0px solid; color: rgb(66, 66, 66); font-family: __Inter_aa45b7, __Inter_Fallback_aa45b7, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 17px; text-align: center;">¡Vamos!</i><span style="color: rgb(66, 66, 66); font-family: __Inter_aa45b7, __Inter_Fallback_aa45b7, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 17px; text-align: center;">&nbsp;Join Freepik’s creator <u><b>community</b></u> and start selling your content&nbsp;</span></p><p><span style="color: rgb(66, 66, 66); font-family: __Inter_aa45b7, __Inter_Fallback_aa45b7, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 17px; text-align: center;">Behind every stock<b><i> image</i></b> there’s a creative mind.&nbsp;</span><i style="border: 0px solid; color: rgb(66, 66, 66); font-family: __Inter_aa45b7, __Inter_Fallback_aa45b7, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 17px; text-align: center;">¡Vamos!</i><span style="color: rgb(66, 66, 66); font-family: __Inter_aa45b7, __Inter_Fallback_aa45b7, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 17px; text-align: center;">&nbsp;Join Freepik’s creator community and start selling your content</span></p>',
    'banner' => 69,
    'meta_title' => 'new test',
    'meta_img' => 69,
    'meta_description' => 'Behind every stock image there’s a creative mind. ¡Vamos! Join Freepik’s creator community and start selling your content',
    'meta_keywords' => 'new est',
    'status' => 1,
    'created_at' => '2024-11-13 09:26:29',
    'updated_at' => '2024-11-13 09:26:29',
    'deleted_at' => NULL,
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('blogs')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('blogs')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}