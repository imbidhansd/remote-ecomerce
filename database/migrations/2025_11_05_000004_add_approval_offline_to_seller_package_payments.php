<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class AddApprovalOfflineToSellerPackagePayments extends Migration
{
    /**
     * Run the migrations.
     * Adds `approval` and `offline_payment` columns if they are missing so
     * `seller_purchase_payment_done()` can run safely.
     */
    public function up()
    {
        if (!Schema::hasTable('seller_package_payments')) {
            return;
        }

        Schema::table('seller_package_payments', function (Blueprint $table) {
            if (!Schema::hasColumn('seller_package_payments', 'approval')) {
                $table->unsignedTinyInteger('approval')->default(1)->after('payment_details');
            }

            if (!Schema::hasColumn('seller_package_payments', 'offline_payment')) {
                $table->unsignedTinyInteger('offline_payment')->default(0)->after('approval');
            }
        });
    }

    /**
     * Reverse the migrations.
     * Drops the columns if they exist.
     */
    public function down()
    {
        if (!Schema::hasTable('seller_package_payments')) {
            return;
        }

        Schema::table('seller_package_payments', function (Blueprint $table) {
            if (Schema::hasColumn('seller_package_payments', 'offline_payment')) {
                $table->dropColumn('offline_payment');
            }
            if (Schema::hasColumn('seller_package_payments', 'approval')) {
                $table->dropColumn('approval');
            }
        });
    }
}
