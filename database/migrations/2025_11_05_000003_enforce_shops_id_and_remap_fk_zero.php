<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class EnforceShopsIdAndRemapFkZero extends Migration
{
    public function up()
    {
        // 1) Ensure `shops.id` has AUTO_INCREMENT on environments that are missing it.
        $col = DB::select("SELECT EXTRA FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'shops' AND COLUMN_NAME = 'id'");
        $extra = isset($col[0]) && isset($col[0]->EXTRA) ? $col[0]->EXTRA : '';

        if (stripos($extra, 'auto_increment') === false) {
            // Only attempt ALTER when id is not already auto_increment.
            // If a primary key exists on the column, ALTER will still work for most configs.
            DB::statement("ALTER TABLE shops MODIFY COLUMN id INT UNSIGNED NOT NULL AUTO_INCREMENT, ADD PRIMARY KEY (id);");
        }

        // 2) Attempt safe remapping of shop_id = 0 in other tables.
        // We'll only remap when a deterministic mapping exists:
        // - For `follow_sellers`: if a follow_sellers row has shop_id = 0 and there is
        //   exactly one shop owned by a particular user_id, assume that the intended
        //   mapping is to that shop and update it. This is conservative.

        // Remap follow_sellers where the follower user happens to be the shop owner
        // and that owner has exactly one shop.
        DB::statement(<<<'SQL'
UPDATE follow_sellers fs
JOIN (
    SELECT user_id, MIN(id) AS id
    FROM shops
    GROUP BY user_id
    HAVING COUNT(*) = 1
) s ON fs.user_id = s.user_id
SET fs.shop_id = s.id
WHERE fs.shop_id = 0;
SQL
        );

        // For shop_blocks and other tables that only have shop_id, we cannot safely
        // remap without an external mapping rule (no owner column). We skip them.
    }

    public function down()
    {
        // Reverting remaps is potentially destructive and ambiguous; we do not
        // attempt to revert changes.
    }
}
