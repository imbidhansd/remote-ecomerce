<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSubcategoryToSellerPackages extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        if (!Schema::hasTable('seller_packages')) {
            return;
        }

        Schema::table('seller_packages', function (Blueprint $table) {
            if (!Schema::hasColumn('seller_packages', 'subcategory_id')) {
                $table->unsignedBigInteger('subcategory_id')->nullable()->after('services')->index();
                $table->foreign('subcategory_id')->references('id')->on('seller_package_categories')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        if (!Schema::hasTable('seller_packages')) {
            return;
        }

        Schema::table('seller_packages', function (Blueprint $table) {
            if (Schema::hasColumn('seller_packages', 'subcategory_id')) {
                // drop foreign key first if exists
                try {
                    $table->dropForeign(['subcategory_id']);
                } catch (\Exception $e) {
                    // ignore if foreign key doesn't exist
                }
                $table->dropColumn('subcategory_id');
            }
        });
    }
}
