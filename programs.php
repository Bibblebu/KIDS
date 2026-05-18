<?php
require_once __DIR__ . '/functions.php';
require __DIR__ . '/includes/header.php';

$programs = getAllPrograms();
?>

<div class="container" style="padding: 60px 20px;">
    <div style="text-align: center; max-width: 800px; margin: 0 auto 60px;">
        <h1 style="font-family: var(--font-heading); color: var(--dark); margin-bottom: 20px; font-size: 42px;">Наши программы обучения</h1>
        <p style="font-size: 18px; color: #666;">
            Мы разработали комплексные образовательные программы для всестороннего развития вашего ребенка. Все занятия ведут профильные педагоги с большим стажем работы.
        </p>
    </div>

    <?php if (empty($programs)): ?>
        <p style="text-align: center; color: #888; font-size: 18px;">В данный момент нет активных программ.</p>
    <?php else: ?>
        <div class="prog-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px;">
            <?php foreach ($programs as $p): ?>
                <div class="card" style="padding: 30px; display: flex; flex-direction: column; transition: transform 0.3s; border-top: 5px solid <?= $p['color'] ?>;">
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                        <div style="background-color: <?= $p['color'] ?>; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <span class="material-icons" style="color: #fff; font-size: 30px;"><?= h($p['icon']) ?></span>
                        </div>
                        <h3 style="font-size: 22px; font-family: var(--font-heading); margin: 0;"><?= h($p['name']) ?></h3>
                    </div>
                    
                    <div style="background: <?= $p['color'] ?>20; color: #333; padding: 5px 12px; border-radius: 20px; font-size: 13px; font-weight: bold; align-self: flex-start; margin-bottom: 20px;">
                        <?= h($p['category']) ?>
                    </div>
                    
                    <p style="color: #555; line-height: 1.6; font-size: 16px; flex-grow: 1;">
                        <?= h($p['description']) ?>
                    </p>
                    
                    <div style="margin-top: 25px; pt-3; border-top: 1px dashed #ddd; padding-top: 15px;">
                        <a href="schedule.php" style="color: <?= $p['color'] ?>; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 5px; filter: brightness(0.8);">
                            Смотреть расписание <span class="material-icons" style="font-size: 18px;">arrow_forward</span>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
}
</style>

<?php require __DIR__ . '/includes/footer.php'; ?>
