<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AssignUserIdsAndMapReferences extends Migration
{
    /**
     * This migration assigns unique ids to users that currently have id = 0
     * and attempts to map referencing tables' user_id fields by matching
     * created_at timestamps where possible. This is intended for development
     * or recently-imported data. Backup DB before running.
     */
    public function up()
    {
        if (! Schema::hasTable('users')) {
            return;
        }

    // Note: some DDL statements (ALTER TABLE) implicitly commit and
    // do not work inside a transaction on MySQL. Avoid using an explicit
    // DB transaction here to prevent "There is no active transaction"
    // errors when running the ALTER TABLE statements below.
    try {
            // Assign sequential ids to users with id = 0 based on created_at order
            DB::statement("SET @n := (SELECT IFNULL(MAX(id), 0) FROM users);");
            DB::statement("UPDATE users SET id = (@n := @n + 1) WHERE id = 0 ORDER BY created_at;");

            // Tables to attempt mapping by created_at for rows that currently have user_id = 0
            $tables = [
                'shops','sellers','seller_package_payments','seller_withdraw_requests','customer_package_payments',
                'orders','products','reviews','tickets','ticket_replies','addresses','wallets','uploads','messages'
            ];

            foreach ($tables as $table) {
                // Only run mapping if the table exists and has the columns we expect
                $hasTable = DB::select("SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? LIMIT 1", [$table]);
                if (empty($hasTable)) continue;

                // Try to update user_id where it's zero by joining on created_at
                // This maps rows that were created at the same time as the user record
                DB::statement("UPDATE `$table` t JOIN users u ON t.created_at = u.created_at SET t.user_id = u.id WHERE t.user_id = 0 AND u.id IS NOT NULL");
            }

            // Finally, make id AUTO_INCREMENT PRIMARY KEY (safe now that ids are unique)
            DB::statement("ALTER TABLE `users` MODIFY COLUMN `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT;");
            $primary = DB::select("SHOW KEYS FROM `users` WHERE Key_name = 'PRIMARY'");
            if (empty($primary)) {
                DB::statement("ALTER TABLE `users` ADD PRIMARY KEY (`id`);");
            }

        } catch (\Throwable $e) {
            // Let the exception bubble up as a RuntimeException so the
            // migration system reports a clean error. We avoid attempting
            // to roll back a transaction because one may not be active.
            throw new \RuntimeException('AssignUserIdsAndMapReferences failed: ' . $e->getMessage());
        }
    }

    public function down()
    {
        // This migration is not easily reversible. We leave a no-op down to avoid accidental rollback.
    }
}
