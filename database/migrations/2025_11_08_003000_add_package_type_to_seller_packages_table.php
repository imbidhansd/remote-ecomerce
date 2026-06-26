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
        if (!Schema::hasColumn('seller_packages', 'package_type')) {
            Schema::table('seller_packages', function (Blueprint $table) {
                $table->string('package_type', 191)->nullable()->after('name');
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
        if (Schema::hasColumn('seller_packages', 'package_type')) {
            Schema::table('seller_packages', function (Blueprint $table) {
                $table->dropColumn('package_type');
            });
        }
    }
};
