<?php
require_once __DIR__ . '/functions.php';
unset($_SESSION['user_id']);
header('Location: ' . SITE_URL . '/index.php');
exit;
