<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Call seller package seeder
        if (class_exists(\Database\Seeders\SellerPackageSeeder::class)) {
            $this->call(\Database\Seeders\SellerPackageSeeder::class);
        } else {
            // fallback for older Laravel seeder namespace
            if (class_exists('SellerPackageSeeder')) {
                $this->call('SellerPackageSeeder');
            }
        }
        // Call imported dump data seeder (INSERTs extracted from migrations)
        if (class_exists(\Database\Seeders\ImportedDumpDataSeeder::class)) {
            $this->call(\Database\Seeders\ImportedDumpDataSeeder::class);
        } else {
            // fallback for older seeder naming
            if (class_exists('ImportedDumpDataSeeder')) {
                $this->call('ImportedDumpDataSeeder');
            }
        }
    }
}
