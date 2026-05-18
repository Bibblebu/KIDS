<?php
require_once __DIR__ . '/../functions.php';

// Глобальный Rate Limiter — защита всех публичных страниц от DoS
// (Страницы /login.php, /register.php, /admin/ имеют свои отдельные вызовы)
$_rl_endpoint = str_replace([SITE_URL, '/Kids'], '', $_SERVER['REQUEST_URI'] ?? 'global');
$_rl_endpoint = strtok(trim($_rl_endpoint, '/'), '?') ?: 'global';
// Пропускаем страницы, у которых свой лимит
if (!in_array($_rl_endpoint, ['login.php', 'register.php'])) {
    checkRateLimit('global');
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?> - Подготовка к школе</title>
    <!-- Шрифты -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600&family=Newsreader:opsz,wght@6..72,400;500;600&display=swap" rel="stylesheet">
    <!-- Иконки Material -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- Стили -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/pages.css">
    <?php if (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false): ?>
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">
    <?php endif; ?>
</head>
<body>

<?php $is_admin_panel = strpos($_SERVER['REQUEST_URI'], '/admin/') !== false; ?>
<?php if (!$is_admin_panel): ?>
<header class="header">
    <div class="container">
        <a href="<?= SITE_URL ?>" class="logo">МАДОУ №128</a>
        
        <nav class="nav">
            <a href="<?= SITE_URL ?>/about.php">О нас</a>
            <a href="<?= SITE_URL ?>/advantages.php">Преимущества</a>
            <a href="<?= SITE_URL ?>/programs.php">Программы</a>
            <a href="<?= SITE_URL ?>/schedule.php">Расписание</a>
        </nav>

        <div class="user-menu">
            <?php if (isLoggedIn()): ?>
                <a href="<?= SITE_URL ?>/cabinet/index.php" class="btn btn-primary" style="display: flex; align-items: center; gap: 5px;"><span class="material-icons" style="font-size: 18px;">account_circle</span>Кабинет</a>
            <?php else: ?>
                <a href="<?= SITE_URL ?>/login.php" class="btn btn-blue" style="display: flex; align-items: center; gap: 5px;"><span class="material-icons" style="font-size: 18px;">login</span>Вход</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<?php endif; ?>


<main class="page-transition">
