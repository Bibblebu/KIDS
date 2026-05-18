<?php
require_once __DIR__ . '/../functions.php';
requireAdmin();

$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'add_slot') {
        $group_id = (int)$_POST['group_id'];
        $program_id = (int)$_POST['program_id'];
        $day_of_week = (int)$_POST['day_of_week'];
        $time_start = $_POST['time_start'];
        $time_end = $_POST['time_end'];
        $room = trim($_POST['room']);

        if ($group_id && $program_id && $day_of_week && $time_start && $time_end && $room) {
            if ($time_start >= $time_end) {
                $error = 'Время начала должно быть раньше времени окончания.';
            } else {
                // Calculate specific_date based on current week selection + day_of_week
                $week_offset = isset($_GET['week']) ? (int)$_GET['week'] : 0;
                $monday = new DateTime('Monday this week');
                if ($week_offset !== 0) {
                    $monday->modify(($week_offset > 0 ? '+' : '') . $week_offset . ' week');
                }
                $slot_date = clone $monday;
                $slot_date->modify('+' . ($day_of_week - 1) . ' days');
                $specific_date = $slot_date->format('Y-m-d');

                // Check overlap
                $stmt = db()->prepare('
                    SELECT COUNT(*) FROM schedule_slots ss
                    JOIN group_enrollments ge ON ge.schedule_slot_id = ss.id
                    WHERE ge.group_id = ? AND ss.specific_date = ?
                    AND ss.time_start < ? AND ss.time_end > ?
                ');
                $stmt->execute([$group_id, $specific_date, $time_end, $time_start]);
                
                if ($stmt->fetchColumn() > 0) {
                    $error = 'У данной группы уже есть занятие в это время.';
                } else {
                    try {
                        // Create a new schedule slot
                        $stmt = db()->prepare('INSERT INTO schedule_slots (program_id, day_of_week, specific_date, time_start, time_end, room) VALUES (?, ?, ?, ?, ?, ?)');
                        $stmt->execute([$program_id, $day_of_week, $specific_date, $time_start, $time_end, $room]);
                        $slot_id = db()->lastInsertId();

                        // Assign to group
                        $stmt = db()->prepare('INSERT INTO group_enrollments (group_id, schedule_slot_id) VALUES (?, ?)');
                        $stmt->execute([$group_id, $slot_id]);

                        $msg = 'Занятие успешно добавлено в расписание группы!';
                    } catch (Exception $e) {
                        $error = 'Ошибка БД: ' . $e->getMessage();
                    }
                }
            }
        } else {
            $error = 'Пожалуйста, заполните все поля.';
        }
    } elseif (isset($_POST['action']) && $_POST['action'] === 'delete_slot') {
        $slot_id = (int)$_POST['slot_id'];
        $group_id = (int)$_POST['group_id'];

        // Remove from group
        $stmt = db()->prepare('DELETE FROM group_enrollments WHERE group_id = ? AND schedule_slot_id = ?');
        $stmt->execute([$group_id, $slot_id]);

        // If slot is no longer used by any group, delete the slot
        $stmt = db()->prepare('SELECT COUNT(*) FROM group_enrollments WHERE schedule_slot_id = ?');
        $stmt->execute([$slot_id]);
        if ($stmt->fetchColumn() == 0) {
            $stmt = db()->prepare('DELETE FROM schedule_slots WHERE id = ?');
            $stmt->execute([$slot_id]);
        }

        $msg = 'Занятие удалено из расписания.';
    } elseif (isset($_POST['action']) && $_POST['action'] === 'copy_previous') {
        $group_id = (int)$_POST['group_id'];
        $week_offset = isset($_GET['week']) ? (int)$_GET['week'] : 0;
        
        $current_monday = new DateTime('Monday this week');
        if ($week_offset !== 0) {
            $current_monday->modify(($week_offset > 0 ? '+' : '') . $week_offset . ' week');
        }
        
        $prev_monday = clone $current_monday;
        $prev_monday->modify('-1 week');
        $prev_friday = clone $prev_monday;
        $prev_friday->modify('+4 days');
        
        // Fetch previous week's slots
        $stmt = db()->prepare('
            SELECT ss.* 
            FROM schedule_slots ss
            JOIN group_enrollments ge ON ge.schedule_slot_id = ss.id
            WHERE ge.group_id = ? AND ss.specific_date >= ? AND ss.specific_date <= ?
            ORDER BY ss.time_start
        ');
        $stmt->execute([$group_id, $prev_monday->format('Y-m-d'), $prev_friday->format('Y-m-d')]);
        $prev_slots = $stmt->fetchAll();
        
        if (count($prev_slots) > 0) {
            foreach ($prev_slots as $pslot) {
                // Calculate new specific date
                $slot_date = clone $current_monday;
                $slot_date->modify('+' . ($pslot['day_of_week'] - 1) . ' days');
                $new_specific_date = $slot_date->format('Y-m-d');
                
                // Check if slot already exists to prevent duplicate overlap
                $check_stmt = db()->prepare('
                    SELECT COUNT(*) FROM schedule_slots ss
                    JOIN group_enrollments ge ON ge.schedule_slot_id = ss.id
                    WHERE ge.group_id = ? AND ss.specific_date = ?
                    AND ss.time_start < ? AND ss.time_end > ?
                ');
                $check_stmt->execute([$group_id, $new_specific_date, $pslot['time_end'], $pslot['time_start']]);
                
                if ($check_stmt->fetchColumn() == 0) {
                    $insert_stmt = db()->prepare('INSERT INTO schedule_slots (program_id, day_of_week, specific_date, time_start, time_end, room) VALUES (?, ?, ?, ?, ?, ?)');
                    $insert_stmt->execute([$pslot['program_id'], $pslot['day_of_week'], $new_specific_date, $pslot['time_start'], $pslot['time_end'], $pslot['room']]);
                    $new_slot_id = db()->lastInsertId();
                    
                    $enroll_stmt = db()->prepare('INSERT INTO group_enrollments (group_id, schedule_slot_id) VALUES (?, ?)');
                    $enroll_stmt->execute([$group_id, $new_slot_id]);
                }
            }
            $msg = 'Расписание успешно скопировано с предыдущей недели.';
        } else {
            $error = 'На предыдущей неделе нет занятий для копирования.';
        }
    }
}

$week_offset = isset($_GET['week']) ? (int)$_GET['week'] : (isset($_POST['week']) ? (int)$_POST['week'] : 0);
$monday = new DateTime('Monday this week');
if ($week_offset !== 0) {
    $monday->modify(($week_offset > 0 ? '+' : '') . $week_offset . ' week');
}
$friday = clone $monday;
$friday->modify('+4 days');

$start_date_str = $monday->format('Y-m-d');
$end_date_str = $friday->format('Y-m-d');

$months = ['', 'янв', 'фев', 'мар', 'апр', 'мая', 'июн', 'июл', 'авг', 'сен', 'окт', 'ноя', 'дек'];
$date_range = $monday->format('j') . ' ' . $months[(int)$monday->format('n')] . ' — ' . $friday->format('j') . ' ' . $months[(int)$friday->format('n')];
$week_label = $week_offset === 0 ? "Текущая неделя ($date_range)" : $date_range;
$form_action = "schedule.php?week=" . $week_offset;

$groups = db()->query('SELECT * FROM `groups` ORDER BY name')->fetchAll();
$programs = db()->query('SELECT * FROM programs WHERE is_active = 1 ORDER BY name')->fetchAll();

$selected_group_id = isset($_GET['group_id']) ? (int)$_GET['group_id'] : ($groups[0]['id'] ?? 0);

$group_schedule = [];
if ($selected_group_id) {
    $stmt = db()->prepare('
        SELECT ss.*, p.name AS program_name, p.color AS program_color
        FROM schedule_slots ss
        JOIN group_enrollments ge ON ge.schedule_slot_id = ss.id
        JOIN programs p ON p.id = ss.program_id
        WHERE ge.group_id = ? AND ss.is_active = 1
        AND ss.specific_date >= ? AND ss.specific_date <= ?
        ORDER BY ss.time_start
    ');
    $stmt->execute([$selected_group_id, $start_date_str, $end_date_str]);
    $slots = $stmt->fetchAll();
    
    foreach ($slots as $slot) {
        $group_schedule[$slot['day_of_week']][] = $slot;
    }
}



require __DIR__ . '/../includes/header.php';
?>

<div class="container cabinet-layout" style="padding: 40px 0;">
    <?php require __DIR__ . '/includes/sidebar.php'; ?>
    
    <main class="cabinet-content">
        <h2 style="font-family: var(--font-heading); margin-bottom: 20px;">Редактирование расписания</h2>
        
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

        <div class="card mb-4" style="background-color: #faf9f5;">
            <form method="get" action="schedule.php" style="display: flex; gap: 15px; align-items: flex-end;">
                <input type="hidden" name="week" value="<?= $week_offset ?>">
                <div style="flex-grow: 1;">
                    <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #6B5C3E;">Выберите группу для просмотра и редактирования расписания:</label>
                    <select name="group_id" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px;" onchange="this.form.submit()">
                        <?php foreach ($groups as $g): ?>
                            <option value="<?= $g['id'] ?>" <?= $g['id'] == $selected_group_id ? 'selected' : '' ?>><?= h($g['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>
        </div>

        <?php if ($selected_group_id): ?>
            <div class="card mb-4">
                <h3 style="margin-bottom: 15px; font-family: var(--font-heading);">Добавить занятие</h3>
                <form method="post" action="<?= $form_action ?>" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
                    <input type="hidden" name="action" value="add_slot">
                    <input type="hidden" name="group_id" value="<?= $selected_group_id ?>">
                    
                    <div>
                        <label style="display: block; font-size: 13px; margin-bottom: 5px;">Программа</label>
                        <select name="program_id" class="form-control" style="padding: 8px; border-radius: 4px; border: 1px solid #ddd;" required>
                            <?php foreach ($programs as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= h($p['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label style="display: block; font-size: 13px; margin-bottom: 5px;">День недели</label>
                        <select name="day_of_week" class="form-control" style="padding: 8px; border-radius: 4px; border: 1px solid #ddd;" required>
                            <option value="1">Понедельник</option>
                            <option value="2">Вторник</option>
                            <option value="3">Среда</option>
                            <option value="4">Четверг</option>
                            <option value="5">Пятница</option>
                        </select>
                    </div>
                    
                    <div>
                        <label style="display: block; font-size: 13px; margin-bottom: 5px;">Начало</label>
                        <input type="time" name="time_start" class="form-control" style="padding: 8px; border-radius: 4px; border: 1px solid #ddd;" required>
                    </div>
                    
                    <div>
                        <label style="display: block; font-size: 13px; margin-bottom: 5px;">Конец</label>
                        <input type="time" name="time_end" class="form-control" style="padding: 8px; border-radius: 4px; border: 1px solid #ddd;" required>
                    </div>
                    
                    <div>
                        <label style="display: block; font-size: 13px; margin-bottom: 5px;">Кабинет/Зал</label>
                        <input type="text" name="room" class="form-control" placeholder="Напр. Зал" style="padding: 8px; border-radius: 4px; border: 1px solid #ddd; width: 100px;" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="padding: 9px 15px;">Добавить</button>
                </form>
            </div>

            <div class="card" style="padding: 0; overflow: hidden; background: #faf9f5;">
                <h3 style="padding: 20px; margin: 0; background: var(--secondary); border-bottom: 1px solid #eee; font-family: var(--font-heading); display: flex; justify-content: space-between; align-items: center;">
                    <a href="schedule.php?group_id=<?= $selected_group_id ?>&week=<?= $week_offset - 1 ?>" class="material-icons" style="cursor: pointer; text-decoration: none; color: inherit;">chevron_left</a>
                    <span style="font-size: 18px;"><?= htmlspecialchars($week_label) ?></span>
                    <a href="schedule.php?group_id=<?= $selected_group_id ?>&week=<?= $week_offset + 1 ?>" class="material-icons" style="cursor: pointer; text-decoration: none; color: inherit;">chevron_right</a>
                </h3>
                
                <?php if (empty($slots)): ?>
                <div style="padding: 20px; text-align: center; background: #fff8e1; border-bottom: 1px solid #eee;">
                    <p style="margin-bottom: 10px; color: #8f6d00;">На этой неделе пока нет занятий.</p>
                    <form method="post" action="<?= $form_action ?>">
                        <input type="hidden" name="action" value="copy_previous">
                        <input type="hidden" name="group_id" value="<?= $selected_group_id ?>">
                        <button type="submit" class="btn" style="background: #ffc107; color: #000; padding: 8px 16px;">
                            <span class="material-icons" style="vertical-align: middle; font-size: 18px; margin-right: 5px;">content_copy</span>
                            Скопировать с прошлой недели
                        </button>
                    </form>
                </div>
                <?php endif; ?>

                <div style="padding: 20px;">
                    <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 15px;">
                        <?php for ($d = 1; $d <= 5; $d++): ?>
                            <div style="background: #fff; border: 1px solid #ddd; border-radius: 8px; padding: 15px;">
                                <h4 style="text-align: center; border-bottom: 2px solid var(--btn-primary-bg); padding-bottom: 10px; margin-bottom: 15px;">
                                    <?= dayName($d) ?>
                                </h4>
                                
                                <?php if (empty($group_schedule[$d])): ?>
                                    <div style="text-align: center; color: #aaa; font-size: 13px;">Нет занятий</div>
                                <?php else: ?>
                                    <?php foreach ($group_schedule[$d] as $slot): ?>
                                        <div style="background-color: <?= $slot['program_color'] ?>20; border-left: 3px solid <?= $slot['program_color'] ?>; padding: 10px; border-radius: 4px; margin-bottom: 10px; position: relative;">
                                            <div style="font-weight: bold; font-size: 13px; margin-bottom: 5px;">
                                                <?= formatTime($slot['time_start']) ?> - <?= formatTime($slot['time_end']) ?>
                                            </div>
                                            <div style="font-size: 13px; margin-bottom: 5px;">
                                                <?= h($slot['program_name']) ?>
                                            </div>
                                            <div style="font-size: 11px; color: #666;">
                                                📍 <?= h($slot['room']) ?>
                                            </div>
                                            
                                            <form method="post" action="<?= $form_action ?>" style="position: absolute; top: 5px; right: 5px;" onsubmit="return confirm('Удалить занятие?');">
                                                <input type="hidden" name="action" value="delete_slot">
                                                <input type="hidden" name="slot_id" value="<?= $slot['id'] ?>">
                                                <input type="hidden" name="group_id" value="<?= $selected_group_id ?>">
                                                <button type="submit" style="background: none; border: none; color: #d32f2f; cursor: pointer; padding: 0;">
                                                    <span class="material-icons" style="font-size: 16px;">close</span>
                                                </button>
                                            </form>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="card" style="text-align: center; padding: 50px;">
                Сначала создайте хотя бы одну группу в разделе "Дети и группы".
            </div>
        <?php endif; ?>
    </main>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
