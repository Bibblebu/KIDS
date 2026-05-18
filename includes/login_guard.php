<?php
// =============================================
// Login Guard — защита от брутфорса
// Математическая CAPTCHA без внешних сервисов.
// =============================================

/**
 * Считает количество неудачных попыток входа за последние LOGIN_BLOCK_DURATION секунд.
 */
function countLoginFailures(string $ip, string $endpoint): int {
    $since = date('Y-m-d H:i:s', time() - LOGIN_BLOCK_DURATION);
    $stmt  = db()->prepare(
        'SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND endpoint = ? AND success = 0 AND attempted_at > ?'
    );
    $stmt->execute([$ip, $endpoint, $since]);
    return (int)$stmt->fetchColumn();
}

/**
 * Записывает попытку входа.
 */
function recordLoginAttempt(string $ip, string $endpoint, bool $success): void {
    db()->prepare(
        'INSERT INTO login_attempts (ip, endpoint, success) VALUES (?, ?, ?)'
    )->execute([$ip, $endpoint, $success ? 1 : 0]);
}

/**
 * Возвращает статус защиты для текущего запроса.
 * @return array ['blocked' => bool, 'show_captcha' => bool, 'failures' => int]
 */
function getLoginGuardStatus(string $endpoint): array {
    $ip       = getRealIp();
    $failures = countLoginFailures($ip, $endpoint);

    return [
        'ip'           => $ip,
        'failures'     => $failures,
        'blocked'      => $failures >= LOGIN_MAX_ATTEMPTS,
        'show_captcha' => $failures >= LOGIN_CAPTCHA_THRESHOLD,
    ];
}

/**
 * Генерирует новую математическую CAPTCHA, сохраняет ответ в сессии.
 * @return string Текст вопроса, например «Сколько будет 4 + 7?»
 */
function generateMathCaptcha(): string {
    $a = random_int(1, 12);
    $b = random_int(1, 12);
    $_SESSION['captcha_answer'] = $a + $b;
    $_SESSION['captcha_time']   = time();
    return "Сколько будет $a + $b?";
}

/**
 * Проверяет введённый ответ на CAPTCHA.
 * CAPTCHA действительна 10 минут.
 */
function verifyCaptcha(string $userAnswer): bool {
    $expected  = $_SESSION['captcha_answer'] ?? null;
    $timestamp = $_SESSION['captcha_time']   ?? 0;

    // Очищаем независимо от результата (одноразовая)
    unset($_SESSION['captcha_answer'], $_SESSION['captcha_time']);

    if ($expected === null) return false;
    if ((time() - $timestamp) > 600) return false; // 10 мин. истекло
    return (int)trim($userAnswer) === (int)$expected;
}

/**
 * Очищает историю попыток для IP (вызывается после успешного входа).
 */
function clearLoginAttempts(string $ip, string $endpoint): void {
    db()->prepare(
        'DELETE FROM login_attempts WHERE ip = ? AND endpoint = ?'
    )->execute([$ip, $endpoint]);
}
