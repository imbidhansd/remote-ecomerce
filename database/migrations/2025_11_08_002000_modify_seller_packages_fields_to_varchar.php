<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Use raw ALTER statements to avoid requiring doctrine/dbal
        DB::statement('ALTER TABLE `seller_packages` MODIFY `visibility` VARCHAR(191) NULL');
        DB::statement('ALTER TABLE `seller_packages` MODIFY `analytics` VARCHAR(191) NULL');
        DB::statement('ALTER TABLE `seller_packages` MODIFY `support` VARCHAR(191) NULL');
        DB::statement('ALTER TABLE `seller_packages` MODIFY `extras` VARCHAR(191) NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // revert to previous definitions: visibility default 'public', analytics tinyint NOT NULL default 0, support varchar nullable, extras text nullable
        DB::statement("ALTER TABLE `seller_packages` MODIFY `visibility` VARCHAR(191) NOT NULL DEFAULT 'public'");
        DB::statement('ALTER TABLE `seller_packages` MODIFY `analytics` TINYINT(1) NOT NULL DEFAULT 0');
        DB::statement('ALTER TABLE `seller_packages` MODIFY `support` VARCHAR(191) NULL');
        DB::statement('ALTER TABLE `seller_packages` MODIFY `extras` TEXT NULL');
    }
};
