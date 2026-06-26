<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateShopBlocksTable extends Migration
{
    public function up()
    {
        // The original SQL for creating and populating the `shop_blocks` table.
        DB::unprepared(<<<'SQL'
CREATE TABLE `shop_blocks` (
  `id` int(10) UNSIGNED NOT NULL,
  `shop_id` int(11) NOT NULL,
  `block_type` enum('top','bottom','middle','middle_bottom') NOT NULL,
  `image_1` varchar(255) DEFAULT NULL,
  `title_1` varchar(255) DEFAULT NULL,
  `description_1` text DEFAULT NULL,
  `button_1_text` varchar(255) DEFAULT NULL,
  `button_1_link` varchar(255) DEFAULT NULL,
  `image_2` varchar(255) DEFAULT NULL,
  `title_2` varchar(255) DEFAULT NULL,
  `description_2` text DEFAULT NULL,
  `button_2_text` varchar(255) DEFAULT NULL,
  `button_2_link` varchar(255) DEFAULT NULL,
  `image_3` varchar(255) DEFAULT NULL,
  `title_3` varchar(255) DEFAULT NULL,
  `description_3` text DEFAULT NULL,
  `button_3_text` varchar(255) DEFAULT NULL,
  `button_3_link` varchar(255) DEFAULT NULL,
  `image_4` varchar(255) DEFAULT NULL,
  `title_4` varchar(255) DEFAULT NULL,
  `description_4` text DEFAULT NULL,
  `button_4_text` varchar(255) DEFAULT NULL,
  `button_4_link` varchar(255) DEFAULT NULL,
  `image_5` varchar(255) DEFAULT NULL,
  `title_5` varchar(255) DEFAULT NULL,
  `description_5` text DEFAULT NULL,
  `button_5_text` varchar(255) DEFAULT NULL,
  `button_5_link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci

SQL
        );
    }

    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('shop_blocks');
        Schema::enableForeignKeyConstraints();
    }
}