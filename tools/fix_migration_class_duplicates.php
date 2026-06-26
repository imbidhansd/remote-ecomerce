<?php
// Script to detect duplicate migration class names and rename duplicates by
// appending a unique suffix to the class name. This avoids "Cannot declare
// class X, because the name is already in use" errors when running migrations.

$dir = __DIR__ . '/../database/migrations';
$files = glob($dir . '/*.php');

// Sort by filename to process in chronological order
sort($files);

$seen = [];
$changed = 0;

foreach ($files as $file) {
    $contents = file_get_contents($file);
    if ($contents === false) continue;

    if (preg_match('/class\s+([A-Za-z0-9_]+)\s+extends\s+Migration/', $contents, $m)) {
        $class = $m[1];
        if (isset($seen[$class])) {
            $seenCount = ++$seen[$class];
            $newClass = $class . '_dup' . $seenCount;
            $newContents = str_replace('class ' . $class . ' extends Migration', 'class ' . $newClass . ' extends Migration', $contents);
            if (file_put_contents($file, $newContents) !== false) {
                echo "Renamed class {$class} -> {$newClass} in {$file}\n";
                $changed++;
            } else {
                echo "Failed to write {$file}\n";
            }
        } else {
            $seen[$class] = 1;
        }
    }
}

if ($changed === 0) {
    echo "No duplicate migration classes found.\n";
} else {
    echo "Updated {$changed} migration files.\n";
}

?>
