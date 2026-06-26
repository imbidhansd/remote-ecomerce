<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateCustomerPackagePaymentsTable extends Migration
{
    public function up()
    {
        // The original SQL for creating and populating the `customer_package_payments` table.
        DB::unprepared(<<<'SQL'
CREATE TABLE `customer_package_payments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `customer_package_id` int(11) NOT NULL,
  `payment_method` varchar(255) NOT NULL,
  `amount` double(20,2) NOT NULL,
  `payment_details` longtext DEFAULT NULL,
  `approval` int(11) NOT NULL DEFAULT 1,
  `offline_payment` int(11) NOT NULL DEFAULT 2 COMMENT '1=offline payment\r\n2=online paymnet',
  `reciept` varchar(150) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SQL
        );
    }

    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('customer_package_payments');
        Schema::enableForeignKeyConstraints();
    }
}