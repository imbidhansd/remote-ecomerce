<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateDynamicPopupsTable extends Migration
{
    public function up()
    {
        // The original SQL for creating and populating the `dynamic_popups` table.
        DB::unprepared(<<<'SQL'
CREATE TABLE `dynamic_popups` (
  `id` int(10) UNSIGNED NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `title` varchar(191) NOT NULL,
  `summary` mediumtext NOT NULL,
  `banner` varchar(191) DEFAULT NULL,
  `btn_link` varchar(191) NOT NULL,
  `btn_text` varchar(191) DEFAULT NULL,
  `btn_text_color` varchar(191) DEFAULT NULL,
  `btn_background_color` varchar(191) DEFAULT NULL,
  `show_subscribe_form` varchar(191) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci

SQL
        );
    }

    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('dynamic_popups');
        Schema::enableForeignKeyConstraints();
    }
}