<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('seller_packages')) {
            Schema::table('seller_packages', function (Blueprint $table) {
                if (! Schema::hasColumn('seller_packages', 'type')) {
                    $table->string('type')->nullable()->after('name');
                }
                if (! Schema::hasColumn('seller_packages', 'pricing_mode')) {
                    $table->string('pricing_mode')->nullable()->after('type');
                }
                if (! Schema::hasColumn('seller_packages', 'details')) {
                    $table->text('details')->nullable()->after('pricing_mode');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('seller_packages')) {
            Schema::table('seller_packages', function (Blueprint $table) {
                if (Schema::hasColumn('seller_packages', 'details')) {
                    $table->dropColumn('details');
                }
                if (Schema::hasColumn('seller_packages', 'pricing_mode')) {
                    $table->dropColumn('pricing_mode');
                }
                if (Schema::hasColumn('seller_packages', 'type')) {
                    $table->dropColumn('type');
                }
            });
        }
    }
};


