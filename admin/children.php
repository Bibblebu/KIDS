<?php
require_once __DIR__ . '/../functions.php';
requireAdmin();

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add_group') {
            $name = trim($_POST['name']);
            if ($name) {
                $stmt = db()->prepare('INSERT INTO `groups` (name) VALUES (?)');
                $stmt->execute([$name]);
                $msg = 'Группа добавлена.';
            }
        } elseif ($_POST['action'] === 'update_group') {
            $group_id = (int)$_POST['group_id'];
            $name = trim($_POST['name']);
            $slots = $_POST['slots'] ?? [];
            
            $stmt = db()->prepare('UPDATE `groups` SET name = ? WHERE id = ?');
            $stmt->execute([$name, $group_id]);
            
            $stmt = db()->prepare('DELETE FROM group_enrollments WHERE group_id = ?');
            $stmt->execute([$group_id]);
            
            if (!empty($slots)) {
                $insert = db()->prepare('INSERT INTO group_enrollments (group_id, schedule_slot_id) VALUES (?, ?)');
                foreach ($slots as $slot_id) {
                    $insert->execute([$group_id, (int)$slot_id]);
                }
            }
            $msg = 'Группа сохранена.';
        } elseif ($_POST['action'] === 'assign_child') {
            $child_id = (int)$_POST['child_id'];
            $group_id = (int)$_POST['group_id'];
            $stmt = db()->prepare('UPDATE children SET group_id = ? WHERE id = ?');
            $stmt->execute([$group_id, $child_id]);
            $msg = 'Ребенок добавлен в группу.';
        } elseif ($_POST['action'] === 'delete_group') {
            $group_id = (int)$_POST['group_id'];
            $stmt = db()->prepare('DELETE FROM `groups` WHERE id = ?');
            $stmt->execute([$group_id]);
            $stmt = db()->prepare('DELETE FROM group_enrollments WHERE group_id = ?');
            $stmt->execute([$group_id]);
            $stmt = db()->prepare('UPDATE children SET group_id = NULL WHERE group_id = ?');
            $stmt->execute([$group_id]);
            $msg = 'Группа удалена.';
        }
    }
}

$groups = db()->query('SELECT * FROM `groups` ORDER BY name')->fetchAll();
$all_children = db()->query('SELECT * FROM children ORDER BY full_name')->fetchAll();

$schedule_slots = getWeekSchedule();
$slotsByProgram = [];
foreach ($schedule_slots as $slot) {
    $slotsByProgram[$slot['program_name']][] = $slot;
}

require __DIR__ . '/../includes/header.php';
?>

<div class="container cabinet-layout" style="padding: 40px 0;">
    <?php require __DIR__ . '/includes/sidebar.php'; ?>
    
    <main class="cabinet-content">
        <h2 style="font-family: var(--font-heading); margin-bottom: 20px;">Управление группами</h2>
        
        <?php if ($msg): ?>
            <div style="background-color: #e8f5e9; color: #2e7d32; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                <?= h($msg) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['group_id'])): 
            $group_id = (int)$_GET['group_id'];
            $stmt = db()->prepare('SELECT * FROM `groups` WHERE id = ?');
            $stmt->execute([$group_id]);
            $group = $stmt->fetch();
            
            if ($group):
                $stmt = db()->prepare('SELECT schedule_slot_id FROM group_enrollments WHERE group_id = ?');
                $stmt->execute([$group_id]);
                $active_slots = $stmt->fetchAll(PDO::FETCH_COLUMN);
                
                $stmt = db()->prepare('SELECT * FROM children WHERE group_id = ?');
                $stmt->execute([$group_id]);
                $group_children = $stmt->fetchAll();
        ?>
            <div class="card">
                <h3>Редактирование группы: <?= h($group['name']) ?></h3>
                
                <!-- Edit group name and slots -->
                <form method="post" action="children.php?group_id=<?= $group_id ?>">
                    <input type="hidden" name="action" value="update_group">
                    <input type="hidden" name="group_id" value="<?= $group_id ?>">
                    
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Название группы</label>
                        <input type="text" name="name" value="<?= h($group['name']) ?>" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;" required>
                    </div>
                    
                    <h4 style="margin-top: 30px; margin-bottom: 15px;">Расписание занятий для группы</h4>
                    
                    <?php foreach ($slotsByProgram as $progName => $slots): ?>
                        <div style="margin-bottom: 20px; background: #faf9f5; padding: 15px; border-radius: 8px;">
                            <strong style="display: block; margin-bottom: 10px;"><?= h($progName) ?></strong>
                            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">
                                <?php foreach ($slots as $s): 
                                    $isChecked = in_array($s['id'], $active_slots);
                                ?>
                                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                        <input type="checkbox" name="slots[]" value="<?= $s['id'] ?>" <?= $isChecked ? 'checked' : '' ?>>
                                        <span style="font-size: 14px;">
                                            <?= dayNameShort($s['day_of_week']) ?> <?= formatTime($s['time_start']) ?> 
                                        </span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <button type="submit" class="btn btn-primary" style="margin-bottom: 30px;">Сохранить расписание группы</button>
                </form>

                <hr style="border:0; border-top: 1px solid #eee; margin: 30px 0;">

                <h4>Дети в этой группе</h4>
                <ul style="list-style: none; padding: 0; margin-bottom: 20px;">
                    <?php if (empty($group_children)): ?>
                        <li style="color: #666;">Пока нет детей</li>
                    <?php else: ?>
                        <?php foreach ($group_children as $c): ?>
                            <li style="padding: 10px 0; border-bottom: 1px solid #eee;">
                                <?= h($c['full_name']) ?>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>

                <h4>Добавить ребенка в группу</h4>
                <form method="post" action="children.php?group_id=<?= $group_id ?>" style="display: flex; gap: 10px;">
                    <input type="hidden" name="action" value="assign_child">
                    <input type="hidden" name="group_id" value="<?= $group_id ?>">
                    <select name="child_id" class="form-control" style="padding: 10px; border: 1px solid #ddd; border-radius: 4px; flex-grow: 1;">
                        <option value="">Выберите ребенка...</option>
                        <?php foreach ($all_children as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= h($c['full_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-outline">Добавить</button>
                </form>
                
                <div style="margin-top: 30px;">
                    <a href="children.php" class="btn" style="background: #e0e0e0; color: #333; text-decoration: none; padding: 12px 24px; border-radius: 4px; font-weight: 500;">Назад к списку групп</a>
                </div>
            </div>
        <?php 
            endif;
        else: 
        ?>
            <div class="card" style="margin-bottom: 30px;">
                <h3>Добавить новую группу</h3>
                <form method="post" action="children.php" style="display: flex; gap: 15px;">
                    <input type="hidden" name="action" value="add_group">
                    <input type="text" name="name" class="form-control" placeholder="Название группы" required style="padding: 10px; border: 1px solid #ddd; border-radius: 4px; flex-grow: 1;">
                    <button type="submit" class="btn btn-primary">Создать</button>
                </form>
            </div>

            <div class="card" style="padding: 0; overflow: hidden;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead style="background-color: var(--secondary); color: var(--dark);">
                        <tr>
                            <th style="padding: 15px 20px;">Группа</th>
                            <th style="padding: 15px 20px;">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($groups)): ?>
                            <tr><td colspan="2" style="padding: 20px; text-align: center;">Нет групп</td></tr>
                        <?php endif; ?>
                        
                        <?php foreach ($groups as $g): ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 15px 20px; font-weight: 500;">
                                    <?= h($g['name']) ?>
                                </td>
                                <td style="padding: 15px 20px; display: flex; gap: 10px;">
                                    <a href="children.php?group_id=<?= $g['id'] ?>" class="btn btn-outline" style="padding: 6px 12px; font-size: 13px;">Редактировать группу и состав</a>
                                    <form method="post" action="children.php" onsubmit="return confirm('Вы уверены, что хотите удалить эту группу?');">
                                        <input type="hidden" name="action" value="delete_group">
                                        <input type="hidden" name="group_id" value="<?= $g['id'] ?>">
                                        <button type="submit" class="btn" style="background: #fee2e2; color: #991b1b; padding: 6px 12px; font-size: 13px; border: none; cursor: pointer;">Удалить</button>
                                    </form>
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
