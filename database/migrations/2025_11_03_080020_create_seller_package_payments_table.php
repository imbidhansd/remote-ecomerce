<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSellerPackagePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('seller_package_payments', function (Blueprint $table) {
            $table->id();
            // users.id in this project is an INT UNSIGNED (from the imported dump),
            // so use unsignedInteger for compatibility instead of unsignedBigInteger.
            $table->unsignedInteger('user_id');
            $table->foreignId('seller_package_id')->constrained('seller_packages')->cascadeOnDelete();
            $table->decimal('amount', 10, 2)->default(0);
            $table->string('payment_method')->nullable();
            $table->text('payment_details')->nullable();
            $table->string('trx_id')->nullable();
            $table->timestamps();

            // Add foreign key to users.id (int unsigned) explicitly
            // NOTE: users.id in the imported dump is not indexed/primary, so
            // adding a foreign key constraint fails. We'll keep user_id as a
            // plain unsigned integer to avoid FK errors.
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('seller_package_payments');
    }
}
