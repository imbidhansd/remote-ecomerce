<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * This migration converts users who registered with vendor_type = 'vendor_5'
     * into having user_type = 'service_provider'. It's idempotent.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('users')) {
            // Only update rows that are not already marked as service_provider
            DB::table('users')
                ->where('vendor_type', 'vendor_5')
                ->where(function ($q) {
                    $q->whereNull('user_type')->orWhere('user_type', '<>', 'service_provider');
                })
                ->update(['user_type' => 'service_provider']);
        }
    }

    /**
     * Reverse the migrations.
     *
     * This will set user_type back to 'seller' for those vendor_5 users that
     * were set to 'service_provider' by this migration. Use with caution.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('users')) {
            DB::table('users')
                ->where('vendor_type', 'vendor_5')
                ->where('user_type', 'service_provider')
                ->update(['user_type' => 'seller']);
        }
    }
};
