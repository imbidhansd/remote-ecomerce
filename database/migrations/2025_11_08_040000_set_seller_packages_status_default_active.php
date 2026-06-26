<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

class SetSellerPackagesStatusDefaultActive extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        if (!Schema::hasTable('seller_packages')) {
            return;
        }

        // Set existing records to active (1)
        DB::table('seller_packages')->update(['status' => 1]);

        // Change default to 1. Use SQL statement since changing column defaults via the schema builder
        // can require doctrine/dbal. This is MySQL-specific.
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE `seller_packages` MODIFY `status` TINYINT(1) NOT NULL DEFAULT 1');
        } elseif ($driver === 'sqlite') {
            // SQLite default change requires table rebuild; skip altering default.
        } else {
            // Fallback: try Schema change (may require doctrine/dbal)
            try {
                Schema::table('seller_packages', function (Blueprint $table) {
                    $table->tinyInteger('status')->default(1)->change();
                });
            } catch (\Exception $e) {
                // If it fails, rethrow to inform developer to install doctrine/dbal
                throw $e;
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        if (!Schema::hasTable('seller_packages')) {
            return;
        }

        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE `seller_packages` MODIFY `status` TINYINT(1) NOT NULL DEFAULT 0');
        } else {
            try {
                Schema::table('seller_packages', function (Blueprint $table) {
                    $table->tinyInteger('status')->default(0)->change();
                });
            } catch (\Exception $e) {
                // ignore
            }
        }
    }
}
