<?php
// Эта страница включается из rate_limiter.php — $retryAfter уже определён
$retryAfter = $retryAfter ?? 60;
$minutes = ceil($retryAfter / 60);
$retryText = $retryAfter < 60 ? "$retryAfter секунд" : "~$minutes мин.";
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>429 — Слишком много запросов | МАДОУ №128</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&family=Newsreader:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary:   #6B5C3E;
            --primary-d: #52462e;
            --accent:    #E6D5A7;
            --bg:        #F9F7E8;
            --red:       #c0392b;
            --red-light: #fde8e6;
        }

        body {
            font-family: 'Lexend', sans-serif;
            background: var(--bg);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }

        /* Фоновые декоративные круги */
        body::before {
            content: '';
            position: fixed;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(107,92,62,.07) 0%, transparent 70%);
            top: -200px; left: -200px;
            border-radius: 50%;
            pointer-events: none;
        }
        body::after {
            content: '';
            position: fixed;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(192,57,43,.05) 0%, transparent 70%);
            bottom: -150px; right: -150px;
            border-radius: 50%;
            pointer-events: none;
        }

        .card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,.08), 0 4px 12px rgba(0,0,0,.04);
            padding: 56px 48px;
            max-width: 520px;
            width: 100%;
            text-align: center;
            position: relative;
            z-index: 1;
            border-top: 5px solid var(--red);
            animation: slideUp .5s ease;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .shield-icon {
            width: 90px; height: 90px;
            background: var(--red-light);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 28px;
            font-size: 42px;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(192,57,43,.15); }
            50%       { transform: scale(1.05); box-shadow: 0 0 0 12px rgba(192,57,43,0); }
        }

        .code {
            font-size: 80px;
            font-weight: 700;
            font-family: 'Newsreader', serif;
            color: var(--red);
            line-height: 1;
            margin-bottom: 8px;
            letter-spacing: -2px;
        }

        .title {
            font-size: 22px;
            font-weight: 600;
            color: #222;
            margin-bottom: 14px;
        }

        .desc {
            font-size: 15px;
            color: #666;
            line-height: 1.7;
            margin-bottom: 32px;
        }

        .timer-wrap {
            background: var(--red-light);
            border-radius: 12px;
            padding: 18px 24px;
            margin-bottom: 32px;
            border: 1px solid rgba(192,57,43,.15);
        }

        .timer-label {
            font-size: 13px;
            color: var(--red);
            font-weight: 500;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: .8px;
        }

        .timer {
            font-size: 36px;
            font-weight: 700;
            color: var(--red);
            font-variant-numeric: tabular-nums;
            letter-spacing: 2px;
        }

        .info-row {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f8f8f6;
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 12px;
            text-align: left;
        }

        .info-row .icon { font-size: 20px; }
        .info-row .text { font-size: 13px; color: #555; line-height: 1.5; }
        .info-row .text strong { color: #333; }

        .btn-home {
            display: inline-block;
            margin-top: 24px;
            background: var(--primary);
            color: #fff;
            text-decoration: none;
            padding: 14px 32px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 15px;
            transition: background .2s, transform .15s;
        }
        .btn-home:hover {
            background: var(--primary-d);
            transform: translateY(-1px);
        }

        .logo {
            font-family: 'Newsreader', serif;
            color: var(--primary);
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 32px;
            opacity: .7;
        }
    </style>
</head>
<body>

<div class="logo">МАДОУ №128</div>

<div class="card">
    <div class="shield-icon">🛡️</div>

    <div class="code">429</div>
    <h1 class="title">Слишком много запросов</h1>
    <p class="desc">
        Система защиты обнаружила необычно высокую активность с вашего IP-адреса.<br>
        Доступ временно ограничен.
    </p>

    <div class="timer-wrap">
        <div class="timer-label">⏱ Повторите через</div>
        <div class="timer" id="countdown">00:<?= str_pad($retryAfter, 2, '0', STR_PAD_LEFT) ?></div>
    </div>

    <div class="info-row">
        <span class="icon">🔒</span>
        <div class="text"><strong>Защита от DoS/DDoS:</strong> лимит запросов с одного IP превышен.</div>
    </div>
    <div class="info-row">
        <span class="icon">🕒</span>
        <div class="text"><strong>Ваш IP:</strong> <?= htmlspecialchars($_SERVER['REMOTE_ADDR'] ?? '—') ?> заблокирован на <?= htmlspecialchars($retryText) ?>.</div>
    </div>

    <p style="margin-top:24px; font-size:13px; color:#aaa;">Страница обновится автоматически...</p>
</div>

<script>
    let seconds = <?= (int)$retryAfter ?>;
    const el = document.getElementById('countdown');

    function fmt(s) {
        const m = Math.floor(s / 60);
        const sec = s % 60;
        return (m > 0 ? String(m).padStart(2,'0') + ':' : '00:') + String(sec).padStart(2,'0');
    }

    const interval = setInterval(() => {
        seconds--;
        if (seconds <= 0) {
            clearInterval(interval);
            el.textContent = '00:00';
            // Принудительный переход без кеша
            window.location.href = window.location.href.split('?')[0] + '?_r=' + Date.now();
        } else {
            el.textContent = fmt(seconds);
        }
    }, 1000);
</script>
</body>
</html>
