<?php
require_once __DIR__ . '/../functions.php';

// -------------------------------------------------------
// Шаг 1: Rate Limit для страницы логина
// -------------------------------------------------------
checkRateLimit('admin_login');

// -------------------------------------------------------
// Шаг 2: Секретный токен доступа к админ-панели
// Без ?access=madou128 — страница недоступна
// -------------------------------------------------------
$token = $_GET['access'] ?? $_SESSION['admin_access_token'] ?? '';
if ($token !== ADMIN_SECRET_TOKEN) {
    http_response_code(404);
    ?><!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>404</title>
    <style>body{font-family:sans-serif;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;background:#F9F7E8;}
    .box{text-align:center;} h1{font-size:80px;color:#ccc;margin:0;} p{color:#888;}</style></head>
    <body><div class="box"><h1>404</h1><p>Страница не найдена.</p></div></body></html>
    <?php
    exit;
}
// Сохраняем токен в сессии (чтобы после POST-а не терять доступ)
$_SESSION['admin_access_token'] = $token;

// -------------------------------------------------------
// Шаг 3: Если уже залогинен — редирект в панель
// -------------------------------------------------------
if (isAdmin()) {
    header('Location: ' . SITE_URL . '/admin/index.php');
    exit;
}

// -------------------------------------------------------
// Шаг 4: Проверка статуса брутфорс-защиты
// -------------------------------------------------------
$guard    = getLoginGuardStatus('admin_login');
$error    = '';
$captchaQ = ''; // вопрос CAPTCHA

if ($guard['blocked']) {
    $error = "Слишком много неудачных попыток. Доступ заблокирован на 30 минут.";
}

// Генерируем CAPTCHA, если нужна
if (!$guard['blocked'] && $guard['show_captcha']) {
    $captchaQ = generateMathCaptcha();
}

// -------------------------------------------------------
// Шаг 5: Обработка формы
// -------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$guard['blocked']) {

    // Honeypot: если скрытое поле заполнено — это бот
    if (!empty($_POST['website'])) {
        // Тихо игнорируем, делаем вид что всё хорошо
        sleep(2);
        $error = 'Неверный логин или пароль.';
    } else {

        $email    = trim($_POST['email']    ?? '');
        $password = $_POST['password']      ?? '';

        // Проверяем CAPTCHA если она требуется
        $captchaOk = true;
        if ($guard['show_captcha']) {
            $captchaOk = verifyCaptcha($_POST['captcha_answer'] ?? '');
            if (!$captchaOk) {
                $error = 'Неверный ответ на контрольный вопрос.';
                // Генерируем новую CAPTCHA для следующей попытки
                $captchaQ = generateMathCaptcha();
            }
        }

        if ($captchaOk && $email && $password) {
            $stmt = db()->prepare('SELECT id, password FROM admins WHERE email = ?');
            $stmt->execute([$email]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                // Успех — фиксируем, очищаем попытки, устанавливаем сессию
                recordLoginAttempt($guard['ip'], 'admin_login', true);
                clearLoginAttempts($guard['ip'], 'admin_login');

                $_SESSION['admin_id'] = $admin['id'];
                unset($_SESSION['admin_access_token']);

                header('Location: ' . SITE_URL . '/admin/index.php');
                exit;
            } else {
                // Неудача — записываем попытку
                recordLoginAttempt($guard['ip'], 'admin_login', false);
                $error = 'Неверный логин или пароль.';

                // Обновляем статус guard
                $guard = getLoginGuardStatus('admin_login');
                if ($guard['blocked']) {
                    $error = "Слишком много неудачных попыток. Доступ заблокирован на 30 минут.";
                } elseif ($guard['show_captcha'] && !$captchaQ) {
                    $captchaQ = generateMathCaptcha();
                }
            }
        } elseif ($captchaOk) {
            $error = 'Пожалуйста, заполните все поля.';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в панель управления</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body {
            font-family: 'Lexend', sans-serif;
            background-color: #F9F7E8;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }
        .admin-login-card {
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 420px;
            border-top: 4px solid #6B5C3E;
        }
        .admin-title {
            margin-top: 0;
            color: #6B5C3E;
            text-align: center;
            font-size: 24px;
            margin-bottom: 30px;
            font-family: 'Newsreader', serif;
        }
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; margin-bottom: 8px; font-weight: 500; color: #333; font-size: 14px; }
        .form-control {
            width: 100%;
            padding: 12px 12px 12px 40px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-family: inherit;
        }
        .form-control:focus { border-color: #6B5C3E; outline: none; }
        .btn-primary {
            background-color: #6B5C3E;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            font-family: inherit;
            font-weight: 500;
            transition: background .2s;
        }
        .btn-primary:hover { background-color: #52462e; }
        .btn-primary:disabled { background-color: #aaa; cursor: not-allowed; }
        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            padding: 10px 14px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-warn {
            background-color: #fef9c3;
            color: #854d0e;
            padding: 10px 14px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .icon-wrapper { position: relative; }
        .icon-wrapper .material-icons { position: absolute; left: 10px; top: 12px; color: #aaa; font-size: 20px; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #6B5C3E; text-decoration: none; font-size: 14px; }
        .back-link:hover { text-decoration: underline; }
        /* CAPTCHA блок */
        .captcha-block {
            background: #f0f4ff;
            border: 1px solid #c7d2fe;
            border-radius: 6px;
            padding: 14px 16px;
            margin-bottom: 20px;
        }
        .captcha-block label { font-size: 14px; color: #3730a3; font-weight: 500; display: block; margin-bottom: 8px; }
        .captcha-block input {
            width: 100%; padding: 10px 12px; border: 1px solid #c7d2fe; border-radius: 4px;
            box-sizing: border-box; font-family: inherit; font-size: 16px; text-align: center;
        }
        /* Скрытое honeypot поле */
        .hp-field { position: absolute; left: -9999px; opacity: 0; pointer-events: none; tabindex: -1; }
        .attempts-info { font-size: 12px; color: #999; text-align: right; margin-top: -12px; margin-bottom: 16px; }
    </style>
</head>
<body>

<div class="admin-login-card">
    <h2 class="admin-title">🔐 Панель управления</h2>

    <?php if ($error): ?>
        <div class="alert-error"><?= h($error) ?></div>
    <?php endif; ?>

    <?php if ($guard['failures'] > 0 && !$guard['blocked']): ?>
        <div class="alert-warn">
            ⚠️ Неудачных попыток: <strong><?= $guard['failures'] ?></strong>.
            После 10 — блокировка на 30 мин.
        </div>
    <?php endif; ?>

    <?php if (!$guard['blocked']): ?>
    <form method="post" action="">

        <!-- Honeypot: боты заполняют, люди не видят -->
        <div class="hp-field" aria-hidden="true">
            <label>Оставьте это поле пустым</label>
            <input type="text" name="website" value="" autocomplete="off" tabindex="-1">
        </div>

        <div class="form-group">
            <label class="form-label">Email администратора</label>
            <div class="icon-wrapper">
                <span class="material-icons">admin_panel_settings</span>
                <input type="email" name="email" class="form-control" placeholder="Введите email" required
                       id="admin_email" autocomplete="username">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Пароль</label>
            <div class="icon-wrapper">
                <span class="material-icons">lock</span>
                <input type="password" name="password" class="form-control" placeholder="Введите пароль" required
                       id="admin_password" autocomplete="current-password">
            </div>
        </div>

        <?php if ($captchaQ): ?>
        <div class="captcha-block">
            <label>🧮 Контрольный вопрос: <?= h($captchaQ) ?></label>
            <input type="number" name="captcha_answer" id="captcha_answer"
                   placeholder="Ваш ответ" required autocomplete="off">
        </div>
        <?php endif; ?>

        <button type="submit" class="btn-primary" id="login_btn">Войти</button>

        <a href="<?= SITE_URL ?>/login.php" class="back-link">← Вернуться на сайт</a>
    </form>
    <?php else: ?>
        <p style="text-align:center; color:#888; font-size:14px;">
            Вернитесь через 30 минут и попробуйте снова.
        </p>
        <a href="<?= SITE_URL ?>/index.php" class="back-link">← На главную</a>
    <?php endif; ?>
</div>

</body>
</html>
