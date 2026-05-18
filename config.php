<?php
require_once __DIR__ . '/includes/security_headers.php';
// =============================================
// Конфигурация базы данных
// =============================================

define('DB_HOST',     'localhost');
define('DB_NAME',     'madou128');
define('DB_USER',     'root');
define('DB_PASS',     '');
define('DB_CHARSET',  'utf8mb4');

define('SITE_NAME',   'МАДОУ №128');
define('SITE_URL',    'http://localhost/Kids');

// =============================================
// Параметры Rate Limiter (DoS/DDoS защита)
// =============================================
// Максимум запросов за одно окно
define('RATE_LIMIT_MAX',            15);
// Длина окна в секундах (5 сек — для демонстрации)
define('RATE_LIMIT_WINDOW',         5);
// Блокировка при превышении (10 сек — для демонстрации)
define('RATE_LIMIT_BLOCK_DURATION', 10);

// Более мягкий лимит для страниц логина
define('LOGIN_RATE_MAX',            10);
define('LOGIN_RATE_WINDOW',         60);

// =============================================
// Параметры защиты от брутфорса
// =============================================
// Порог для показа CAPTCHA (кол-во неудачных попыток)
define('LOGIN_CAPTCHA_THRESHOLD',   3);
// Полная блокировка после N неудач
define('LOGIN_MAX_ATTEMPTS',        10);
// Окно блокировки (секунды)
define('LOGIN_BLOCK_DURATION',      1800);

// =============================================
// Секретный токен доступа в админ-панель
// URL: /admin/login.php?access=madou128
// =============================================
define('ADMIN_SECRET_TOKEN', 'madou128');

// Подключение к БД (PDO)
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die(json_encode(['error' => 'Ошибка подключения к базе данных.']));
        }
    }
    return $pdo;
}

// Запуск сессии
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
