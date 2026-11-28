<?php

/**
 * Router script for PHP's built-in development server:
 *   php -S localhost:8000 router.php
 */
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$file = __DIR__ . $path;

if ($path !== '/' && str_starts_with($path, '/public/') && is_file($file)) {
    return false;
}

require __DIR__ . '/index.php';
