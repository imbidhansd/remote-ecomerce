<?php
// Temporary health probe. REMOVE AFTER USE.
header('Content-Type: text/plain; charset=utf-8');

$base = dirname(__DIR__);
$public = __DIR__;

echo "Laravel health probe (temporary)\n";
echo "PHP_VERSION=".PHP_VERSION."\n";
echo "BASE_DIR=$base\n";
echo "PUBLIC_DIR=$public\n";

$vendor = $base.'/vendor/autoload.php';
$envFile = $base.'/.env';
$bootstrapCache = $base.'/bootstrap/cache';
$storageDir = $base.'/storage';

// Check vendor
$vendorOk = file_exists($vendor);
echo "vendor/autoload.php=".($vendorOk ? 'OK' : 'MISSING')."\n";

// Check .env
$envOk = file_exists($envFile);
echo ".env=".($envOk ? 'OK' : 'MISSING')."\n";

$appKeyStatus = 'UNKNOWN';
if ($envOk) {
    $appKey = '';
    $lines = @file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach ($lines as $line) {
        if (strpos($line, 'APP_KEY=') === 0) {
            $appKey = trim(substr($line, 8));
            break;
        }
    }
    $appKeyStatus = $appKey !== '' ? 'SET' : 'MISSING';
}
echo "APP_KEY=$appKeyStatus\n";

// Permissions
$storageWritable = is_dir($storageDir) && is_writable($storageDir);
$cacheWritable = is_dir($bootstrapCache) && is_writable($bootstrapCache);
echo "storage_writable=".($storageWritable ? 'YES' : 'NO')."\n";
echo "bootstrap_cache_writable=".($cacheWritable ? 'YES' : 'NO')."\n";

// Write test in storage
$testFile = $storageDir.'/healthcheck_'.uniqid().'.tmp';
$writeOk = @file_put_contents($testFile, 'ok') !== false;
if ($writeOk) {
    @unlink($testFile);
}
echo "storage_write_test=".($writeOk ? 'OK' : 'FAIL')."\n";

echo "\nNext steps:\n";
echo "- If vendor is MISSING, run: composer install --no-dev --optimize-autoloader\n";
echo "- If .env is MISSING, copy .env.example to .env and set APP_KEY, DB_*, APP_URL\n";
echo "- If APP_KEY is MISSING, run: php artisan key:generate\n";
echo "- Ensure permissions: storage and bootstrap/cache must be writable by the web user\n";
echo "- Remove public/health.php after debugging.\n";
