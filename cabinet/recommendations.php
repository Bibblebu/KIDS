<?php
require_once __DIR__ . '/../functions.php';
requireLogin();

$user     = getCurrentUser();
$children = getChildrenByUser($user['id']);

// Собираем данные по каждому ребёнку
$childData = [];
foreach ($children as $child) {
    $childData[$child['id']] = [
        'child'           => $child,
        'harmony'         => getHarmonyIndex($child['id']),
        'recommendations' => getRecommendationsForChild($child['id']),
        'categoryMap'     => getChildCategoryMap($child['id']),
    ];
}

$allCategories = getAllCategories();

require __DIR__ . '/../includes/header.php';
?>

<style>
/* =============================================
   Умный Рекомендатор — стили
   ============================================= */
.rec-page {
    padding: 40px 16px 80px;
}

/* Шапка страницы */
.rec-hero {
    background: linear-gradient(135deg, #1a4b77 0%, #2d7dd2 60%, #4fc3f7 100%);
    border-radius: 24px;
    padding: 40px 48px;
    color: #fff;
    margin-bottom: 40px;
    display: flex;
    align-items: center;
    gap: 32px;
    position: relative;
    overflow: hidden;
}
.rec-hero::before {
    content: '';
    position: absolute;
    top: -60px; right: -60px;
    width: 280px; height: 280px;
    background: rgba(255,255,255,.08);
    border-radius: 50%;
}
.rec-hero-icon {
    font-size: 72px !important;
    opacity: .9;
    flex-shrink: 0;
}
.rec-hero h1 { font-size: 30px; margin: 0 0 8px; font-family: var(--font-heading); }
.rec-hero p  { margin: 0; opacity: .85; font-size: 15px; line-height: 1.6; }
.rec-badge {
    background: rgba(255,255,255,.2);
    border: 1px solid rgba(255,255,255,.35);
    backdrop-filter: blur(6px);
    border-radius: 50px;
    padding: 6px 20px;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: .5px;
    display: inline-block;
    margin-top: 14px;
}

/* Табы выбора ребёнка */
.child-tabs {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 36px;
}
.child-tab {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 22px;
    border-radius: 50px;
    border: 2px solid #e0e0e0;
    background: #fff;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    color: #555;
    transition: all .25s;
    user-select: none;
}
.child-tab.active,
.child-tab:hover {
    border-color: #2d7dd2;
    background: #2d7dd2;
    color: #fff;
    box-shadow: 0 4px 14px rgba(45,125,210,.35);
}
.child-tab .material-icons { font-size: 20px; }

/* Панель ребёнка */
.child-panel { display: none; }
.child-panel.active { display: block; }

/* Сетка верхних метрик */
.metrics-row {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 20px;
    margin-bottom: 36px;
}
.metric-card {
    background: #fff;
    border-radius: 18px;
    padding: 24px 28px;
    box-shadow: 0 2px 16px rgba(0,0,0,.07);
    border: 1px solid #f0f0f0;
    display: flex;
    align-items: center;
    gap: 18px;
}
.metric-icon {
    width: 54px; height: 54px;
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.metric-icon .material-icons { font-size: 28px; color: #fff; }
.metric-label { font-size: 13px; color: #888; margin-bottom: 4px; }
.metric-value { font-size: 28px; font-weight: 700; color: #1a2b3c; line-height: 1; }
.metric-sub   { font-size: 12px; color: #aaa; margin-top: 4px; }

/* Индекс гармонии — круговая визуализация */
.harmony-section {
    background: #fff;
    border-radius: 20px;
    padding: 32px 36px;
    box-shadow: 0 2px 16px rgba(0,0,0,.07);
    margin-bottom: 36px;
    display: flex;
    gap: 40px;
    align-items: center;
}
.harmony-ring-wrap {
    position: relative;
    flex-shrink: 0;
    width: 160px; height: 160px;
}
.harmony-ring-wrap svg { transform: rotate(-90deg); }
.harmony-ring-bg  { fill: none; stroke: #f0f0f0; stroke-width: 12; }
.harmony-ring-fg  { fill: none; stroke-width: 12; stroke-linecap: round; transition: stroke-dashoffset 1.2s ease; }
.harmony-label {
    position: absolute;
    inset: 0;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    text-align: center;
}
.harmony-pct   { font-size: 26px; font-weight: 800; color: #1a2b3c; line-height: 1; }
.harmony-sub   { font-size: 11px; color: #999; margin-top: 4px; }
.harmony-info { flex: 1; }
.harmony-info h3 { font-size: 20px; font-family: var(--font-heading); color: #1a2b3c; margin: 0 0 10px; }
.harmony-info p  { font-size: 14px; color: #666; line-height: 1.7; margin: 0 0 16px; }

/* Полоска категорий */
.cat-bars { display: flex; flex-direction: column; gap: 10px; }
.cat-bar-row { display: flex; align-items: center; gap: 12px; font-size: 13px; }
.cat-bar-label { width: 110px; min-width: 70px; color: #555; text-align: right; flex-shrink: 0; font-weight: 500; word-break: break-word; white-space: normal; line-height: 1.3; }
.cat-bar-track {
    flex: 1; height: 8px; background: #f0f0f0; border-radius: 99px; overflow: hidden;
}
.cat-bar-fill {
    height: 100%; border-radius: 99px;
    transition: width 1s ease;
}
.cat-bar-zero .cat-bar-fill { width: 0; }
.cat-bar-status { width: 24px; text-align: center; flex-shrink: 0; }
.cat-bar-status .material-icons { font-size: 16px; }

/* Блок рекомендаций */
.rec-section-title {
    font-size: 22px;
    font-family: var(--font-heading);
    color: #1a2b3c;
    margin: 0 0 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.rec-section-title .material-icons { color: #f59e0b; font-size: 26px; }

.rec-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}
.rec-card {
    background: #fff;
    border-radius: 20px;
    padding: 26px;
    box-shadow: 0 2px 16px rgba(0,0,0,.07);
    border: 1px solid #f0f0f0;
    border-left: 5px solid #e0e0e0;
    transition: transform .25s, box-shadow .25s;
}
.rec-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 30px rgba(0,0,0,.12);
}
.rec-card.missing  { border-left-color: #ef4444; }
.rec-card.thin     { border-left-color: #f59e0b; }

.rec-cat-badge {
    display: inline-flex; align-items: center; gap: 6px;
    border-radius: 8px; padding: 4px 12px; font-size: 12px; font-weight: 700;
    letter-spacing: .3px; margin-bottom: 14px;
}
.rec-cat-badge.missing { background: #fef2f2; color: #dc2626; }
.rec-cat-badge.thin    { background: #fffbeb; color: #d97706; }
.rec-cat-badge .material-icons { font-size: 14px; }

.rec-card h4 { font-size: 16px; margin: 0 0 6px; color: #1a2b3c; }
.rec-card p  { font-size: 13px; color: #666; line-height: 1.6; margin: 0 0 16px; }

.rec-programs { display: flex; flex-direction: column; gap: 8px; }
.rec-prog-item {
    display: flex; align-items: center; gap: 12px;
    background: #f8f9fc;
    border-radius: 12px;
    padding: 10px 14px;
    text-decoration: none;
    color: inherit;
    transition: background .2s;
}
.rec-prog-item:hover { background: #eef3fb; }
.rec-prog-dot {
    width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0;
}
.rec-prog-name { font-size: 14px; font-weight: 600; flex: 1; }
.rec-prog-cat  { font-size: 11px; color: #aaa; }
.rec-prog-arrow .material-icons { font-size: 16px; color: #bbb; }

/* Всё хорошо */
.all-good {
    text-align: center;
    padding: 60px 40px;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 2px 16px rgba(0,0,0,.07);
}
.all-good .material-icons { font-size: 64px; color: #22c55e; margin-bottom: 16px; }
.all-good h3 { font-size: 22px; color: #1a2b3c; margin: 0 0 10px; }
.all-good p  { color: #666; font-size: 15px; }

/* Пустой кабинет */
.no-children {
    text-align: center; padding: 80px 40px;
    background: #fff; border-radius: 20px;
    box-shadow: 0 2px 16px rgba(0,0,0,.07);
}

@media (max-width: 768px) {
    .metrics-row { grid-template-columns: 1fr 1fr; }
    .harmony-section { flex-direction: column; }
    .cat-bar-label { width: auto; min-width: 60px; max-width: 80px; font-size: 10px; }
    .rec-hero { flex-direction: column; padding: 24px 20px; gap: 16px; }
    .rec-hero h1 { font-size: 22px; }
    .rec-hero-icon { font-size: 48px !important; }
    .metrics-row { gap: 12px; }
    .metric-card { padding: 18px 16px; gap: 12px; }
    .metric-value { font-size: 22px; }
    .harmony-section { padding: 24px 20px; gap: 24px; }
    .harmony-ring-wrap { width: 130px; height: 130px; }
    .harmony-ring-wrap svg { width: 130px; height: 130px; }
    .rec-grid { grid-template-columns: 1fr; }
    .rec-card { padding: 20px 18px; }
    .child-tabs { gap: 8px; }
    .child-tab { padding: 8px 16px; font-size: 13px; }
}
@media (max-width: 520px) {
    .metrics-row { grid-template-columns: 1fr; }
}
</style>

<div class="container cabinet-layout rec-page">
    <aside class="sidebar">
        <h3 style="margin-bottom: 20px; font-family: var(--font-heading); color: var(--btn-primary-bg);">Личный кабинет</h3>
        <nav class="sidebar-menu">
            <a href="index.php"><span class="material-icons">home</span> Главная</a>
            <a href="children.php"><span class="material-icons">face</span> Мои дети</a>
            <a href="absences.php"><span class="material-icons">sick</span> Отметить отсутствие</a>
            <a href="history.php"><span class="material-icons">history</span> История посещений</a>
            <a href="recommendations.php" class="active"><span class="material-icons">auto_awesome</span> Рекомендации</a>
            <a href="<?= SITE_URL ?>/logout.php" style="color: #d32f2f; margin-top: 20px;"><span class="material-icons">logout</span> Выйти</a>
        </nav>
    </aside>

    <main class="cabinet-content">
        <!-- Герой-шапка -->
        <div class="rec-hero">
            <span class="material-icons rec-hero-icon">auto_awesome</span>
            <div>
                <h1>Умный рекомендатор занятий</h1>
                <p>
                    Наш алгоритм анализирует текущие занятия каждого ребёнка,
                    выявляет «пробелы» в развитии и предлагает программы для
                    гармоничного роста всех ключевых навыков.
                </p>
                <span class="rec-badge">✦ На основе вашего расписания</span>
            </div>
        </div>

        <?php if (empty($children)): ?>
        <div class="no-children">
            <span class="material-icons" style="font-size:64px; color:#bbb; margin-bottom:16px;">child_care</span>
            <h3>Дети пока не добавлены</h3>
            <p>Добавьте ребёнка в личном кабинете, чтобы увидеть персональные рекомендации.</p>
            <a href="children.php" class="btn btn-primary" style="margin-top: 20px; display: inline-block;">Добавить ребёнка</a>
        </div>

        <?php else: ?>

        <!-- Табы выбора ребёнка -->
        <?php if (count($children) > 1): ?>
        <div class="child-tabs" id="childTabs">
            <?php foreach ($children as $i => $child): ?>
            <div class="child-tab <?= $i === 0 ? 'active' : '' ?>"
                 data-target="panel-<?= $child['id'] ?>">
                <span class="material-icons">child_care</span>
                <?= h($child['full_name']) ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Панели по каждому ребёнку -->
        <?php foreach ($children as $i => $child):
            $cid   = $child['id'];
            $data  = $childData[$cid];
            $hi    = $data['harmony'];
            $recs  = $data['recommendations'];
            $catMap = $data['categoryMap'];

            // Цвет кольца
            if ($hi >= 80)      $ringColor = '#22c55e';
            elseif ($hi >= 50)  $ringColor = '#f59e0b';
            else                $ringColor = '#ef4444';

            $circumference = 2 * 3.14159 * 64; // r=64
            $dashOffset    = $circumference * (1 - $hi / 100);

            $totalClasses  = array_sum($catMap);
            $totalCats     = count($allCategories);
            $coveredCats   = count($catMap);
        ?>
        <div class="child-panel <?= $i === 0 ? 'active' : '' ?>" id="panel-<?= $cid ?>">

            <!-- Метрики -->
            <div class="metrics-row">
                <div class="metric-card">
                    <div class="metric-icon" style="background: linear-gradient(135deg,#6366f1,#8b5cf6);">
                        <span class="material-icons">category</span>
                    </div>
                    <div>
                        <div class="metric-label">Охват направлений</div>
                        <div class="metric-value"><?= $coveredCats ?><span style="font-size:16px;color:#aaa;">/<?= $totalCats ?></span></div>
                        <div class="metric-sub">из доступных категорий</div>
                    </div>
                </div>
                <div class="metric-card">
                    <div class="metric-icon" style="background: linear-gradient(135deg,#06b6d4,#0ea5e9);">
                        <span class="material-icons">event_available</span>
                    </div>
                    <div>
                        <div class="metric-label">Занятий в неделю</div>
                        <div class="metric-value"><?= $totalClasses ?></div>
                        <div class="metric-sub">активных слотов</div>
                    </div>
                </div>
                <div class="metric-card">
                    <div class="metric-icon" style="background: linear-gradient(135deg,<?= $ringColor ?>,<?= $ringColor ?>bb);">
                        <span class="material-icons">tips_and_updates</span>
                    </div>
                    <div>
                        <div class="metric-label">Рекомендаций</div>
                        <div class="metric-value"><?= count($recs) ?></div>
                        <div class="metric-sub">область<?= count($recs) === 1 ? 'ь' : (count($recs) < 5 ? 'и' : 'ей') ?> для развития</div>
                    </div>
                </div>
            </div>

            <!-- Индекс гармонии -->
            <div class="harmony-section">
                <div class="harmony-ring-wrap">
                    <svg width="160" height="160" viewBox="0 0 160 160">
                        <circle class="harmony-ring-bg" cx="80" cy="80" r="64"/>
                        <circle class="harmony-ring-fg"
                            cx="80" cy="80" r="64"
                            stroke="<?= $ringColor ?>"
                            stroke-dasharray="<?= round($circumference, 2) ?>"
                            stroke-dashoffset="<?= round($dashOffset, 2) ?>"
                            id="ring-<?= $cid ?>"/>
                    </svg>
                    <div class="harmony-label">
                        <div class="harmony-pct" style="color: <?= $ringColor ?>;"><?= $hi ?>%</div>
                        <div class="harmony-sub">Гармония</div>
                    </div>
                </div>

                <div class="harmony-info">
                    <h3>Индекс гармоничного развития</h3>
                    <p>
                        <?php if ($hi === 100): ?>
                            Отлично! <?= h($child['full_name']) ?> охватывает <strong>все</strong> направления развития.
                            Продолжайте в том же духе — сбалансированный подход даёт наилучшие результаты.
                        <?php elseif ($hi >= 80): ?>
                            Очень хорошо! Большинство направлений охвачено.
                            Ниже мы подобрали несколько занятий для полного баланса.
                        <?php elseif ($hi >= 50): ?>
                            Хороший старт. Но есть направления, которые стоит добавить
                            для всестороннего развития <?= h($child['full_name']) ?>.
                        <?php else: ?>
                            Много областей развития пока не охвачено.
                            Посмотрите рекомендации ниже — они помогут выстроить
                            гармоничную программу для <?= h($child['full_name']) ?>.
                        <?php endif; ?>
                    </p>

                    <!-- Полосы категорий -->
                    <div class="cat-bars">
                        <?php
                        $barColors = ['#6366f1','#06b6d4','#f59e0b','#22c55e','#ef4444','#8b5cf6','#ec4899','#14b8a6'];
                        $ci = 0;
                        foreach ($allCategories as $cat):
                            $cnt     = $catMap[$cat] ?? 0;
                            $maxInCat = 5; // нормировка
                            $fillPct  = min(100, round($cnt / $maxInCat * 100));
                            $color    = $barColors[$ci % count($barColors)];
                            $ci++;
                        ?>
                        <div class="cat-bar-row">
                            <span class="cat-bar-label"><?= h($cat) ?></span>
                            <div class="cat-bar-track">
                                <div class="cat-bar-fill"
                                     style="width:<?= $fillPct ?>%; background:<?= $color ?>;"></div>
                            </div>
                            <span class="cat-bar-status">
                                <?php if ($cnt === 0): ?>
                                    <span class="material-icons" style="color:#ef4444;" title="Нет занятий">close</span>
                                <?php elseif ($cnt === 1): ?>
                                    <span class="material-icons" style="color:#f59e0b;" title="Мало">remove</span>
                                <?php else: ?>
                                    <span class="material-icons" style="color:#22c55e;" title="Хорошо">check</span>
                                <?php endif; ?>
                            </span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Карточки рекомендаций -->
            <?php if (empty($recs)): ?>
            <div class="all-good">
                <div><span class="material-icons">verified</span></div>
                <h3>Всё отлично!</h3>
                <p>Ребёнок занят во всех категориях. Продолжайте следить за прогрессом в разделе «История посещений».</p>
            </div>
            <?php else: ?>

            <h2 class="rec-section-title">
                <span class="material-icons">tips_and_updates</span>
                Персональные рекомендации
            </h2>

            <div class="rec-grid">
                <?php foreach ($recs as $rec):
                    $isMissing = $rec['is_missing'];
                    $badgeClass = $isMissing ? 'missing' : 'thin';
                    $badgeIcon  = $isMissing ? 'priority_high' : 'trending_up';
                    $badgeText  = $isMissing ? 'Не охвачено' : 'Слабое место';
                ?>
                <div class="rec-card <?= $badgeClass ?>">
                    <div class="rec-cat-badge <?= $badgeClass ?>">
                        <span class="material-icons"><?= $badgeIcon ?></span>
                        <?= h($rec['category']) ?> — <?= $badgeText ?>
                    </div>
                    <h4>Почему это важно?</h4>
                    <p><?= h($rec['reason']) ?></p>

                    <div class="rec-programs">
                        <?php foreach ($rec['programs'] as $prog): ?>
                        <a href="<?= SITE_URL ?>/programs.php" class="rec-prog-item">
                            <span class="rec-prog-dot" style="background: <?= h($prog['color']) ?>;"></span>
                            <div style="flex:1;">
                                <div class="rec-prog-name"><?= h($prog['name']) ?></div>
                                <div class="rec-prog-cat"><?= h($prog['category']) ?></div>
                            </div>
                            <span class="rec-prog-arrow"><span class="material-icons">arrow_forward_ios</span></span>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php endif; ?>
        </div><!-- /child-panel -->
        <?php endforeach; ?>

        <?php endif; ?>
    </main>
</div>

<script>
// Переключение табов
document.querySelectorAll('.child-tab').forEach(tab => {
    tab.addEventListener('click', () => {
        document.querySelectorAll('.child-tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.child-panel').forEach(p => p.classList.remove('active'));
        tab.classList.add('active');
        document.getElementById(tab.dataset.target).classList.add('active');
    });
});

// Анимация кольца при загрузке
window.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[id^="ring-"]').forEach(ring => {
        const final = ring.getAttribute('stroke-dashoffset');
        const total = ring.getAttribute('stroke-dasharray');
        ring.style.strokeDashoffset = total; // начальное (пустое)
        requestAnimationFrame(() => {
            ring.style.transition = 'stroke-dashoffset 1.4s cubic-bezier(.4,0,.2,1)';
            ring.style.strokeDashoffset = final;
        });
    });
});
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
