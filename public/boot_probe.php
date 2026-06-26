<?php
// Temporary Laravel boot probe. REMOVE AFTER USE.
// Prints the first exception thrown during framework boot or first request handling.
header('Content-Type: text/plain; charset=utf-8');

function out($k, $v) { echo $k.'='.$v."\n"; }

echo "Laravel boot probe (temporary)\n";

try {
    $start = microtime(true);

    require __DIR__.'/../vendor/autoload.php';

    $app = require __DIR__.'/../bootstrap/app.php';

    // Try to make the HTTP kernel
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

    // Create a minimal request to '/'
    $request = Illuminate\Http\Request::create('/', 'GET');

    // Handle and capture the response without sending to browser
    $response = $kernel->handle($request);

    // Report basic success info (status code only)
    out('boot', 'OK');
    out('response_status', (string)$response->getStatusCode());
    out('elapsed_ms', (string)round((microtime(true)-$start)*1000));

    // Terminate kernel cleanly
    $kernel->terminate($request, $response);
} catch (Throwable $e) {
    // Sanitize message to avoid leaking sensitive paths
    $msg = $e->getMessage();
    $file = $e->getFile();
    $line = $e->getLine();

    out('boot', 'FAIL');
    out('exception', get_class($e));
    out('message', $msg);
    out('file', $file);
    out('line', (string)$line);

    // Print top 8 frames
    $trace = $e->getTrace();
    $max = min(8, count($trace));
    for ($i=0; $i<$max; $i++) {
        $t = $trace[$i];
        $loc = ($t['file'] ?? '[internal]').':'.($t['line'] ?? '?');
        $fn = ($t['class'] ?? '').($t['type'] ?? '').($t['function'] ?? '');
        echo 'trace['.$i.']='. $loc .' -> '. $fn ."\n";
    }
}

echo "\nNotes:\n- This file executes Laravel boot to reveal the first exception.\n- Remove public/boot_probe.php after debugging.\n";
