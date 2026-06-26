<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateFrequentlyBoughtProductsTable extends Migration
{
    public function up()
    {
        // The original SQL for creating and populating the `frequently_bought_products` table.
        DB::unprepared(<<<'SQL'
CREATE TABLE `frequently_bought_products` (
  `product_id` int(11) NOT NULL,
  `frequently_bought_product_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SQL
        );
    }

    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('frequently_bought_products');
        Schema::enableForeignKeyConstraints();
    }
}