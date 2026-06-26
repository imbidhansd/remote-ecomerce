<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class FixUsersIdAutoincrement extends Migration
{
    /**
     * Run the migrations.
     *
     * WARNING: This migration makes `users.id` AUTO_INCREMENT and PRIMARY KEY.
     * Make a DB backup before running on production. This quick-fix assumes there
     * are no duplicate ids (e.g. many rows with id = 0). If duplicates exist the
     * ALTER will fail and you should follow a safer migration path.
     */
    public function up()
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        try {
            // Ensure there is a PRIMARY KEY on `id` before trying to set AUTO_INCREMENT
            // MySQL requires AUTO_INCREMENT columns to be indexed as a key.
            $primary = DB::select("SHOW KEYS FROM `users` WHERE Key_name = 'PRIMARY'");
            if (empty($primary)) {
                DB::statement("ALTER TABLE `users` ADD PRIMARY KEY (`id`);");
            }

            // Now make the id column auto-incrementing. If the column already has
            // AUTO_INCREMENT this will be a no-op. This will fail if there are
            // duplicate or non-unique id values (especially many zeros).
            DB::statement("ALTER TABLE `users` MODIFY COLUMN `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT;");
        } catch (\Throwable $e) {
            // Re-throw with clearer message so migration output is helpful
            throw new \RuntimeException('Failed to make users.id AUTO_INCREMENT PRIMARY KEY: ' . $e->getMessage());
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        try {
            // Drop primary key and remove AUTO_INCREMENT (best-effort)
            DB::statement("ALTER TABLE `users` DROP PRIMARY KEY;");
            DB::statement("ALTER TABLE `users` MODIFY COLUMN `id` INT(10) UNSIGNED NOT NULL;");
        } catch (\Throwable $e) {
            throw new \RuntimeException('Failed to revert users.id changes: ' . $e->getMessage());
        }
    }
}
