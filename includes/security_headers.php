<?php
// =============================================
// Security Headers — HTTP заголовки безопасности
// Подключается ПЕРВЫМ в config.php
// =============================================

// Запрет встраивания сайта в <iframe> (защита от кликджекинга)
header('X-Frame-Options: SAMEORIGIN');

// Запрет автоопределения MIME-типа браузером
header('X-Content-Type-Options: nosniff');

// Политика реферера
header('Referrer-Policy: strict-origin-when-cross-origin');

// Запрет XSS через IE (устаревший, но полезен)
header('X-XSS-Protection: 1; mode=block');

// Политика безопасности контента (CSP)
// Разрешаем только наш домен, Google Fonts и Material Icons
$csp = implode('; ', [
    "default-src 'self'",
    "script-src 'self' 'unsafe-inline'",           // inline JS нужен нашим скриптам
    "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
    "font-src 'self' https://fonts.gstatic.com",
    "img-src 'self' data: blob:",
    "connect-src 'self'",
    "frame-ancestors 'self'",
    "form-action 'self'",
]);
header("Content-Security-Policy: $csp");

// Скрываем имя веб-сервера
header_remove('X-Powered-By');
header_remove('Server');
