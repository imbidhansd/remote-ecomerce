<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateCarrierRangePricesTable extends Migration
{
    public function up()
    {
        // The original SQL for creating and populating the `carrier_range_prices` table.
        DB::unprepared(<<<'SQL'
CREATE TABLE `carrier_range_prices` (
  `id` int(11) NOT NULL,
  `carrier_id` int(11) NOT NULL,
  `carrier_range_id` int(11) NOT NULL,
  `zone_id` int(11) NOT NULL,
  `price` double(8,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SQL
        );
    }

    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('carrier_range_prices');
        Schema::enableForeignKeyConstraints();
    }
}