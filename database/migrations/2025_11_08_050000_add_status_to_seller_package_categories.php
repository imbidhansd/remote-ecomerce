<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

class AddStatusToSellerPackageCategories extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('seller_package_categories')) {
            return;
        }

        Schema::table('seller_package_categories', function (Blueprint $table) {
            if (!Schema::hasColumn('seller_package_categories', 'status')) {
                $table->tinyInteger('status')->default(1)->after('details');
            }
        });

        // Ensure existing rows are active
        DB::table('seller_package_categories')->update(['status' => 1]);
    }

    public function down()
    {
        if (!Schema::hasTable('seller_package_categories')) {
            return;
        }

        Schema::table('seller_package_categories', function (Blueprint $table) {
            if (Schema::hasColumn('seller_package_categories', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
}
