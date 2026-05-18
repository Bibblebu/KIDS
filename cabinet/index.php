<?php
require_once __DIR__ . '/../functions.php';
requireLogin();

$user = getCurrentUser();
$children = getChildrenByUser($user['id']);

require __DIR__ . '/../includes/header.php';
?>

<div class="container cabinet-layout">
    <aside class="sidebar">
        <h3 style="margin-bottom: 20px; font-family: var(--font-heading); color: var(--btn-primary-bg);">Личный кабинет</h3>
        <nav class="sidebar-menu">
            <a href="index.php" class="active"><span class="material-icons">home</span> Главная</a>
            <a href="children.php"><span class="material-icons">face</span> Мои дети</a>
            <a href="absences.php"><span class="material-icons">sick</span> Отметить отсутствие</a>
            <a href="history.php"><span class="material-icons">history</span> История посещений</a>
            <a href="recommendations.php"><span class="material-icons">auto_awesome</span> Рекомендации</a>
            <a href="<?= SITE_URL ?>/logout.php" style="color: #d32f2f; margin-top: 20px;"><span class="material-icons">logout</span> Выйти</a>
        </nav>
    </aside>
    
    <main class="cabinet-content">
        <div class="card mb-4" style="background-color: var(--secondary); color: #1a4b77;">
            <h2>Добро пожаловать, <?= h($user['full_name']) ?>!</h2>
            <p>В личном кабинете вы можете управлять профилями ваших детей, отслеживать их занятия и отмечать отсутствие по болезни.</p>
        </div>
        
        <?php if (empty($children)): ?>
            <div class="alert" style="background-color: #fff3cd; color: #856404;">
                У вас пока не добавлен ни один ребенок. <br>
                <a href="children.php" class="btn btn-primary mt-2" style="margin-top: 10px;">Добавить ребенка</a>
            </div>
        <?php else: ?>
            <h3 class="mb-3" style="font-family: var(--font-heading);">Ваши дети и текущие занятия</h3>
            
            <div class="children-grid">
                <?php foreach ($children as $child): ?>
                    <div class="card" style="padding: 25px; border: 1px solid #eee;">
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                            <div style="width: 50px; height: 50px; background: var(--tertiary); border-radius: 50%; display: flex; justify-content: center; align-items: center; color: #4a2b37;">
                                <span class="material-icons" style="font-size: 30px;">child_care</span>
                            </div>
                            <div>
                                <h4 style="font-size: 18px; margin:0;"><?= h($child['full_name']) ?></h4>
                                <span style="font-size: 12px; color: #666;">Группа: <?= h($child['group_name'] ?: 'Не указана') ?></span>
                            </div>
                        </div>
                        
                        <?php 
                        $enrollments = getEnrollmentsByChild($child['id']);
                        if (empty($enrollments)): 
                        ?>
                            <p style="font-size: 14px; color: #888;">Ребенок пока не записан ни на одно занятие.</p>
                        <?php else: ?>
                            <ul style="list-style: none; margin: 0; padding: 0; font-size: 14px;">
                                <?php foreach ($enrollments as $en): ?>
                                    <li style="margin-bottom: 8px; padding-bottom: 8px; border-bottom: 1px dashed #eee;">
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background-color: <?= $en['program_color'] ?>;"></span>
                                            <strong><?= h($en['program_name']) ?></strong>
                                        </div>
                                        <div style="color: #666; margin-left: 20px; font-size: 12px;">
                                            <?= dayNameShort($en['day_of_week']) ?>, <?= formatTime($en['time_start']) ?> - <?= formatTime($en['time_end']) ?> (<?= h($en['room']) ?>)
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($children)): ?>
        <!-- Тизер рекомендаций -->
        <a href="recommendations.php" style="text-decoration: none; display: block; margin-top: 28px;">
            <div style="
                background: linear-gradient(135deg,#1a4b77 0%,#2d7dd2 60%,#4fc3f7 100%);
                border-radius: 18px;
                padding: 28px 32px;
                color: #fff;
                display: flex;
                align-items: center;
                gap: 22px;
                transition: transform .25s, box-shadow .25s;
                box-shadow: 0 6px 20px rgba(45,125,210,.35);
            " onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 12px 32px rgba(45,125,210,.45)'"
               onmouseout="this.style.transform='';this.style.boxShadow='0 6px 20px rgba(45,125,210,.35)'">
                <span class="material-icons" style="font-size: 48px; opacity: .9;">auto_awesome</span>
                <div>
                    <div style="font-size: 19px; font-weight: 700; margin-bottom: 5px; font-family: var(--font-heading);">Проверьте рекомендации для вашего ребёнка</div>
                    <div style="opacity: .85; font-size: 14px; line-height: 1.5;">Наш алгоритм проанализирует текущие занятия и подберёт программы для гармоничного развития.</div>
                    <?php
                    $hi = getHarmonyIndex($children[0]['id']);
                    $hiColor = $hi >= 80 ? '#86efac' : ($hi >= 50 ? '#fcd34d' : '#fca5a5');
                    ?>
                    <div style="margin-top: 12px; display: flex; align-items: center; gap: 10px;">
                        <div style="flex: 1; height: 6px; background: rgba(255,255,255,.2); border-radius: 99px; max-width: 200px;">
                            <div style="width: <?= $hi ?>%; height: 100%; border-radius: 99px; background: <?= $hiColor ?>; transition: width 1s ease;"></div>
                        </div>
                        <span style="font-size: 13px; font-weight: 700; color: <?= $hiColor ?>">Индекс гармонии: <?= $hi ?>%</span>
                    </div>
                </div>
                <span class="material-icons" style="margin-left: auto; font-size: 28px; opacity: .7;">arrow_forward</span>
            </div>
        </a>
        <?php endif; ?>
    </main>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
