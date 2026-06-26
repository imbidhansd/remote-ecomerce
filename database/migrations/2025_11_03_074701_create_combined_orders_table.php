<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateCombinedOrdersTable extends Migration
{
    public function up()
    {
        // The original SQL for creating and populating the `combined_orders` table.
        DB::unprepared(<<<'SQL'
CREATE TABLE `combined_orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `shipping_address` mediumtext DEFAULT NULL,
  `grand_total` double(20,2) NOT NULL DEFAULT 0.00,
  `request` varchar(190) DEFAULT NULL,
  `receipt` varchar(190) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci

SQL
        );
    }

    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('combined_orders');
        Schema::enableForeignKeyConstraints();
    }
}