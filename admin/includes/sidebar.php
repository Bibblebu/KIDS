<?php
// Определяем текущую страницу для подсветки активного пункта меню
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar" id="adminSidebar">
    <h3 style="margin-bottom: 20px; font-family: var(--font-heading); color: var(--btn-primary-bg);">Админ-панель</h3>
    <nav class="sidebar-menu">
        <a href="<?= SITE_URL ?>/admin/index.php" <?= $currentPage === 'index.php' ? 'class="active"' : '' ?>>
            <span class="material-icons">dashboard</span> Программы
        </a>
        <a href="<?= SITE_URL ?>/admin/children.php" <?= $currentPage === 'children.php' ? 'class="active"' : '' ?>>
            <span class="material-icons">face</span> Дети и группы
        </a>
        <a href="<?= SITE_URL ?>/admin/schedule.php" <?= $currentPage === 'schedule.php' ? 'class="active"' : '' ?>>
            <span class="material-icons">event</span> Расписание групп
        </a>
        <a href="<?= SITE_URL ?>/admin/parents.php" <?= $currentPage === 'parents.php' ? 'class="active"' : '' ?>>
            <span class="material-icons">people</span> Родители и аккаунты
        </a>
        <a href="<?= SITE_URL ?>/admin/absences.php" <?= $currentPage === 'absences.php' ? 'class="active"' : '' ?>>
            <span class="material-icons">sick</span> Болезни (Отсутствия)
        </a>
        <hr style="border:0; border-top: 1px solid #eee; margin: 15px 0;">
        <a href="<?= SITE_URL ?>/"><span class="material-icons">public</span> На сайт</a>
        <a href="<?= SITE_URL ?>/admin/logout.php" style="color: #d32f2f; margin-top: 5px;">
            <span class="material-icons">logout</span> Выйти
        </a>
    </nav>
</aside>
