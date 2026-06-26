<?php
// Temporary DB connectivity probe. REMOVE AFTER USE.
header('Content-Type: text/plain; charset=utf-8');

$base = dirname(__DIR__);
$envPath = $base.'/.env';

function readEnvKey($path, $key, $default = '') {
    if (!is_file($path)) return $default;
    $lines = @file($path, FILE_IGNORE_NEW_LINES) ?: [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') continue;
        if (stripos($line, $key.'=') === 0) {
            $value = substr($line, strlen($key) + 1);
            $value = trim($value);
            if ((str_starts_with($value, "\"") && str_ends_with($value, "\"")) ||
                (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
                $value = substr($value, 1, -1);
            }
            return $value;
        }
    }
    return $default;
}

$driver = readEnvKey($envPath, 'DB_CONNECTION', 'mysql');
$host   = readEnvKey($envPath, 'DB_HOST', '127.0.0.1');
$port   = readEnvKey($envPath, 'DB_PORT', '3306');
$dbname = readEnvKey($envPath, 'DB_DATABASE', '');
$user   = readEnvKey($envPath, 'DB_USERNAME', '');
$pass   = readEnvKey($envPath, 'DB_PASSWORD', '');

echo "DB driver=$driver\n";
echo "DB host=$host\n";
echo "DB port=$port\n";
echo "DB name=".($dbname !== '' ? '[SET]' : '[MISSING]')."\n";
echo "DB user=".($user !== '' ? '[SET]' : '[MISSING]')."\n";

if ($driver !== 'mysql') {
    echo "Only mysql driver is tested here.\n";
}

if (!extension_loaded('pdo_mysql')) {
    echo "pdo_mysql extension is NOT loaded. Enable it in cPanel PHP extensions.\n";
    exit(0);
}

$dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_TIMEOUT => 5,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    $v = $pdo->query('select version() as v')->fetchColumn();
    echo "DB connection=OK\n";
    echo "MySQL version=$v\n";
    // check migrations table existence
    $stmt = $pdo->query("SHOW TABLES LIKE 'migrations'");
    $hasMigrations = $stmt && $stmt->fetchColumn() ? 'YES' : 'NO';
    echo "migrations_table_exists=$hasMigrations\n";
} catch (Throwable $e) {
    // Print sanitized error without credentials
    $code = $e->getCode();
    $msg  = $e->getMessage();
    // Redact host and username from message
    $msg = str_replace([$host, $user], ['[HOST]', '[USER]'], $msg);
    echo "DB connection=FAIL\n";
    echo "error_code=".$code."\n";
    echo "error_message=".$msg."\n";
}

echo "\nNotes:\n- If host is 'mysql', change DB_HOST to 127.0.0.1 or your host-provided MySQL hostname.\n- Ensure the database, user, and privileges exist and match the .env.\n- Remove public/health_db.php after debugging.\n";
