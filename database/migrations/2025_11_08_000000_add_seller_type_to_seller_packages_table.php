<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('seller_packages', 'seller_type')) {
            Schema::table('seller_packages', function (Blueprint $table) {
                $table->string('seller_type')->nullable()->after('type');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('seller_packages', 'seller_type')) {
            Schema::table('seller_packages', function (Blueprint $table) {
                $table->dropColumn('seller_type');
            });
        }
    }
};
