<?php
// Script: tools/sql_to_migrations.php
// Purpose: Convert bumppa_demo.sql into separate Laravel migration files.
// Behavior:
//  - Extract each CREATE TABLE `name` ...; block and any INSERT INTO `name` ...; statements
//    associated with that table and produce a migration file per table that runs
//    DB::unprepared(...) with those statements in up(), and Schema::dropIfExists in down().
//  - Migration files are written to database/migrations with timestamps starting from now.
//  - This approach preserves original SQL and keeps migrations per-table.

$root = dirname(__DIR__);
$sqlPath = $root . DIRECTORY_SEPARATOR . 'bumppa_demo.sql';
$outDir = $root . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'migrations';

if (!file_exists($sqlPath)) {
    fwrite(STDERR, "SQL dump not found at {$sqlPath}\n");
    exit(1);
}

$sql = file_get_contents($sqlPath);
if ($sql === false) {
    fwrite(STDERR, "Failed to read SQL dump\n");
    exit(1);
}

// Normalize line endings
$sql = str_replace(["\r\n", "\r"], "\n", $sql);

// Find all CREATE TABLE blocks
$createPattern = '/CREATE TABLE `([^`]+)`[\s\S]*?;\n/i';
if (!preg_match_all($createPattern, $sql, $creates, PREG_OFFSET_CAPTURE)) {
    fwrite(STDERR, "No CREATE TABLE statements found in dump.\n");
    exit(1);
}

// Find all INSERT INTO statements and group them by table
$insertPattern = '/INSERT INTO `([^`]+)`[\s\S]*?;\n/i';
$insertsByTable = [];
if (preg_match_all($insertPattern, $sql, $insertMatches)) {
    foreach ($insertMatches[0] as $idx => $stmt) {
        $table = $insertMatches[1][$idx];
        if (!isset($insertsByTable[$table])) $insertsByTable[$table] = [];
        $insertsByTable[$table][] = $stmt;
    }
}

// Prepare base timestamp for migration filenames
$baseTs = time();
$counter = 0;

foreach ($creates[0] as $match) {
    $fullCreate = $match[0];
    // Extract table name again from the string
    if (!preg_match('/CREATE TABLE `([^`]+)`/i', $fullCreate, $m)) continue;
    $table = $m[1];

    // Collect INSERTs for this table
    $inserts = isset($insertsByTable[$table]) ? implode("\n", $insertsByTable[$table]) : '';

    // Build migration class name
    $className = 'Create' . str_replace(' ', '', ucwords(str_replace(['_', '-'], ' ', $table))) . 'Table';

    // Make timestamped filename
    $ts = date('Y_m_d_His', $baseTs + $counter);
    $filename = $ts . '_create_' . $table . '_table.php';
    $filePath = $outDir . DIRECTORY_SEPARATOR . $filename;

    // Compose SQL block for this migration (CREATE + INSERTs)
    $sqlBlock = trim($fullCreate);
    if (!empty($inserts)) {
        $sqlBlock .= "\n\n" . trim($inserts);
    }

    // Escape nowdoc delimiter by ensuring no sequence of EOF in SQL
    $migrationContent = <<<PHP
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class {$className} extends Migration
{
    public function up()
    {
        // The original SQL for creating and populating the `{$table}` table.
        DB::unprepared(<<<'SQL'
{$sqlBlock}
SQL
        );
    }

    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('{$table}');
        Schema::enableForeignKeyConstraints();
    }
}
PHP;

    // Write file
    if (file_put_contents($filePath, $migrationContent) === false) {
        fwrite(STDERR, "Failed to write migration for table {$table} to {$filePath}\n");
    } else {
        echo "Wrote migration: {$filePath}\n";
    }

    $counter++;
}

echo "Done. Generated {$counter} migrations in {$outDir}\n";

?>
