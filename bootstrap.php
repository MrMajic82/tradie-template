<?php
// REPO PATH: bootstrap.php   (server path: ~/sites/NAME/public/bootstrap.php)
//
// Shared start-up: loads the business details and the server-only config
// (~/sites/NAME/site-config.php, one level ABOVE the web folder).

declare(strict_types=1);

session_start();

$CONTENT = require __DIR__ . '/content.php';

$CONFIG_FILE = dirname(__DIR__) . '/site-config.php';
$CONFIG = is_file($CONFIG_FILE) ? (require $CONFIG_FILE) : [
    'db_host' => 'localhost', 'db_name' => '', 'db_user' => '', 'db_pass' => '',
    'mail_from' => 'noreply@localhost', 'noindex' => true,
];

if (!empty($CONFIG['noindex'])) {
    header('X-Robots-Tag: noindex, nofollow');
}

function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// Cut text to a maximum length (works even if the server has no mbstring).
function clip(string $s, int $max): string {
    return function_exists('mb_substr') ? mb_substr($s, 0, $max) : substr($s, 0, $max);
}

// Writes the real reason for a failure to ~/sites/NAME/errors.log
// (one level ABOVE the web folder, so it can never be downloaded).
function log_problem(string $what): void {
    @file_put_contents(dirname(__DIR__) . '/errors.log', date('Y-m-d H:i:s') . '  ' . $what . "\n", FILE_APPEND);
}

function db(): ?PDO {
    global $CONFIG;
    if ($CONFIG['db_name'] === '') return null;
    static $pdo = null;
    if ($pdo) return $pdo;
    try {
        $pdo = new PDO(
            "mysql:host={$CONFIG['db_host']};dbname={$CONFIG['db_name']};charset=utf8mb4",
            $CONFIG['db_user'], $CONFIG['db_pass'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $pdo->exec('CREATE TABLE IF NOT EXISTS quote_requests (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            created_at DATETIME NOT NULL,
            name VARCHAR(120) NOT NULL,
            phone VARCHAR(40) NOT NULL,
            email VARCHAR(160) NOT NULL DEFAULT "",
            suburb VARCHAR(80) NOT NULL DEFAULT "",
            job_type VARCHAR(80) NOT NULL DEFAULT "",
            message TEXT NOT NULL
        ) CHARACTER SET utf8mb4');
        return $pdo;
    } catch (Throwable $e) {
        log_problem('database: ' . $e->getMessage());
        return null;
    }
}
