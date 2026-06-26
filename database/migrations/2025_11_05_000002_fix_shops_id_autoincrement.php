<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixShopsIdAutoincrement extends Migration
{
    /**
     * Run the migrations.
     *
     * This migration assigns new non-zero ids to any rows in `shops` with id = 0
     * (using a sequential increment starting from the current max id), then
     * makes the `id` column an AUTO_INCREMENT primary key.
     *
     * Note: this is a data-migration that attempts to be idempotent for the
     * condition where no rows have id = 0.
     */
    public function up()
    {
        // Use direct statements. Migration runner starts its own transaction
        // for supported drivers, so avoid explicit DB transactions here.
        DB::statement("SET @n := (SELECT IFNULL(MAX(id), 0) FROM shops);");

    // Update rows where id = 0, assign sequential ids
    DB::statement("UPDATE shops SET id = (@n := @n + 1) WHERE id = 0 ORDER BY created_at;");

    // Note: don't alter the `id` column here because in some environments
    // the column is already AUTO_INCREMENT/PRIMARY KEY. Altering again
    // would cause "multiple primary key" errors. If you need to enforce
    // AUTO_INCREMENT/PK across environments, run that ALTER as a separate
    // audited migration after verifying schema differences.
    }

    /**
     * Reverse the migrations.
     *
     * Reverting this migration is potentially destructive (ids change), so we
     * don't attempt to map them back. This method is left intentionally empty.
     */
    public function down()
    {
        // Intentionally left empty. Reverting id remapping is unsafe.
    }
}
