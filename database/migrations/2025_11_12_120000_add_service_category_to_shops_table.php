<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('shops') && !Schema::hasColumn('shops', 'service_category')) {
            Schema::table('shops', function (Blueprint $table) {
                $table->string('service_category')->nullable()->index()->after('seller_package_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('shops') && Schema::hasColumn('shops', 'service_category')) {
            Schema::table('shops', function (Blueprint $table) {
                $table->dropColumn('service_category');
            });
        }
    }
};
