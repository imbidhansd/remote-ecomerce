<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class EnforceShopsIdPk extends Migration
{
    /**
     * Run the migrations.
     *
     * This migration conditionally alters `shops.id` to be an AUTO_INCREMENT
     * unsigned integer and ensures it is the primary key. It's conservative:
     * - If the primary key is already `id` and it lacks AUTO_INCREMENT, it
     *   will add AUTO_INCREMENT.
     * - If there is no primary key, it will set `id` as AUTO_INCREMENT primary.
     * - If the primary key exists on a different column, it will skip to avoid
     *   destructive changes.
     */
    public function up()
    {
        // Inspect column extra and primary key
        $col = DB::select("SELECT EXTRA FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'shops' AND COLUMN_NAME = 'id'");
        $extra = isset($col[0]) && isset($col[0]->EXTRA) ? $col[0]->EXTRA : '';

        $pk = DB::select("SELECT COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'shops' AND CONSTRAINT_NAME = 'PRIMARY'");
        $pkcol = isset($pk[0]) && isset($pk[0]->COLUMN_NAME) ? $pk[0]->COLUMN_NAME : null;

        // If primary key exists on a different column, skip.
        if ($pkcol !== null && $pkcol !== 'id') {
            return;
        }

        // If id is already primary but missing auto_increment
        if ($pkcol === 'id' && stripos($extra, 'auto_increment') === false) {
            DB::statement("ALTER TABLE shops MODIFY COLUMN id INT UNSIGNED NOT NULL AUTO_INCREMENT;");
            return;
        }

        // If no primary key and id lacks auto_increment, add PK + AUTO_INCREMENT
        if ($pkcol === null) {
            DB::statement("ALTER TABLE shops MODIFY COLUMN id INT UNSIGNED NOT NULL AUTO_INCREMENT, ADD PRIMARY KEY (id);");
            return;
        }
    }

    public function down()
    {
        // Intentionally left empty because reversing primary key changes can be destructive.
    }
}
