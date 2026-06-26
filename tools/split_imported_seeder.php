<?php
// tools/split_imported_seeder.php
// Splits database/seeders/ImportedDumpDataSeeder.php's SQL INSERT blocks into per-table seeders
// Usage: php tools/split_imported_seeder.php

$root = realpath(dirname(__DIR__));
$seederPath = $root . '/database/seeders/ImportedDumpDataSeeder.php';
$targetDir = $root . '/database/seeders/Imported';
$backupPath = $seederPath . '.bak_before_split';

if (!file_exists($seederPath)) {
    echo "ImportedDumpDataSeeder.php not found: $seederPath\n";
    exit(1);
}

$src = file_get_contents($seederPath);
if ($src === false) {
    echo "Failed reading $seederPath\n";
    exit(1);
}

// Extract the SQL heredoc between <<<\'SQL\' and SQL
if (!preg_match("/<<<'SQL'\n(.*?)\nSQL/s", $src, $m)) {
    echo "No SQL heredoc found in ImportedDumpDataSeeder.php\n";
    exit(1);
}
$sql = $m[1];

// Find all INSERT INTO blocks with their preceding comment (if any)
$pattern = '/\/\* Inserts extracted from: (?P<file>.*?) \*\/\s*INSERT INTO\s+[`\"]?(?P<table>\w+)[`\"]?\s*\((?P<cols>[^\)]*)\)\s*VALUES\s*(?P<vals>.*?);\s*(?=\/\* Inserts extracted from:|\z)/is';
if (!preg_match_all($pattern, $sql, $matches, PREG_SET_ORDER)) {
    echo "No INSERT blocks found to split.\n";
    exit(0);
}

@mkdir($targetDir, 0755, true);
$tableSeeders = [];

function splitTuples($vals) {
    $tuples = [];
    $len = strlen($vals);
    $i = 0;
    while ($i < $len) {
        // find first '('
        while ($i < $len && $vals[$i] !== '(') $i++;
        if ($i >= $len) break;
        $start = $i;
        $depth = 0;
        $inString = false;
        $stringChar = '';
        $iLen = $len;
        for (; $i < $iLen; $i++) {
            $c = $vals[$i];
            if ($inString) {
                if ($c === $stringChar) {
                    // check for escaped quote by doubling or backslash
                    $next = ($i+1 < $iLen) ? $vals[$i+1] : null;
                    if ($next === $stringChar) { // '' escape in SQL
                        $i++; // skip doubled quote
                        continue;
                    }
                    $inString = false;
                } elseif ($c === "\\") {
                    $i++; // skip escaped char
                }
            } else {
                if ($c === '"' || $c === "'") {
                    $inString = true;
                    $stringChar = $c;
                } elseif ($c === '(') {
                    $depth++;
                } elseif ($c === ')') {
                    $depth--;
                    if ($depth === 0) {
                        $tuples[] = substr($vals, $start, $i - $start + 1);
                        break;
                    }
                }
            }
        }
        $i++;
    }
    return $tuples;
}

function parseTuple($tuple) {
    // tuple like: (1, 'a', NULL)
    $s = trim($tuple);
    if (strlen($s) >= 2 && $s[0] === '(' && substr($s, -1) === ')') {
        $s = substr($s, 1, -1);
    }
    $len = strlen($s);
    $i = 0;
    $vals = [];
    $token = '';
    $inString = false;
    $quoteChar = '';
    while ($i < $len) {
        $c = $s[$i];
        if ($inString) {
            if ($c === $quoteChar) {
                $next = ($i+1 < $len) ? $s[$i+1] : null;
                if ($next === $quoteChar) { // doubled quote
                    $token .= $quoteChar;
                    $i += 2;
                    continue;
                }
                $inString = false;
                $i++;
                continue;
            }
            if ($c === "\\") {
                $next = ($i+1 < $len) ? $s[$i+1] : null;
                if ($next !== null) {
                    $token .= $next;
                    $i += 2;
                    continue;
                }
            }
            $token .= $c;
            $i++;
        } else {
            if ($c === "'" || $c === '"') {
                $inString = true;
                $quoteChar = $c;
                $i++;
                continue;
            }
            if ($c === ',') {
                $vals[] = trim($token) === '' ? null : trim($token);
                $token = '';
                $i++;
                continue;
            }
            $token .= $c;
            $i++;
        }
    }
    if (strlen(trim($token)) > 0) {
        $vals[] = trim($token);
    }
    // convert SQL literals: NULL -> null, numeric -> int/float, strings already captured
    $converted = array_map(function($v){
        if ($v === null) return null;
        $vtrim = trim($v);
        if (strcasecmp($vtrim, 'NULL') === 0) return null;
        // if wrapped in quotes (we removed quotes in parsing stage for strings)
        // detect numeric
        if (is_numeric($vtrim)) {
            if (strpos($vtrim, '.') !== false) return (float)$vtrim;
            return (int)$vtrim;
        }
        // else return as string (strip surrounding quotes if any)
        $vtrim = preg_replace('/^\'(.*)\'$/s', '$1', $vtrim);
        $vtrim = preg_replace('/^\"(.*)\"$/s', '$1', $vtrim);
        return $vtrim;
    }, $vals);

    return $converted;
}

foreach ($matches as $m) {
    $table = $m['table'];
    $colsRaw = $m['cols'];
    $valsRaw = $m['vals'];

    $cols = array_map(function($c){
        $c = trim($c);
        $c = trim($c, "`\" ");
        return $c;
    }, explode(',', $colsRaw));

    $tuples = splitTuples($valsRaw);
    $rows = [];
    foreach ($tuples as $t) {
        $parsed = parseTuple($t);
        if (count($parsed) !== count($cols)) {
            // try to skip or pad
            // pad nulls
            while (count($parsed) < count($cols)) $parsed[] = null;
        }
        $assoc = [];
        for ($i = 0; $i < count($cols); $i++) {
            $assoc[$cols[$i]] = $parsed[$i] ?? null;
        }
        $rows[] = $assoc;
    }

    // prepare seeder file
    $class = ucfirst(camel_case($table)) . 'Seeder';
    // but camel_case helper may not exist; implement small function
}

// If camel_case helper not available, define
function camel_case($str) {
    $parts = preg_split('/[_\-]+/', $str);
    $parts = array_map('ucfirst', $parts);
    return implode('', $parts);
}

// Re-run loop to write files now that helper exists
foreach ($matches as $m) {
    $table = $m['table'];
    $colsRaw = $m['cols'];
    $valsRaw = $m['vals'];

    $cols = array_map(function($c){
        $c = trim($c);
        $c = trim($c, "`\" ");
        return $c;
    }, explode(',', $colsRaw));

    $tuples = splitTuples($valsRaw);
    $rows = [];
    foreach ($tuples as $t) {
        $parsed = parseTuple($t);
        if (count($parsed) !== count($cols)) {
            while (count($parsed) < count($cols)) $parsed[] = null;
        }
        $assoc = [];
        for ($i = 0; $i < count($cols); $i++) {
            $assoc[$cols[$i]] = $parsed[$i] ?? null;
        }
        $rows[] = $assoc;
    }

    $class = ucfirst(camel_case($table)) . 'Seeder';
    $ns = 'Database\\Seeders\\Imported';
    $fileDir = $targetDir;
    $filePath = $fileDir . '/' . $class . '.php';

    // write PHP array representation
    $rowsExport = var_export($rows, true);

    $php = <<<PHP
<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class $class extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: $table
        
        
        
        \$rows = $rowsExport;

        if (empty(\$rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', \$rows[0])) {
            DB::table('$table')->upsert(\$rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach (\$rows as \$r) {
            try {
                DB::table('$table')->insert(\$r);
            } catch (\Exception \$e) {
                // ignore duplicates or errors
            }
        }
    }
}
PHP;

    file_put_contents($filePath, $php);
    echo "Created seeder: $filePath\n";
    $tableSeeders[] = "\\Database\\Seeders\\Imported\\$class::class";
}

// Now overwrite ImportedDumpDataSeeder.php to call all generated seeders
$callList = implode(",\n            ", $tableSeeders);

$newImported = <<<PHP
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ImportedDumpDataSeeder extends Seeder
{
    public function run()
    {
        // Call per-table imported seeders (idempotent)
        \$this->call([
            $callList
        ]);
    }
}
PHP;

// backup original
copy($seederPath, $backupPath);
file_put_contents($seederPath, $newImported);

// regenerate composer autoload
echo "Done. Overwrote ImportedDumpDataSeeder.php and created per-table seeders.\n";
echo "Backup of original saved to: $backupPath\n";

exit(0);
