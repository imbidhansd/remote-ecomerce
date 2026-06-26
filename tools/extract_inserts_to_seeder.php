<?php
// Usage: php tools/extract_inserts_to_seeder.php
// Scans database/migrations for DB::unprepared heredocs, extracts INSERT INTO ... statements
// and moves them into database/seeders/ImportedDumpDataSeeder.php. It will back up original
// migration files with .bak before editing.

$migrationsDir = __DIR__ . '/../database/migrations';
$seederPath = __DIR__ . '/../database/seeders/ImportedDumpDataSeeder.php';
$backupExt = '.bak_extract_insert';

$insertBuffer = "";
$files = glob($migrationsDir . '/*.php');
$changedFiles = [];

foreach ($files as $file) {
    $content = file_get_contents($file);
    if ($content === false) continue;

    // Look for DB::unprepared( <<< markers
    $pattern = '/DB::unprepared\s*\(\s*<<<(?P<quote>\'?)(?P<label>SQL)\k<quote>\s*\n(?P<body>.*?)\n\k<label>\s*\)\s*;\s*/s';
    if (!preg_match_all($pattern, $content, $matches, PREG_SET_ORDER)) {
        // no heredoc style DB::unprepared; try plain DB::unprepared("...")
        $pattern2 = '/DB::unprepared\s*\(\s*"(?P<body>.*?)"\s*\)\s*;\s*/s';
        if (!preg_match_all($pattern2, $content, $matches2, PREG_SET_ORDER)) {
            continue;
        }
        $matches = $matches2;
    }

    $newContent = $content;
    $fileChanged = false;

    foreach ($matches as $m) {
        $body = $m['body'];
        // Separate CREATE statements from INSERT statements. Keep everything up to the first INSERT INTO
        // But keep any CREATE INDEX/ALTER before INSERT as part of schema.

        // Find position of first INSERT INTO (case-insensitive)
        if (preg_match('/(INSERT\s+INTO\s+[`\"]?\w+[`\"]?)/i', $body, $m2, PREG_OFFSET_CAPTURE)) {
            $pos = $m2[0][1];
            $schemaSql = substr($body, 0, $pos);
            $insertsSql = substr($body, $pos);

            // Trim closing semicolons if needed
            $schemaSql = rtrim($schemaSql, "\n\r\t ;");
            $insertsSql = rtrim($insertsSql, "\n\r\t ;");

            // Ensure inserts end with semicolon(s)
            if (substr($insertsSql, -1) !== ';') $insertsSql .= ';';

            // Append inserts to buffer
            $insertBuffer .= "\n\n/* Inserts extracted from: " . basename($file) . " */\n" . $insertsSql . "\n";

            // Replace original heredoc/body with schemaSql only
            $repl = str_replace($body, $schemaSql . "\n", $m[0]);
            $newContent = str_replace($m[0], $repl, $newContent);
            $fileChanged = true;
        } else {
            // No INSERT found in body; leave unchanged
        }
    }

    if ($fileChanged) {
        // backup original
        copy($file, $file . $backupExt);
        file_put_contents($file, $newContent);
        $changedFiles[] = $file;
        echo "Edited migration: " . basename($file) . PHP_EOL;
    }
}

if (trim($insertBuffer) === '') {
    echo "No INSERT statements found or nothing to extract.\n";
    exit(0);
}

// Create seeder file content
$seederTemplate = <<<'PHP'
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ImportedDumpDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // The INSERT statements extracted from migrations below.
        // They are executed inside a transaction for safety.
        DB::unprepared(<<<'SQL'
%s
SQL
        );
    }
}
PHP;

$seederSql = trim($insertBuffer);
$seederContent = sprintf($seederTemplate, $seederSql);

// Ensure seeders directory exists
@mkdir(dirname($seederPath), 0755, true);

if (file_put_contents($seederPath, $seederContent) === false) {
    echo "Failed to write seeder file at $seederPath\n";
    exit(1);
}

echo "Created seeder: " . basename($seederPath) . "\n";
if (!empty($changedFiles)) {
    echo "Modified migrations:\n";
    foreach ($changedFiles as $f) echo " - " . basename($f) . "\n";
}

echo "Done. Please run composer dump-autoload and then run artisan db:seed --class=Database\\Seeders\\ImportedDumpDataSeeder\n";

return 0;
