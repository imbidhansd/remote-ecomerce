<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('seller_packages') && ! Schema::hasColumn('seller_packages', 'name')) {
            Schema::table('seller_packages', function (Blueprint $table) {
                $table->string('name')->nullable()->after('slug');
            });

            // Populate name from services where possible
            DB::table('seller_packages')->whereNull('name')->whereNotNull('services')->update([
                'name' => DB::raw('services')
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('seller_packages') && Schema::hasColumn('seller_packages', 'name')) {
            Schema::table('seller_packages', function (Blueprint $table) {
                $table->dropColumn('name');
            });
        }
    }
};


