<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateSizeChartDetailsTable extends Migration
{
    public function up()
    {
        // The original SQL for creating and populating the `size_chart_details` table.
        DB::unprepared(<<<'SQL'
CREATE TABLE `size_chart_details` (
  `id` int(10) UNSIGNED NOT NULL,
  `size_chart_id` int(11) NOT NULL,
  `measurement_point_id` int(11) NOT NULL,
  `attribute_value_id` int(11) NOT NULL,
  `inch_value` varchar(191) DEFAULT NULL,
  `cen_value` varchar(191) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SQL
        );
    }

    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('size_chart_details');
        Schema::enableForeignKeyConstraints();
    }
}