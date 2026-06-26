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
    public function up(): void
    {
        if (Schema::hasTable('seller_packages') && ! Schema::hasColumn('seller_packages', 'slug')) {
            Schema::table('seller_packages', function (Blueprint $table) {
                // place slug after services if name column does not exist
                if (Schema::hasColumn('seller_packages', 'name')) {
                    $table->string('slug')->nullable()->unique()->after('name');
                } else {
                    $table->string('slug')->nullable()->unique()->after('services');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        if (Schema::hasTable('seller_packages') && Schema::hasColumn('seller_packages', 'slug')) {
            Schema::table('seller_packages', function (Blueprint $table) {
                $table->dropUnique(['slug']);
                $table->dropColumn('slug');
            });
        }
    }
};


