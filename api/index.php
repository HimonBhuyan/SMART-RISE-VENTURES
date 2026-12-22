<?php

// Ensure writable /tmp directories for Vercel's read-only serverless filesystem.
foreach (['/tmp/views', '/tmp/cache', '/tmp/sessions'] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

if (getenv('VERCEL') && (getenv('DB_CONNECTION') ?: 'sqlite') === 'sqlite') {
    $tmpDb = '/tmp/database.sqlite';
    if (! file_exists($tmpDb)) {
        @touch($tmpDb);
    }
    putenv("DB_DATABASE={$tmpDb}");
    $_ENV['DB_DATABASE'] = $tmpDb;
    $_SERVER['DB_DATABASE'] = $tmpDb;
}

require __DIR__ . '/../public/index.php';
