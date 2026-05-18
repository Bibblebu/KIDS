<?php
require_once __DIR__ . '/functions.php';

if (isLoggedIn()) {
    header('Location: ' . SITE_URL . '/cabinet/index.php');
    exit;
}

// Rate Limiting
checkRateLimit('register');

$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Honeypot: если бот заполнил скрытое поле — тихо отклоняем
    if (!empty($_POST['website'])) {
        sleep(1);
        // Делаем вид что всё прошло (не говорим боту о проблеме)
        $error = '';
        require __DIR__ . '/includes/header.php';
        echo '<div class="container" style="padding:80px 0;text-align:center;"><p>Регистрация временно недоступна.</p></div>';
        require __DIR__ . '/includes/footer.php';
        exit;
    }

    $name  = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $privacy = isset($_POST['privacy_policy']);
    
    if ($name && $email && $password && $privacy) {
        // Валидация телефона
        $phoneClean = '';
        if ($phone !== '') {
            $phoneClean = validatePhone($phone);
            if ($phoneClean === false) {
                $error = 'Введите корректный номер телефона (11 цифр, например: 89001234567).';
            }
        }
        
        if (!$error) {
        // Проверка существующего email
        $stmt = db()->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Пользователь с таким email уже существует.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = db()->prepare('INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)');
            if ($stmt->execute([$name, $email, $phoneClean ?: null, $hash])) {
                $user_id = db()->lastInsertId();

                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_role'] = 'parent';

                header('Location: ' . SITE_URL . '/cabinet/index.php');
                exit;
            } else {
                $error = 'Ошибка при регистрации.';
            }
        }
        } // end if (!$error)
    } else {
        $error = 'Пожалуйста, заполните все поля и дайте согласие на обработку персональных данных.';
    }
}

require __DIR__ . '/includes/header.php';
?>

<div class="container auth-wrapper">
    <div class="card auth-card" style="background-color: #faf9f5; padding: 50px;">
        <h2 class="auth-title" style="font-family: var(--font-heading);">Регистрация</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?= h($error) ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <!-- Honeypot -->
            <div style="position:absolute;left:-9999px;opacity:0;pointer-events:none;" aria-hidden="true">
                <input type="text" name="website" value="" autocomplete="off" tabindex="-1">
            </div>
            <div class="form-group">
                <label class="form-label">ФИО Родителя</label>
                <div style="position: relative;">
                    <span class="material-icons" style="position: absolute; left: 15px; top: 12px; color: #aaa;">badge</span>
                    <input type="text" name="full_name" class="form-control" placeholder="Иванов Иван Иванович" style="padding-left: 45px;" required>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Email (Логин)</label>
                <div style="position: relative;">
                    <span class="material-icons" style="position: absolute; left: 15px; top: 12px; color: #aaa;">email</span>
                    <input type="email" name="email" class="form-control" placeholder="Введите email" style="padding-left: 45px;" required>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Пароль</label>
                <div style="position: relative;">
                    <span class="material-icons" style="position: absolute; left: 15px; top: 12px; color: #aaa;">lock</span>
                    <input type="password" name="password" class="form-control" placeholder="Придумайте пароль" style="padding-left: 45px;" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Телефон</label>
                <div style="position: relative;">
                    <span class="material-icons" style="position: absolute; left: 15px; top: 12px; color: #aaa;">phone</span>
                    <input type="tel" name="phone" id="reg_phone" class="form-control" placeholder="89001234567"
                           style="padding-left: 45px;"
                           maxlength="18"
                           pattern="[\d\s\+\(\)\-]{11,18}"
                           title="Введите 11 цифр, например 89001234567">
                </div>
                <small style="color:#888; font-size:12px;">11 цифр: 8XXXXXXXXXX или +7XXXXXXXXXX</small>
            </div>
            <div class="form-group" style="margin-top: 15px; display: flex; align-items: flex-start; gap: 10px; margin-bottom: 20px;">
                <input type="checkbox" name="privacy_policy" id="privacy_policy" required style="margin-top: 4px;">
                <label for="privacy_policy" style="font-size: 13px; color: #666; cursor: pointer;">
                    Я согласен(на) на обработку персональных данных в соответствии с <a href="<?= SITE_URL ?>/privacy.php" target="_blank" style="color: #725e68; text-decoration: underline;">политикой обработки персональных данных</a>
                </label>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px; background-color: #725e68;">Зарегистрироваться</button>
            
            <div style="text-align: center; margin-top: 30px;">
                <a href="<?= SITE_URL ?>/login.php" style="color: #725e68; font-size: 14px;">Уже есть аккаунт? Войти</a>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
