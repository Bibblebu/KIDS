<?php
require_once __DIR__ . '/../functions.php';
requireLogin();

$user = getCurrentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $name = trim($_POST['full_name']);
        $dob = $_POST['birth_date'] ?: null;
        $group = trim($_POST['group_name']);
        
        if ($name) {
            $stmt = db()->prepare('INSERT INTO children (user_id, full_name, birth_date, group_name) VALUES (?, ?, ?, ?)');
            $stmt->execute([$user['id'], $name, $dob, $group]);
            flash('success', 'Ребенок успешно добавлен.');
        } else {
            flash('error', 'Укажите ФИО ребенка.');
        }
        header('Location: children.php');
        exit;
    }
}

$children = getChildrenByUser($user['id']);

require __DIR__ . '/../includes/header.php';
?>

<div class="container cabinet-layout">
    <aside class="sidebar">
        <h3 style="margin-bottom: 20px; font-family: var(--font-heading); color: var(--btn-primary-bg);">Личный кабинет</h3>
        <nav class="sidebar-menu">
            <a href="index.php"><span class="material-icons">home</span> Главная</a>
            <a href="children.php" class="active"><span class="material-icons">face</span> Мои дети</a>
            <a href="absences.php"><span class="material-icons">sick</span> Отметить отсутствие</a>
            <a href="history.php"><span class="material-icons">history</span> История посещений</a>
            <a href="<?= SITE_URL ?>/logout.php" style="color: #d32f2f; margin-top: 20px;"><span class="material-icons">logout</span> Выйти</a>
        </nav>
    </aside>
    
    <main class="cabinet-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="font-family: var(--font-heading);">Управление профилями детей</h2>
        </div>
        
        <?php if ($msg = flash('success')): ?>
            <div class="alert alert-success"><?= h($msg) ?></div>
        <?php endif; ?>
        <?php if ($msg = flash('error')): ?>
            <div class="alert alert-error"><?= h($msg) ?></div>
        <?php endif; ?>

        <div class="card mb-4" style="background-color: #faf9f5;">
            <h3 class="mb-3" style="font-size: 18px;">Добавить ребенка</h3>
            <form method="post" action="" class="add-child-form">
                <input type="hidden" name="action" value="add">
                
                <div style="flex: 2;">
                    <label class="form-label">ФИО Ребенка *</label>
                    <input type="text" name="full_name" class="form-control" placeholder="Иванов Петя" required>
                </div>
                <div style="flex: 1;">
                    <label class="form-label">Дата рождения</label>
                    <input type="date" name="birth_date" class="form-control">
                </div>
                <div style="flex: 1;">
                    <label class="form-label">Группа (если есть)</label>
                    <input type="text" name="group_name" class="form-control" placeholder="Например: Ромашка">
                </div>
                <div>
                    <button type="submit" class="btn btn-primary" style="padding: 12px 20px;">Добавить</button>
                </div>
            </form>
        </div>

        <?php if (!empty($children)): ?>
            <div class="card" style="padding: 0; overflow: hidden;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead style="background-color: var(--secondary); color: #1a4b77;">
                        <tr>
                            <th style="padding: 15px 20px;">ФИО</th>
                            <th style="padding: 15px 20px;">Дата рождения</th>
                            <th style="padding: 15px 20px;">Группа</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($children as $child): ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 15px 20px; font-weight: 500;">
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <span class="material-icons" style="color: #aaa;">face</span>
                                        <?= h($child['full_name']) ?>
                                    </div>
                                </td>
                                <td style="padding: 15px 20px; color: #666;">
                                    <?= $child['birth_date'] ? date('d.m.Y', strtotime($child['birth_date'])) : '—' ?>
                                </td>
                                <td style="padding: 15px 20px; color: #666;">
                                    <?= h($child['group_name'] ?: '—') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
