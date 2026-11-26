<?php

// Ensure writable /tmp directories exist on Vercel's read-only serverless filesystem
$tmpDirs = [
    '/tmp/bootstrap/cache',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/views',
    '/tmp/storage/logs',
];

foreach ($tmpDirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

// Forward all requests to Laravel's standard front controller
require __DIR__ . '/../public/index.php';

