<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 *
 * @package  Laravel
 * @author   Taylor Otwell <taylor@laravel.com>
 */

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);

// This file allows us to emulate Apache's "mod_rewrite" functionality from the
// built-in PHP web server. This provides a convenient way to test a Laravel
// application without having installed a "real" web server software here.
$publicPath = __DIR__.'/public';
$rootPath = __DIR__;

if ($uri !== '/') {
    // Serve static files from the public folder if it exists there
    if (file_exists($publicPath.$uri)) {
        return false;
    }

    // Or serve static files from the project root (some deployments move index.php to root)
    if (file_exists($rootPath.$uri)) {
        return false;
    }
}

// Prefer public/index.php when available, otherwise fall back to root index.php
if (file_exists($publicPath.'/index.php')) {
    require_once $publicPath.'/index.php';
} else {
    require_once $rootPath.'/index.php';
}
