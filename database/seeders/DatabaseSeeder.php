<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Make seeds resilient across hosts
        Schema::disableForeignKeyConstraints();
        DB::statement('SET sql_mode = ""');

        // Core demo data (imported per-table seeders, idempotent)
        $this->call([
            ImportedDumpDataSeeder::class,
            // Project-specific seeders (safe to run multiple times)
            ServiceCategorySeeder::class,
            ServiceSeeder::class,
            SellerPackageSeeder::class,
            AssignPermissionsToAdminSeeder::class,
            AssignServiceCategoryPermissionsToAdminSeeder::class,
        ]);

        Schema::enableForeignKeyConstraints();
    }
}
