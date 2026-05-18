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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Удаление записи об отсутствии
    if (isset($_POST['delete_absence_id'])) {
        $absenceId = (int)$_POST['delete_absence_id'];
        $childId   = (int)($_POST['child_id'] ?? 0);

        // Проверяем, что запись принадлежит ребёнку текущего пользователя
        $isValidChild = false;
        foreach ($children as $c) {
            if ((int)$c['id'] === $childId) { $isValidChild = true; break; }
        }

        if ($isValidChild) {
            $stmt = db()->prepare(
                'DELETE FROM absences WHERE id = ? AND child_id = ?'
            );
            $stmt->execute([$absenceId, $childId]);
            flash('success', 'Запись об отсутствии удалена.');
        } else {
            flash('error', 'Ошибка: запись не найдена.');
        }

        header('Location: absences.php?child_id=' . $childId);
        exit;
    }

    // Добавление нового периода отсутствия
    $child_id = (int)$_POST['child_id'];
    $start_date = trim($_POST['start_date'] ?? '');
    $end_date = trim($_POST['end_date'] ?? '');
    $reason = trim($_POST['reason'] ?? 'Болезнь');

    // Проверка, что выбранный ребенок принадлежит пользователю
    $isValidChild = false;
    foreach ($children as $c) {
        if ((int)$c['id'] === $child_id) {
            $isValidChild = true;
            break;
        }
    }

    if ($isValidChild && $start_date && $end_date) {
        if (addAbsence($child_id, $start_date, $end_date, $reason)) {
            flash('success', 'Отсутствие успешно отмечено.');
        } else {
            flash('error', 'Ошибка при сохранении данных.');
        }
    } else {
        flash('error', 'Пожалуйста, заполните все обязательные поля корректно.');
    }
    
    header('Location: absences.php?child_id=' . $child_id);
    exit;
}

$absences = getAbsencesByChild($selected_child_id);

require __DIR__ . '/../includes/header.php';
?>

<div class="container cabinet-layout">
    <aside class="sidebar">
        <h3 style="margin-bottom: 20px; font-family: var(--font-heading); color: var(--btn-primary-bg);">Личный кабинет</h3>
        <nav class="sidebar-menu">
            <a href="index.php"><span class="material-icons">home</span> Главная</a>
            <a href="children.php"><span class="material-icons">face</span> Мои дети</a>
            <a href="absences.php" class="active"><span class="material-icons">sick</span> Отметить отсутствие</a>
            <a href="history.php"><span class="material-icons">history</span> История посещений</a>
            <a href="<?= SITE_URL ?>/logout.php" style="color: #d32f2f; margin-top: 20px;"><span class="material-icons">logout</span> Выйти</a>
        </nav>
    </aside>
    
    <main class="cabinet-content">
        <h2 style="font-family: var(--font-heading); margin-bottom: 20px;">Отметить отсутствие по болезни</h2>

        <?php if ($msg = flash('success')): ?>
            <div class="alert alert-success"><?= h($msg) ?></div>
        <?php endif; ?>
        <?php if ($msg = flash('error')): ?>
            <div class="alert alert-error"><?= h($msg) ?></div>
        <?php endif; ?>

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

        <div class="card mb-4" style="background-color: #faf9f5;">
            <h3 class="mb-3" style="font-size: 18px;">Добавить период отсутствия</h3>
            <form method="post" action="" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
                <input type="hidden" name="child_id" value="<?= $selected_child_id ?>">
                
                <div style="flex: 1; min-width: 150px;">
                    <label class="form-label">Дата начала *</label>
                    <input type="date" name="start_date" class="form-control" required>
                </div>
                <div style="flex: 1; min-width: 150px;">
                    <label class="form-label">Дата окончания *</label>
                    <input type="date" name="end_date" class="form-control" required>
                </div>
                <div style="flex: 2; min-width: 200px;">
                    <label class="form-label">Причина (опционально)</label>
                    <input type="text" name="reason" class="form-control" placeholder="Болезнь, отпуск и т.д." value="Болезнь">
                </div>
                <div>
                    <button type="submit" class="btn btn-primary" style="padding: 12px 20px;">Сохранить</button>
                </div>
            </form>
        </div>

        <!-- Десктоп: таблица | Мобайл: карточки -->
        <div class="card" style="padding: 0; overflow: hidden;">
            <?php if (empty($absences)): ?>
                <div style="padding: 30px; text-align: center; color: #888;">
                    Нет записей об отсутствии.
                </div>
            <?php else: ?>

                <!-- ДЕСКТОП таблица (скрыта на мобиле) -->
                <table class="absences-table-desktop" style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead style="background-color: var(--secondary); color: #1a4b77;">
                        <tr>
                            <th style="padding: 15px 20px;">Период</th>
                            <th style="padding: 15px 20px;">Причина</th>
                            <th style="padding: 15px 20px;">Статус</th>
                            <th style="padding: 15px 20px;">Действие</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($absences as $a): ?>
                            <?php
                                $isPast = strtotime($a['end_date']) < time();
                                $statusColor = $isPast ? '#888' : '#d32f2f';
                                $statusText  = $isPast ? 'Прошло' : 'Активно';
                            ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 15px 20px; font-weight: 500; white-space: nowrap;">
                                    <?= date('d.m.Y', strtotime($a['start_date'])) ?> — <?= date('d.m.Y', strtotime($a['end_date'])) ?>
                                </td>
                                <td style="padding: 15px 20px;"><?= h($a['reason']) ?></td>
                                <td style="padding: 15px 20px;">
                                    <span style="color: <?= $statusColor ?>; font-weight: 500;"><?= $statusText ?></span>
                                </td>
                                <td style="padding: 10px 20px;">
                                    <form method="post" onsubmit="return confirm('Удалить запись с <?= date('d.m.Y', strtotime($a['start_date'])) ?> по <?= date('d.m.Y', strtotime($a['end_date'])) ?>?')">
                                        <input type="hidden" name="child_id" value="<?= $selected_child_id ?>">
                                        <input type="hidden" name="delete_absence_id" value="<?= $a['id'] ?>">
                                        <button type="submit" class="btn-delete-absence">
                                            <span class="material-icons" style="font-size:15px;">delete</span> Удалить
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- МОБАЙЛ карточки (скрыты на десктопе) -->
                <div class="absences-cards-mobile" style="padding: 12px; flex-direction: column; gap: 10px;">
                    <?php foreach ($absences as $a): ?>
                        <?php
                            $isPast = strtotime($a['end_date']) < time();
                            $statusColor = $isPast ? '#888' : '#d32f2f';
                            $statusText  = $isPast ? 'Прошло' : 'Активно';
                        ?>
                        <div style="
                            background: #faf9f5;
                            border-radius: 14px;
                            padding: 16px 18px;
                            border-left: 4px solid <?= $statusColor ?>;
                            display: flex;
                            flex-direction: column;
                            gap: 10px;
                        ">
                            <!-- Период -->
                            <div style="display:flex; align-items:center; gap:8px;">
                                <span class="material-icons" style="font-size:18px; color:#1a4b77;">event</span>
                                <span style="font-weight:600; font-size:15px;">
                                    <?= date('d.m.Y', strtotime($a['start_date'])) ?> — <?= date('d.m.Y', strtotime($a['end_date'])) ?>
                                </span>
                            </div>

                            <!-- Причина + Статус -->
                            <div style="display:flex; justify-content:space-between; align-items:center; font-size:14px;">
                                <span style="color:#555;"><?= h($a['reason']) ?></span>
                                <span style="color:<?= $statusColor ?>; font-weight:600;"><?= $statusText ?></span>
                            </div>

                            <!-- Кнопка удалить -->
                            <form method="post" onsubmit="return confirm('Удалить запись с <?= date('d.m.Y', strtotime($a['start_date'])) ?> по <?= date('d.m.Y', strtotime($a['end_date'])) ?>?')" style="text-align:right;">
                                <input type="hidden" name="child_id" value="<?= $selected_child_id ?>">
                                <input type="hidden" name="delete_absence_id" value="<?= $a['id'] ?>">
                                <button type="submit" class="btn-delete-absence">
                                    <span class="material-icons" style="font-size:15px;">delete</span> Удалить болезнь
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>

            <?php endif; ?>
        </div>

<style>
.btn-delete-absence {
    background: none;
    border: 1px solid #ef4444;
    color: #ef4444;
    border-radius: 8px;
    padding: 6px 14px;
    font-size: 13px;
    font-family: var(--font-body);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: background .2s, color .2s;
}
.btn-delete-absence:hover {
    background: #ef4444;
    color: #fff;
}

/* Показываем карточки только на мобиле */
.absences-cards-mobile { display: none; }
@media (max-width: 640px) {
    .absences-table-desktop { display: none !important; }
    .absences-cards-mobile  { display: flex !important; }
}
</style>
    </main>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
