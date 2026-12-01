<?php
declare(strict_types=1);

// Load optional .env file if present
$envPath = __DIR__ . '/.env';
if (file_exists($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$k, $v] = explode('=', $line, 2);
        $_ENV[trim($k)] = trim(trim($v), "\"'");
    }
}

define('APP_TITLE', $_ENV['APP_TITLE'] ?? "Hafiz's Winteo Peace Photocard Wishlist");
define('STORAGE_DIR', __DIR__ . '/storage');
define('CARDS_DIR', STORAGE_DIR . '/cards');
define('PRICES_DIR', STORAGE_DIR . '/prices');
define('DB_PATH', STORAGE_DIR . '/database.sqlite');
define('DEFAULT_ADMIN_PIN', $_ENV['ADMIN_PIN'] ?? '1234');
$envCurrency = trim((string) ($_ENV['CURRENCY_SYMBOL'] ?? ''));
define('APP_CURRENCY', $envCurrency !== '' ? $envCurrency : 'RM');

// Ensure storage directories exist
if (!is_dir(STORAGE_DIR)) {
    mkdir(STORAGE_DIR, 0775, true);
}
if (!is_dir(CARDS_DIR)) {
    mkdir(CARDS_DIR, 0775, true);
}
if (!is_dir(PRICES_DIR)) {
    mkdir(PRICES_DIR, 0775, true);
}
