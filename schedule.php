<?php
require_once __DIR__ . '/functions.php';

$week_offset = isset($_GET['week']) ? (int)$_GET['week'] : 0;
$monday = new DateTime('Monday this week');
if ($week_offset !== 0) {
    $monday->modify(($week_offset > 0 ? '+' : '') . $week_offset . ' week');
}
$friday = clone $monday;
$friday->modify('+4 days');

$start_date_str = $monday->format('Y-m-d');
$end_date_str = $friday->format('Y-m-d');

$schedule = getWeekSchedule($start_date_str, $end_date_str);

$title = "Расписание занятий";
$subtitle = "Ознакомьтесь с планом занятий на текущую неделю. Мы заботимся о гармоничном развитии каждого ребенка.";

if (isLoggedIn() && $_SESSION['user_role'] === 'parent') {
    $children = getChildrenByUser($_SESSION['user_id']);
    $userGroupNames = [];
    $userGroupIds = [];
    foreach ($children as $child) {
        if (!empty($child['group_name'])) {
            $userGroupNames[] = $child['group_name'];
            $userGroupIds[] = $child['group_id'];
        }
    }
    
    if (!empty($userGroupNames)) {
        $unique_groups = array_unique($userGroupNames);
        $title = "Расписание группы «" . implode("», «", $unique_groups) . "»";
        $subtitle = "Персональное расписание для вашего ребенка.";
        
        // Filter schedule to only show the child's group slots
        $filtered_schedule = [];
        foreach ($schedule as $slot) {
            $slot_groups = array_map('trim', explode(',', $slot['group_names'] ?? ''));
            if (array_intersect($unique_groups, $slot_groups)) {
                $filtered_schedule[] = $slot;
            }
        }
        $schedule = $filtered_schedule;
    }
}

$scheduleByDay = [];
foreach ($schedule as $slot) {
    $scheduleByDay[$slot['day_of_week']][] = $slot;
}

$months = ['', 'янв', 'фев', 'мар', 'апр', 'мая', 'июн', 'июл', 'авг', 'сен', 'окт', 'ноя', 'дек'];
$date_range = $monday->format('j') . ' ' . $months[(int)$monday->format('n')] . ' — ' . $friday->format('j') . ' ' . $months[(int)$friday->format('n')];
$week_label = $week_offset === 0 ? "Текущая неделя ($date_range)" : $date_range;

require __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 40px 0;">
    <div style="text-align: center; margin-bottom: 40px;">
        <h1 style="font-family: var(--font-heading); font-size: 42px; margin-bottom: 15px;"><?= h($title) ?></h1>
        <p style="color: #666;"><?= h($subtitle) ?></p>
    </div>

    <div class="card" style="background-color: #faf9f5;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; font-weight: 600; font-size: 18px;">
            <a href="?week=<?= $week_offset - 1 ?>" class="material-icons" style="cursor: pointer; text-decoration: none; color: inherit;">chevron_left</a>
            <span><?= htmlspecialchars($week_label) ?></span>
            <a href="?week=<?= $week_offset + 1 ?>" class="material-icons" style="cursor: pointer; text-decoration: none; color: inherit;">chevron_right</a>
        </div>

        <div style="overflow-x: auto;">
            <table class="schedule-table">
                <thead style="background-color: #e8e6db;">
                    <tr>
                        <th class="time-col" style="background-color: transparent;">ВРЕМЯ</th>
                        <?php for($d=1; $d<=5; $d++): ?>
                            <th>
                                <div style="font-size: 18px;"><?= dayName($d) ?></div>
                            </th>
                        <?php endfor; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $times = [];
                    foreach ($schedule as $slot) {
                        $times[$slot['time_start']] = formatTime($slot['time_start']) . ' - ' . formatTime($slot['time_end']);
                    }
                    ksort($times);
                    
                    foreach ($times as $timeStart => $timeFormatted): 
                    ?>
                        <tr>
                            <td class="time-col"><?= $timeFormatted ?></td>
                            <?php for($d=1; $d<=5; $d++): ?>
                                <td>
                                    <?php 
                                    if (isset($scheduleByDay[$d])) {
                                        foreach ($scheduleByDay[$d] as $slot) {
                                            if ($slot['time_start'] === $timeStart) {
                                                ?>
                                                <div class="slot-card" style="background-color: <?= $slot['program_color'] ?>40;">
                                                    <div class="slot-title"><?= h($slot['program_name']) ?></div>
                                                    <div class="slot-meta" style="color: #555;">
                                                        <span class="material-icons" style="font-size: 14px;">room</span> <?= h($slot['room']) ?>
                                                    </div>
                                                    <?php if (!empty($slot['group_names'])): ?>
                                                    <div class="slot-meta" style="color: #555; margin-top: 5px; font-weight: 500;">
                                                        <span class="material-icons" style="font-size: 14px;">groups</span> <?= h($slot['group_names']) ?>
                                                    </div>
                                                    <?php endif; ?>
                                                </div>
                                                <?php
                                            }
                                        }
                                    } else {
                                        // Empty slot
                                    }
                                    ?>
                                </td>
                            <?php endfor; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <p style="text-align: center; margin-top: 20px; font-size: 12px; color: #888;">
            * В расписании возможны незначительные изменения.
        </p>
    </div>
    

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
