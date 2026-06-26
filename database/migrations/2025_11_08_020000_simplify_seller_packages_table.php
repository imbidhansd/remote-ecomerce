<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SimplifySellerPackagesTable extends Migration
{
    /**
     * Run the migrations.
     * Ensure the kept columns exist, and remove other columns that are no longer needed.
     */
    public function up()
    {
        if (!Schema::hasTable('seller_packages')) {
            return;
        }

        // Ensure required columns exist (add if missing)
        Schema::table('seller_packages', function (Blueprint $table) {
            if (!Schema::hasColumn('seller_packages', 'product_upload_limit')) {
                $table->integer('product_upload_limit')->default(0)->after('id');
            }
            if (!Schema::hasColumn('seller_packages', 'services')) {
                $table->string('services', 191)->nullable()->after('product_upload_limit');
            }
            if (!Schema::hasColumn('seller_packages', 'commission_rate')) {
                $table->decimal('commission_rate', 8, 2)->default(0)->after('services');
            }
            if (!Schema::hasColumn('seller_packages', 'duration')) {
                $table->integer('duration')->default(0)->after('commission_rate');
            }
            if (!Schema::hasColumn('seller_packages', 'price')) {
                $table->decimal('price', 10, 2)->default(0)->after('duration');
            }
            if (!Schema::hasColumn('seller_packages', 'visibility')) {
                $table->string('visibility', 191)->nullable()->after('price');
            }
            if (!Schema::hasColumn('seller_packages', 'analytics')) {
                $table->string('analytics', 191)->nullable()->after('visibility');
            }
            if (!Schema::hasColumn('seller_packages', 'support')) {
                $table->string('support', 191)->nullable()->after('analytics');
            }
            if (!Schema::hasColumn('seller_packages', 'extras')) {
                $table->string('extras', 191)->nullable()->after('support');
            }
            if (!Schema::hasColumn('seller_packages', 'status')) {
                $table->tinyInteger('status')->default(0)->after('extras');
            }
        });

        // Drop other columns if they exist. We check existence to avoid errors when running in different environments.
        $columnsToDrop = [
            'name', 'package_type', 'seller_type', 'slug', 'logo', 'pricing_mode', 'details'
        ];

        Schema::table('seller_packages', function (Blueprint $table) use ($columnsToDrop) {
            foreach ($columnsToDrop as $col) {
                if (Schema::hasColumn('seller_packages', $col)) {
                    try {
                        $table->dropColumn($col);
                    } catch (\Exception $e) {
                        // Some DB drivers require doctrine/dbal for dropping columns; if that's the case,
                        // we rethrow so the developer running migrations can install the package or run the SQL manually.
                        throw $e;
                    }
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     * Recreate a small set of previously dropped columns as nullable values to allow rollback.
     */
    public function down()
    {
        if (!Schema::hasTable('seller_packages')) {
            return;
        }

        Schema::table('seller_packages', function (Blueprint $table) {
            if (!Schema::hasColumn('seller_packages', 'name')) {
                $table->string('name', 191)->nullable()->after('id');
            }
            if (!Schema::hasColumn('seller_packages', 'package_type')) {
                $table->string('package_type', 191)->nullable()->after('name');
            }
            if (!Schema::hasColumn('seller_packages', 'seller_type')) {
                $table->string('seller_type', 191)->nullable()->after('package_type');
            }
            if (!Schema::hasColumn('seller_packages', 'slug')) {
                $table->string('slug', 191)->nullable()->after('seller_type');
            }
            if (!Schema::hasColumn('seller_packages', 'logo')) {
                $table->string('logo', 191)->nullable()->after('slug');
            }
            if (!Schema::hasColumn('seller_packages', 'pricing_mode')) {
                $table->string('pricing_mode', 191)->nullable()->after('logo');
            }
            if (!Schema::hasColumn('seller_packages', 'details')) {
                $table->text('details')->nullable()->after('pricing_mode');
            }
        });
    }
}
