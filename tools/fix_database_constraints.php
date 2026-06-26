<?php

/**
 * DATABASE REPAIR SCRIPT
 * 
 * This script fixes two critical issues:
 * 1. Missing PRIMARY KEY and AUTO_INCREMENT on 'id' columns.
 * 2. Duplicate records with 'id = 0' caused by missing constraints.
 * 
 * Usage: php tools/fix_database_constraints.php
 */

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

function fixTableConstraints($tableName) {
    if (!Schema::hasTable($tableName)) return;

    // Check if 'id' exists
    if (!Schema::hasColumn($tableName, 'id')) {
        echo "Table $tableName has no 'id' column. Skipping.\n";
        return;
    }

    echo "Processing table: $tableName...\n";

    // Get column info
    $result = DB::select("SHOW COLUMNS FROM `$tableName` WHERE Field = 'id'");
    if (empty($result)) return;
    $column = $result[0];
    $type = strtolower($column->Type);
    $isNumeric = str_contains($type, 'int') || str_contains($type, 'decimal') || str_contains($type, 'float') || str_contains($type, 'double');

    // 1. Identify records with ID = 0
    $zeroCount = DB::table($tableName)->where('id', 0)->orWhere('id', '0')->count();
    
    if ($zeroCount > 0) {
        echo "  Found $zeroCount records with ID 0 in $tableName.\n";
        
        // Reassign ID 0 to a new unique ID
        $zeroRecords = DB::table($tableName)->where('id', 0)->orWhere('id', '0')->get();
        foreach ($zeroRecords as $record) {
            if ($isNumeric) {
                $newId = (int)DB::table($tableName)->max('id') + 1;
            } else {
                $newId = (string)Str::uuid();
            }
            
            // Disable foreign key checks for reassignment
            DB::statement('SET FOREIGN_KEY_CHECKS = 0');
            
            // Update the record to a new ID
            // Using a unique constraint workaround if necessary
            DB::table($tableName)->where('id', 0)->limit(1)->update(['id' => $newId]);
            
            // Update referencing tables (heuristic)
            updateReferencingTables($tableName, 0, $newId);
            
            echo "  Reassigned ID 0 to $newId in $tableName.\n";
            DB::statement('SET FOREIGN_KEY_CHECKS = 1');
        }
    }

    // 2. Add Primary Key and Auto Increment if missing
    try {
        if ($column->Key !== 'PRI' || ($isNumeric && !str_contains($column->Extra, 'auto_increment'))) {
            echo "  Restoring constraints for $tableName.id...\n";
            
            try {
                if ($isNumeric) {
                    DB::statement("ALTER TABLE `$tableName` MODIFY `id` " . strtoupper($column->Type) . " NOT NULL AUTO_INCREMENT, ADD PRIMARY KEY (`id`)");
                } else {
                    DB::statement("ALTER TABLE `$tableName` ADD PRIMARY KEY (`id`)");
                }
            } catch (\Exception $e) {
                // Handle pre-existing primary key elsewhere
                if (str_contains($e->getMessage(), 'Multiple primary key defined')) {
                    if ($isNumeric) {
                        DB::statement("ALTER TABLE `$tableName` MODIFY `id` " . strtoupper($column->Type) . " NOT NULL AUTO_INCREMENT");
                    }
                } else {
                    throw $e;
                }
            }
            echo "  Successfully restored constraints for $tableName.\n";
        } else {
            echo "  Constraints already exist for $tableName.\n";
        }
    } catch (\Exception $e) {
        echo "  Error fixing constraints for $tableName: " . $e->getMessage() . "\n";
    }
}

function updateReferencingTables($parentTable, $oldId, $newId) {
    $map = [
        'products' => [
            ['product_translations', 'product_id'],
            ['product_stocks', 'product_id'],
            ['product_categories', 'product_id'],
            ['product_taxes', 'product_id'],
            ['carts', 'product_id'],
            ['wishlists', 'product_id'],
            ['reviews', 'product_id'],
        ],
        'uploads' => [
            ['products', 'thumbnail_img'],
            ['products', 'photos'],
            ['products', 'meta_img'],
            ['shops', 'logo'],
            ['shops', 'top_banner'],
            ['categories', 'banner'],
            ['categories', 'icon'],
            ['blogs', 'banner'],
            ['blogs', 'meta_img'],
        ],
        'categories' => [
            ['products', 'category_id'],
            ['product_categories', 'category_id'],
            ['categories', 'parent_id'],
        ]
    ];

    if (isset($map[$parentTable])) {
        foreach ($map[$parentTable] as $ref) {
            $childTable = $ref[0];
            $foreignKey = $ref[1];
            
            if (Schema::hasTable($childTable) && Schema::hasColumn($childTable, $foreignKey)) {
                if (in_array($foreignKey, ['photos', 'banners_half_width'])) {
                    DB::table($childTable)
                        ->where($foreignKey, (string)$oldId)
                        ->orWhere($foreignKey, 'LIKE', "$oldId,%")
                        ->orWhere($foreignKey, 'LIKE', "%,$oldId")
                        ->orWhere($foreignKey, 'LIKE', "%,$oldId,%")
                        ->update([$foreignKey => DB::raw("REPLACE($foreignKey, '$oldId', '$newId')")]);
                } else {
                    DB::table($childTable)
                        ->where($foreignKey, $oldId)
                        ->update([$foreignKey => $newId]);
                }
            }
        }
    }
}

// Get all tables
$tables = DB::select('SHOW TABLES');
$dbName = env('DB_DATABASE');
$keyName = "Tables_in_" . $dbName;

foreach ($tables as $table) {
    if (isset($table->$keyName)) {
        $tableName = $table->$keyName;
        fixTableConstraints($tableName);
    }
}

echo "\nDatabase repair completed.\n";
