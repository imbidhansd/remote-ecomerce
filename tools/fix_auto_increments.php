<?php

/**
 * AUTO_INCREMENT REPAIR SCRIPT
 * 
 * This script ensures the AUTO_INCREMENT value for all tables
 * is set to MAX(id) + 1 to prevent duplicate entry errors.
 * 
 * Usage: php tools/fix_auto_increments.php
 */

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$tables = DB::select('SHOW TABLES');
$dbName = env('DB_DATABASE');
$keyName = "Tables_in_" . $dbName;

echo "Fixing AUTO_INCREMENT for all tables...\n";

foreach ($tables as $table) {
    if (isset($table->$keyName)) {
        $tableName = $table->$keyName;
        
        if (!Schema::hasTable($tableName)) continue;
        if (!Schema::hasColumn($tableName, 'id')) continue;

        try {
            // Check if column is auto increment
            $result = DB::select("SHOW COLUMNS FROM `$tableName` WHERE Field = 'id'");
            if (empty($result)) continue;
            
            $column = $result[0];
            if (str_contains(strtolower($column->Extra), 'auto_increment')) {
                $maxId = DB::table($tableName)->max('id');
                $nextId = $maxId ? $maxId + 1 : 1;
                
                DB::statement("ALTER TABLE `$tableName` AUTO_INCREMENT = $nextId");
                echo "  $tableName: Set AUTO_INCREMENT to $nextId (Max ID was " . ($maxId ?: 'None') . ")\n";
            }
        } catch (\Exception $e) {
            echo "  Error fixing AUTO_INCREMENT for $tableName: " . $e->getMessage() . "\n";
        }
    }
}

echo "\nAUTO_INCREMENT repair completed.\n";
