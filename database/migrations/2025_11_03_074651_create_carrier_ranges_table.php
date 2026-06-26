<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateCarrierRangesTable extends Migration
{
    public function up()
    {
        // The original SQL for creating and populating the `carrier_ranges` table.
        DB::unprepared(<<<'SQL'
CREATE TABLE `carrier_ranges` (
  `id` int(11) NOT NULL,
  `carrier_id` int(11) NOT NULL,
  `billing_type` varchar(20) NOT NULL,
  `delimiter1` double(25,2) NOT NULL,
  `delimiter2` double(25,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SQL
        );
    }

    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('carrier_ranges');
        Schema::enableForeignKeyConstraints();
    }
}