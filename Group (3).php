<?php
/**
 * config/db.php — PHP 8.0+
 * Подключение к БД через PDO, singleton.
 *
 * FIX: Чувствительные данные читаются из .env (не хранятся в коде).
 * Скопируйте .env.example в .env и заполните реальными значениями.
 */

declare(strict_types=1);

// Простая загрузка .env без внешних зависимостей
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) continue;
        [$key, $val] = explode('=', $line, 2);
        $_ENV[trim($key)] = trim($val);
    }
}

define('DB_HOST',    $_ENV['DB_HOST']    ?? 'localhost');
define('DB_NAME',    $_ENV['DB_NAME']    ?? 'codelearn');
define('DB_USER',    $_ENV['DB_USER']    ?? 'root');
define('DB_PASS',    $_ENV['DB_PASS']    ?? '');
define('DB_CHARSET', 'utf8mb4');

// ── Базовый URL проекта ────────────────────────────────────────────────────
// Если проект лежит в подпапке (например http://localhost/codelearn/),
// укажите '/codelearn' (без слэша в конце).
// Если в корне домена — оставьте пустым ''.
define('BASE_URL', $_ENV['BASE_URL'] ?? '');

function getDB(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            DB_HOST, DB_NAME, DB_CHARSET
        );

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            error_log('DB connection failed: ' . $e->getMessage());
            die('Ошибка подключения к базе данных. Попробуйте позже.');
        }
    }

    return $pdo;
}
