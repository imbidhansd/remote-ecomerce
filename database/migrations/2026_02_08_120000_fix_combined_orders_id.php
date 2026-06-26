<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class FixCombinedOrdersId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Remove any broken records with ID 0 before altering table
        DB::table('combined_orders')->where('id', 0)->delete();

        // Alter the table to make id AUTO_INCREMENT and PRIMARY KEY
        DB::statement('ALTER TABLE combined_orders MODIFY id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Dropping AUTO_INCREMENT and PRIMARY KEY is tricky and potentially destructive, 
        // but for rollback we can try to revert to int(11) NOT NULL.
        // First drop primary key (if exists) and remove auto_increment
        DB::statement('ALTER TABLE combined_orders MODIFY id INT(11) NOT NULL');
        DB::statement('ALTER TABLE combined_orders DROP PRIMARY KEY');
    }
}
