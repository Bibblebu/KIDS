<?php
require_once __DIR__ . '/functions.php';

if (isLoggedIn()) {
    header('Location: ' . SITE_URL . '/cabinet/index.php');
    exit;
}

// Rate Limiting
checkRateLimit('login');

// Защита от брутфорса
$guard    = getLoginGuardStatus('user_login');
$error    = '';
$captchaQ = '';

if ($guard['blocked']) {
    $error = 'Слишком много неудачных попыток. Повторите позже.';
}

if (!$guard['blocked'] && $guard['show_captcha']) {
    $captchaQ = generateMathCaptcha();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$guard['blocked']) {

    // Honeypot
    if (!empty($_POST['website'])) {
        sleep(1);
        $error = 'Неверный логин или пароль.';
    } else {

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // CAPTCHA
    $captchaOk = true;
    if ($guard['show_captcha']) {
        $captchaOk = verifyCaptcha($_POST['captcha_answer'] ?? '');
        if (!$captchaOk) {
            $error = 'Неверный ответ на контрольный вопрос.';
            $captchaQ = generateMathCaptcha();
        }
    }

    if ($captchaOk && $email && $password) {
        $stmt = db()->prepare('SELECT id, password FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            recordLoginAttempt($guard['ip'], 'user_login', true);
            clearLoginAttempts($guard['ip'], 'user_login');
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = 'parent';
            header('Location: ' . SITE_URL . '/cabinet/index.php');
            exit;
        } else {
            recordLoginAttempt($guard['ip'], 'user_login', false);
            $error = 'Неверный логин или пароль.';
            $guard = getLoginGuardStatus('user_login');
            if ($guard['show_captcha'] && !$captchaQ) $captchaQ = generateMathCaptcha();
        }
    } elseif ($captchaOk) {
        $error = 'Пожалуйста, заполните все поля.';
    }

    } // end honeypot else
}

require __DIR__ . '/includes/header.php';
?>

<div class="container auth-wrapper">
    <div class="card auth-card" style="background-color: #faf9f5; padding: 50px;">
        <h2 class="auth-title" style="font-family: var(--font-heading);">Вход</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?= h($error) ?></div>
        <?php endif; ?>
        
        <?php if ($msg = flash('success')): ?>
            <div class="alert alert-success"><?= h($msg) ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <!-- Honeypot: боты заполняют, люди не видят -->
            <div style="position:absolute;left:-9999px;opacity:0;pointer-events:none;" aria-hidden="true">
                <input type="text" name="website" value="" autocomplete="off" tabindex="-1">
            </div>

            <div class="form-group">
                <label class="form-label">Логин (Email)</label>
                <div style="position: relative;">
                    <span class="material-icons" style="position: absolute; left: 15px; top: 12px; color: #aaa;">person</span>
                    <input type="email" name="email" class="form-control" placeholder="Введите email" style="padding-left: 45px;" required autocomplete="username">
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Пароль</label>
                <div style="position: relative;">
                    <span class="material-icons" style="position: absolute; left: 15px; top: 12px; color: #aaa;">lock</span>
                    <input type="password" name="password" class="form-control" placeholder="Введите пароль" style="padding-left: 45px;" required autocomplete="current-password">
                </div>
            </div>

            <?php if ($captchaQ): ?>
            <div style="background:#f0f4ff;border:1px solid #c7d2fe;border-radius:6px;padding:14px 16px;margin-bottom:20px;">
                <label style="font-size:14px;color:#3730a3;font-weight:500;display:block;margin-bottom:8px;">
                    🧲 Контрольный вопрос: <?= h($captchaQ) ?>
                </label>
                <input type="number" name="captcha_answer" placeholder="Ваш ответ"
                       style="width:100%;padding:10px;border:1px solid #c7d2fe;border-radius:4px;box-sizing:border-box;font-size:16px;text-align:center;"
                       required autocomplete="off">
            </div>
            <?php endif; ?>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px; background-color: #725e68;">Войти</button>
            
            <div style="text-align: center; margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px;">
                <p style="font-size: 13px; color: #666; margin-top: 10px;">Для получения доступа к личному кабинету обратитесь к администрации детского сада.</p>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
