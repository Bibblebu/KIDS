<?php
require_once __DIR__ . '/../functions.php';
requireAdmin();

$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'create_parent') {
            $parent_name = trim($_POST['parent_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $password = $_POST['password'] ?? '';
            
            $child_name = trim($_POST['child_name'] ?? '');
            $child_birth = trim($_POST['child_birth'] ?? '');
            $group_id = !empty($_POST['group_id']) ? (int)$_POST['group_id'] : null;

            if ($parent_name && $email && $password) {
                $stmt = db()->prepare('SELECT id FROM users WHERE email = ?');
                $stmt->execute([$email]);
                if ($stmt->fetch()) {
                    $error = 'Пользователь с таким email уже существует.';
                } else {
                    // Валидация телефона
                    $phoneClean = '';
                    if ($phone !== '') {
                        $phoneClean = validatePhone($phone);
                        if ($phoneClean === false) {
                            $error = 'Телефон должен содержать ровно 11 цифр (например: 89001234567).';
                        }
                    }
                    if (!$error) {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = db()->prepare('INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)');
                    $stmt->execute([$parent_name, $email, $phoneClean ?: null, $hash]);
                    $user_id = db()->lastInsertId();

                    if ($child_name) {
                        $stmt = db()->prepare('INSERT INTO children (user_id, full_name, birth_date, group_id) VALUES (?, ?, ?, ?)');
                        $stmt->execute([$user_id, $child_name, $child_birth ?: null, $group_id]);
                    }

                    $msg = 'Аккаунт родителя успешно создан!';
                    } // end if (!$error)
                }
            } else {
                $error = 'Заполните обязательные поля для родителя (ФИО, Email, Пароль).';
            }
        } elseif ($_POST['action'] === 'update_parent') {
            $user_id = (int)$_POST['user_id'];
            $parent_name = trim($_POST['parent_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $password = $_POST['password'] ?? '';
            
            if ($parent_name && $email) {
                // Check if email belongs to someone else
                $stmt = db()->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
                $stmt->execute([$email, $user_id]);
                if ($stmt->fetch()) {
                    $error = 'Этот email уже используется другим аккаунтом.';
                } else {
                    // Валидация телефона
                    $phoneClean = '';
                    if ($phone !== '') {
                        $phoneClean = validatePhone($phone);
                        if ($phoneClean === false) {
                            $error = 'Телефон должен содержать ровно 11 цифр (например: 89001234567).';
                        }
                    }
                    if (!$error) {
                    if ($password) {
                        $hash = password_hash($password, PASSWORD_DEFAULT);
                        $stmt = db()->prepare('UPDATE users SET full_name = ?, email = ?, phone = ?, password = ? WHERE id = ?');
                        $stmt->execute([$parent_name, $email, $phoneClean ?: null, $hash, $user_id]);
                        $msg = 'Данные и пароль успешно обновлены!';
                    } else {
                        $stmt = db()->prepare('UPDATE users SET full_name = ?, email = ?, phone = ? WHERE id = ?');
                        $stmt->execute([$parent_name, $email, $phoneClean ?: null, $user_id]);
                        $msg = 'Данные успешно обновлены!';
                    }
                    } // end if (!$error)
                }
            } else {
                $error = 'ФИО и Email обязательны.';
            }
        } elseif ($_POST['action'] === 'delete_parent') {
            $user_id = (int)$_POST['user_id'];
            // Delete children first (cascading)
            $stmt = db()->prepare('DELETE FROM children WHERE user_id = ?');
            $stmt->execute([$user_id]);
            // Delete the user account
            $stmt = db()->prepare('DELETE FROM users WHERE id = ?');
            $stmt->execute([$user_id]);
            $msg = 'Аккаунт родителя и все данные удалены.';
        }
    }
}

$parents = db()->query('
    SELECT u.id, u.full_name, u.email, u.phone, u.created_at,
           (SELECT COUNT(*) FROM children c WHERE c.user_id = u.id) as children_count
    FROM users u
    ORDER BY u.created_at DESC
')->fetchAll();

$groups = db()->query('SELECT * FROM `groups` ORDER BY name')->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="container cabinet-layout" style="padding: 40px 0;">
    <?php require __DIR__ . '/includes/sidebar.php'; ?>
    
    <main class="cabinet-content">
        <h2 style="font-family: var(--font-heading); margin-bottom: 20px;">Управление аккаунтами родителей</h2>
        
        <?php if ($msg): ?>
            <div style="background-color: #e8f5e9; color: #2e7d32; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                <?= h($msg) ?>
            </div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div style="background-color: #fee2e2; color: #991b1b; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                <?= h($error) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['edit'])): 
            $edit_id = (int)$_GET['edit'];
            $stmt = db()->prepare('SELECT * FROM users WHERE id = ?');
            $stmt->execute([$edit_id]);
            $edit_user = $stmt->fetch();
            
            if ($edit_user):
                $stmt = db()->prepare('SELECT c.*, g.name as group_name FROM children c LEFT JOIN `groups` g ON c.group_id = g.id WHERE c.user_id = ?');
                $stmt->execute([$edit_id]);
                $user_children = $stmt->fetchAll();
        ?>
            <div class="card mb-4">
                <h3>Редактирование профиля: <?= h($edit_user['full_name']) ?></h3>
                <form method="post" action="parents.php?edit=<?= $edit_id ?>">
                    <input type="hidden" name="action" value="update_parent">
                    <input type="hidden" name="user_id" value="<?= $edit_id ?>">
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;" class="admin-grid-2">
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-size: 14px;">ФИО *</label>
                            <input type="text" name="parent_name" value="<?= h($edit_user['full_name']) ?>" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;" required>
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-size: 14px;">Email (логин) *</label>
                            <input type="email" name="email" value="<?= h($edit_user['email']) ?>" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;" required>
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-size: 14px;">Телефон</label>
                            <input type="tel" name="phone" value="<?= h($edit_user['phone']) ?>" class="form-control"
                                   style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;"
                                   placeholder="89001234567" maxlength="18"
                                   title="11 цифр: 8XXXXXXXXXX">
                            <small style="color:#888; font-size:11px;">11 цифр, например: 89001234567</small>
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-size: 14px;">Новый пароль (оставьте пустым, чтобы не менять)</label>
                            <input type="text" name="password" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;" placeholder="Введите новый пароль">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="padding: 12px 24px;">Сохранить изменения</button>
                    <a href="parents.php" class="btn" style="background: #e0e0e0; color: #333; text-decoration: none; padding: 12px 24px; border-radius: 4px; font-weight: 500; margin-left: 10px;">Назад к списку</a>
                </form>

                <hr style="border:0; border-top: 1px solid #eee; margin: 30px 0;">

                <h4>Дети этого родителя</h4>
                <?php if (empty($user_children)): ?>
                    <p style="color: #666;">Детей пока нет.</p>
                <?php else: ?>
                    <ul style="list-style: none; padding: 0;">
                        <?php foreach ($user_children as $c): ?>
                            <li style="padding: 10px 0; border-bottom: 1px solid #eee;">
                                <strong><?= h($c['full_name']) ?></strong> 
                                <span style="color: #666; font-size: 13px;">(Дата рождения: <?= $c['birth_date'] ? date('d.m.Y', strtotime($c['birth_date'])) : 'не указана' ?>)</span>
                                <?php if ($c['group_name']): ?>
                                    <span style="background: #e3f2fd; color: #1565c0; padding: 2px 8px; border-radius: 12px; font-size: 12px; margin-left: 10px;">Группа: <?= h($c['group_name']) ?></span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        <?php 
            endif;
        else: 
        ?>
            <div class="card mb-4">
                <h3>Создать новый аккаунт</h3>
                <p style="color: #666; margin-bottom: 20px; font-size: 14px;">Заполните данные родителя и (по желанию) сразу добавьте ребенка.</p>
                
                <form method="post" action="parents.php">
                    <input type="hidden" name="action" value="create_parent">
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;" class="admin-grid-2">
                        <!-- Parent Details -->
                        <div style="background: #faf9f5; padding: 20px; border-radius: 8px;">
                            <h4 style="margin-top: 0; margin-bottom: 15px; color: #6B5C3E;">Данные родителя</h4>
                            
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label style="display: block; margin-bottom: 5px; font-size: 14px;">ФИО *</label>
                                <input type="text" name="parent_name" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;" required>
                            </div>
                            
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label style="display: block; margin-bottom: 5px; font-size: 14px;">Email (логин) *</label>
                                <input type="email" name="email" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;" required>
                            </div>
                            
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label style="display: block; margin-bottom: 5px; font-size: 14px;">Телефон</label>
                                <input type="tel" name="phone" class="form-control"
                                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;"
                                       placeholder="89001234567" maxlength="18"
                                       title="11 цифр: 8XXXXXXXXXX">
                                <small style="color:#888; font-size:11px;">11 цифр, например: 89001234567</small>
                            </div>
                            
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label style="display: block; margin-bottom: 5px; font-size: 14px;">Пароль *</label>
                                <input type="text" name="password" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;" required placeholder="Придумайте пароль">
                            </div>
                        </div>
                        
                        <!-- Child Details -->
                        <div style="background: #faf9f5; padding: 20px; border-radius: 8px;">
                            <h4 style="margin-top: 0; margin-bottom: 15px; color: #6B5C3E;">Ребенок (необязательно)</h4>
                            
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label style="display: block; margin-bottom: 5px; font-size: 14px;">ФИО ребенка</label>
                                <input type="text" name="child_name" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                            </div>
                            
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label style="display: block; margin-bottom: 5px; font-size: 14px;">Дата рождения</label>
                                <input type="date" name="child_birth" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                            </div>
                            
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label style="display: block; margin-bottom: 5px; font-size: 14px;">Сразу определить в группу</label>
                                <select name="group_id" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                                    <option value="">Не назначать</option>
                                    <?php foreach ($groups as $g): ?>
                                        <option value="<?= $g['id'] ?>"><?= h($g['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="padding: 12px 24px;">Создать аккаунт и выдать доступы</button>
                </form>
            </div>

            <!-- Десктоп: таблица -->
            <div class="parents-table-desktop">
            <div class="card" style="padding: 0; overflow: hidden;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead style="background-color: var(--secondary); color: var(--dark);">
                        <tr>
                            <th style="padding: 15px 20px;">Родитель</th>
                            <th style="padding: 15px 20px;">Контакты</th>
                            <th style="padding: 15px 20px;">Детей</th>
                            <th style="padding: 15px 20px;">Дата</th>
                            <th style="padding: 15px 20px;">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($parents)): ?>
                            <tr><td colspan="5" style="padding: 20px; text-align: center;">Нет аккаунтов родителей</td></tr>
                        <?php endif; ?>
                        
                        <?php foreach ($parents as $p): ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 15px 20px; font-weight: 500;">
                                    <span class="material-icons" style="vertical-align: middle; color: #aaa; margin-right: 5px;">person</span>
                                    <?= h($p['full_name']) ?>
                                </td>
                                <td style="padding: 15px 20px;">
                                    <?= h($p['email']) ?><br>
                                    <small style="color: #666;"><?= h($p['phone']) ?></small>
                                </td>
                                <td style="padding: 15px 20px; text-align: center;">
                                    <span style="background: #e3f2fd; color: #1565c0; padding: 4px 10px; border-radius: 12px; font-weight: bold;">
                                        <?= $p['children_count'] ?>
                                    </span>
                                </td>
                                <td style="padding: 15px 20px; color: #666; font-size: 13px;">
                                    <?= date('d.m.Y', strtotime($p['created_at'])) ?>
                                </td>
                                <td style="padding: 15px 20px; display: flex; gap: 8px; align-items: center;">
                                    <a href="parents.php?edit=<?= $p['id'] ?>" class="btn btn-outline" style="padding: 6px 12px; font-size: 13px;">Редактировать</a>
                                    <form method="post" action="parents.php" onsubmit="return confirm('Удалить аккаунт «<?= h($p['full_name']) ?>»?')">
                                        <input type="hidden" name="action" value="delete_parent">
                                        <input type="hidden" name="user_id" value="<?= $p['id'] ?>">
                                        <button type="submit" class="btn" style="background: #fee2e2; color: #991b1b; padding: 6px 12px; font-size: 13px; border: none; cursor: pointer;">
                                            <span class="material-icons" style="font-size: 15px; vertical-align: middle;">delete</span> Удалить
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            </div><!-- /parents-table-desktop -->

            <!-- Мобиле: карточки -->
            <div class="parents-cards-mobile">
                <?php if (empty($parents)): ?>
                    <div class="card" style="padding: 20px; text-align: center; color: #888;">Нет аккаунтов родителей</div>
                <?php endif; ?>
                <?php foreach ($parents as $p): ?>
                <div class="card" style="margin-bottom: 12px; padding: 16px;">
                    <div style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 12px;">
                        <span class="material-icons" style="color: #aaa; margin-top: 2px;">person</span>
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-weight: 600; font-size: 15px;"><?= h($p['full_name']) ?></div>
                            <div style="color: #555; font-size: 13px; margin-top: 2px;"><?= h($p['email']) ?></div>
                            <?php if ($p['phone']): ?>
                            <div style="color: #777; font-size: 13px;"><?= h($p['phone']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div style="display: flex; gap: 8px; align-items: center; flex-shrink: 0;">
                            <span style="background: #e3f2fd; color: #1565c0; padding: 3px 10px; border-radius: 12px; font-weight: bold; font-size: 13px;"><?= $p['children_count'] ?> дет.</span>
                            <span style="color: #aaa; font-size: 11px;"><?= date('d.m.Y', strtotime($p['created_at'])) ?></span>
                        </div>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <a href="parents.php?edit=<?= $p['id'] ?>" class="btn btn-outline" style="flex: 1; text-align: center; padding: 8px; font-size: 13px;">Редактировать</a>
                        <form method="post" action="parents.php" onsubmit="return confirm('Удалить аккаунт?')" style="flex: 1;">
                            <input type="hidden" name="action" value="delete_parent">
                            <input type="hidden" name="user_id" value="<?= $p['id'] ?>">
                            <button type="submit" style="width:100%; background:#fee2e2; color:#991b1b; padding:8px; font-size:13px; border:none; border-radius:8px; cursor:pointer;">
                                <span class="material-icons" style="font-size:14px; vertical-align:middle;">delete</span> Удалить
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

<style>
.parents-cards-mobile { display: none; }
@media (max-width: 768px) {
    .parents-table-desktop { display: none; }
    .parents-cards-mobile  { display: block; }
}
</style>
        <?php endif; ?>
    </main>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>



