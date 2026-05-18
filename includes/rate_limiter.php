<?php
// =============================================
// Rate Limiter — защита от DoS/DDoS
// =============================================

function getRealIp(): string {
    $candidates = [
        'HTTP_CF_CONNECTING_IP',
        'HTTP_X_FORWARDED_FOR',
        'HTTP_X_REAL_IP',
        'REMOTE_ADDR',
    ];
    foreach ($candidates as $key) {
        if (!empty($_SERVER[$key])) {
            $ip = trim(explode(',', $_SERVER[$key])[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) {
                return $ip;
            }
        }
    }
    return '0.0.0.0';
}

function checkRateLimit(string $endpoint = 'global'): void {
    if (!defined('RATE_LIMIT_MAX')) return;

    $ip  = getRealIp();
    $pdo = db();
    $now = time();

    $stmt = $pdo->prepare(
        'SELECT hits, UNIX_TIMESTAMP(window_start) AS ws, UNIX_TIMESTAMP(blocked_until) AS bu
         FROM rate_limits WHERE ip = ? AND endpoint = ?'
    );
    $stmt->execute([$ip, $endpoint]);
    $row = $stmt->fetch();

    // ── Запись существует ──────────────────────────────────────────────
    if ($row) {

        // 1. Есть активная блокировка?
        if ($row['bu'] !== null && (int)$row['bu'] > $now) {
            $remaining = (int)$row['bu'] - $now;
            _sendRateLimitPage($remaining);
            // exit внутри
        }

        // 2. Блокировка истекла (или её не было) → сбрасываем запись
        //    если вышли за пределы окна
        $windowAge = $now - (int)$row['ws'];
        if ($windowAge >= RATE_LIMIT_WINDOW) {
            // Новое окно — просто обнуляем счётчик и разрешаем запрос
            $pdo->prepare(
                'UPDATE rate_limits
                 SET hits = 1, window_start = NOW(), blocked_until = NULL
                 WHERE ip = ? AND endpoint = ?'
            )->execute([$ip, $endpoint]);
            return; // ← разрешаем
        }

        // 3. Всё ещё в пределах окна — инкремент
        $newHits = (int)$row['hits'] + 1;

        if ($newHits > RATE_LIMIT_MAX) {
            $until = date('Y-m-d H:i:s', $now + RATE_LIMIT_BLOCK_DURATION);
            $pdo->prepare(
                'UPDATE rate_limits
                 SET hits = ?, blocked_until = ?
                 WHERE ip = ? AND endpoint = ?'
            )->execute([$newHits, $until, $ip, $endpoint]);
            _sendRateLimitPage(RATE_LIMIT_BLOCK_DURATION);
            // exit внутри
        }

        $pdo->prepare(
            'UPDATE rate_limits SET hits = ? WHERE ip = ? AND endpoint = ?'
        )->execute([$newHits, $ip, $endpoint]);

    // ── Первый запрос с этого IP ───────────────────────────────────────
    } else {
        $pdo->prepare(
            'INSERT INTO rate_limits (ip, endpoint, hits, window_start)
             VALUES (?, ?, 1, NOW())'
        )->execute([$ip, $endpoint]);
    }
}

function _sendRateLimitPage(int $retryAfter): void {
    http_response_code(429);
    header("Retry-After: $retryAfter");
    header('Content-Type: text/html; charset=utf-8');
    include __DIR__ . '/../errors/429.php';
    exit;
}

function resetRateLimit(string $ip, string $endpoint = 'global'): void {
    db()->prepare(
        'DELETE FROM rate_limits WHERE ip = ? AND endpoint = ?'
    )->execute([$ip, $endpoint]);
}
