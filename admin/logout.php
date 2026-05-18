<?php
require_once __DIR__ . '/../functions.php';
unset($_SESSION['admin_id']);
unset($_SESSION['admin_access_token']);
header('Location: ' . SITE_URL . '/admin/login.php?access=' . ADMIN_SECRET_TOKEN);
exit;
