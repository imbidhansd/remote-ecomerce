<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateFollowSellersTable extends Migration
{
    public function up()
    {
        // The original SQL for creating and populating the `follow_sellers` table.
        DB::unprepared(<<<'SQL'
CREATE TABLE `follow_sellers` (
  `user_id` bigint(20) NOT NULL,
  `shop_id` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SQL
        );
    }

    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('follow_sellers');
        Schema::enableForeignKeyConstraints();
    }
}