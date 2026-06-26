<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateNotificationTypeTranslationsTable extends Migration
{
    public function up()
    {
        // The original SQL for creating and populating the `notification_type_translations` table.
        DB::unprepared(<<<'SQL'
CREATE TABLE `notification_type_translations` (
  `id` bigint(20) NOT NULL,
  `notification_type_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `default_text` varchar(255) NOT NULL,
  `lang` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SQL
        );
    }

    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('notification_type_translations');
        Schema::enableForeignKeyConstraints();
    }
}