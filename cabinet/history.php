<?php
require_once __DIR__ . '/../functions.php';
requireLogin();

$user = getCurrentUser();
$children = getChildrenByUser($user['id']);

if (empty($children)) {
    flash('error', 'Сначала добавьте ребенка.');
    header('Location: children.php');
    exit;
}

$selected_child_id = isset($_GET['child_id']) ? (int)$_GET['child_id'] : $children[0]['id'];
$history = getAttendanceByChild($selected_child_id);

require __DIR__ . '/../includes/header.php';
?>

<div class="container cabinet-layout">
    <aside class="sidebar">
        <h3 style="margin-bottom: 20px; font-family: var(--font-heading); color: var(--btn-primary-bg);">Личный кабинет</h3>
        <nav class="sidebar-menu">
            <a href="index.php"><span class="material-icons">home</span> Главная</a>
            <a href="children.php"><span class="material-icons">face</span> Мои дети</a>
            <a href="absences.php"><span class="material-icons">sick</span> Отметить отсутствие</a>
            <a href="history.php" class="active"><span class="material-icons">history</span> История посещений</a>
            <a href="<?= SITE_URL ?>/logout.php" style="color: #d32f2f; margin-top: 20px;"><span class="material-icons">logout</span> Выйти</a>
        </nav>
    </aside>
    
    <main class="cabinet-content">
        <h2 style="font-family: var(--font-heading); margin-bottom: 20px;">История посещений</h2>

        <div style="margin-bottom: 30px; background: var(--white); padding: 15px 20px; border-radius: var(--border-radius-sm); display: flex; align-items: center; gap: 15px; box-shadow: var(--shadow);">
            <label style="font-weight: 500;">Выберите ребенка:</label>
            <form method="get" action="" id="childSelectForm">
                <select name="child_id" class="form-control" style="width: auto; padding: 8px 15px; background: #faf9f5;" onchange="document.getElementById('childSelectForm').submit()">
                    <?php foreach ($children as $child): ?>
                        <option value="<?= $child['id'] ?>" <?= $child['id'] === $selected_child_id ? 'selected' : '' ?>>
                            <?= h($child['full_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <div class="card" style="padding: 0; overflow: hidden;">
            <?php if (empty($history)): ?>
                <div style="padding: 30px; text-align: center; color: #888;">
                    Нет данных о посещениях. (Данные отмечаются воспитателем)
                </div>
            <?php else: ?>
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead style="background-color: var(--secondary); color: #1a4b77;">
                        <tr>
                            <th style="padding: 15px 20px;">Дата</th>
                            <th style="padding: 15px 20px;">Занятие</th>
                            <th style="padding: 15px 20px;">Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as $h): ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 15px 20px; font-weight: 500;">
                                    <?= date('d.m.Y', strtotime($h['visit_date'])) ?>
                                </td>
                                <td style="padding: 15px 20px;">
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background-color: <?= $h['program_color'] ?>;"></span>
                                        <?= h($h['program_name']) ?>
                                    </div>
                                </td>
                                <td style="padding: 15px 20px;">
                                    <?php if ($h['present']): ?>
                                        <span style="color: #2e7d32; font-weight: 500; display: flex; align-items: center; gap: 5px;"><span class="material-icons" style="font-size: 16px;">check_circle</span> Присутствовал(а)</span>
                                    <?php else: ?>
                                        <span style="color: #d32f2f; font-weight: 500; display: flex; align-items: center; gap: 5px;"><span class="material-icons" style="font-size: 16px;">cancel</span> Пропуск</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
