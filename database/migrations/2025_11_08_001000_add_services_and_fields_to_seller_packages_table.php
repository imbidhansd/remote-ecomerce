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
     * @return void
     */
    public function up()
    {
        Schema::table('seller_packages', function (Blueprint $table) {
            // add services column if not exists
            if (!Schema::hasColumn('seller_packages', 'services')) {
                $table->string('services')->nullable()->after('name');
            }

            // new fields
            if (!Schema::hasColumn('seller_packages', 'visibility')) {
                $table->string('visibility')->default('public')->after('services');
            }
            if (!Schema::hasColumn('seller_packages', 'analytics')) {
                $table->tinyInteger('analytics')->default(0)->after('visibility');
            }
            if (!Schema::hasColumn('seller_packages', 'support')) {
                $table->string('support')->nullable()->after('analytics');
            }
            if (!Schema::hasColumn('seller_packages', 'extras')) {
                $table->text('extras')->nullable()->after('support');
            }
        });

        // copy values from 'type' into 'services' if both exist
        if (Schema::hasColumn('seller_packages', 'type') && Schema::hasColumn('seller_packages', 'services')) {
            DB::statement('UPDATE seller_packages SET services = `type` WHERE services IS NULL OR services = ""');

            // drop the old type column
            Schema::table('seller_packages', function (Blueprint $table) {
                if (Schema::hasColumn('seller_packages', 'type')) {
                    $table->dropColumn('type');
                }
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
        Schema::table('seller_packages', function (Blueprint $table) {
            if (Schema::hasColumn('seller_packages', 'services')) {
                $table->string('type')->nullable()->after('name');
                DB::statement('UPDATE seller_packages SET `type` = services WHERE `type` IS NULL OR `type` = ""');
                $table->dropColumn('services');
            }

            if (Schema::hasColumn('seller_packages', 'visibility')) {
                $table->dropColumn('visibility');
            }
            if (Schema::hasColumn('seller_packages', 'analytics')) {
                $table->dropColumn('analytics');
            }
            if (Schema::hasColumn('seller_packages', 'support')) {
                $table->dropColumn('support');
            }
            if (Schema::hasColumn('seller_packages', 'extras')) {
                $table->dropColumn('extras');
            }
        });
    }
};
