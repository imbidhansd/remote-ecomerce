<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSellerPackagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('seller_packages', function (Blueprint $table) {
            $table->id();

            // human readable name (nullable because translations may be used)
            $table->string('name')->nullable();

            // optional type (e.g. indie, iconic, influencer, celebrity)
            $table->string('type')->nullable();

            $table->string('slug')->unique();
            $table->string('logo')->nullable();

            // pricing_mode: fixed|percentage|tiered etc.
            $table->string('pricing_mode')->default('fixed');

            // numeric price and commission rate (commission may be percentage depending on pricing_mode)
            $table->decimal('price', 10, 2)->default(0);
            $table->decimal('commission_rate', 8, 2)->default(0);

            $table->integer('product_upload_limit')->default(0);
            $table->integer('duration')->default(0);
            $table->text('details')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('seller_packages');
    }
}
