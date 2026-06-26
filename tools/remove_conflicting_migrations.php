<?php
// Remove migrations in database/migrations that declare classes already present
// in vendor/*/database/migrations. This avoids duplicate class declaration errors
// when packages load their migrations via loadMigrationsFrom().

$projectRoot = dirname(__DIR__);
$appDir = $projectRoot . '/database/migrations';

// Recursively collect class names from vendor/*/database/migrations
$vendorDir = $projectRoot . '/vendor';
$vendorClasses = [];
if (is_dir($vendorDir)) {
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($vendorDir));
    foreach ($it as $file) {
        if ($file->isFile() && strtolower($file->getExtension()) === 'php') {
            $path = $file->getPathname();
            // only check files under vendor/*/database/migrations
            if (strpos($path, DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR) !== false && strpos($path, DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'migrations' . DIRECTORY_SEPARATOR) !== false) {
                $c = file_get_contents($path);
                if (preg_match('/class\\s+([A-Za-z0-9_]+)\\s+extends\\s+Migration/', $c, $m)) {
                    $vendorClasses[$m[1]] = $path;
                }
            }
        }
    }
}

$appFiles = glob($appDir . '/*.php');
$removed = 0;
foreach ($appFiles as $af) {
    $c = file_get_contents($af);
    if (preg_match('/class\\s+([A-Za-z0-9_]+)\\s+extends\\s+Migration/', $c, $m)) {
        $class = $m[1];
        if (isset($vendorClasses[$class])) {
            // remove this file to avoid duplicate class declarations
            if (unlink($af)) {
                echo "Removed conflicting migration: {$af} (class {$class}) - vendor provides {$vendorClasses[$class]}\\n";
                $removed++;
            } else {
                echo "Failed to remove {$af}\\n";
            }
        }
    }
}

if ($removed === 0) echo "No conflicting migrations found.\n";
else echo "Removed {$removed} conflicting migration(s).\n";

?>
