<?php
require_once __DIR__ . '/functions.php';
require __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="container hero" id="hero">
    <div class="hero-content">
        <div class="hero-tag">ПОДГОТОВКА К ШКОЛЕ</div>
        <h1 class="hero-title">Готовим малышей к школе!<br>Учим:</h1>
        <h1 class="hero-title"><span class="hero-highlight">считать, писать, читать и рисовать</span></h1>
        
        <p class="hero-desc">
            Переход из детского сада в школу — один из самых важных этапов в жизни вашего ребенка. Это время новых открытий, больших достижений и, конечно, волнений. Наша главная задача — сделать этот путь плавным, уверенным и наполненным радостью познания.
        </p>
        
        <div class="hero-actions">
            <a href="about.php" class="btn btn-primary">Узнать подробнее</a>
            <a href="schedule.php" class="btn btn-outline">Расписание</a>
        </div>
    </div>
    
    <div class="hero-image-wrapper">
        <img src="assets/images/kids_playing.png" alt="Дети играют в детском саду" class="hero-image">
        <div class="hero-badge">
            <div class="hero-badge-icon">
                <span class="material-icons">auto_awesome</span>
            </div>
            <div>
                <strong style="display: block; font-size: 14px; font-family: var(--font-heading);">Творческий подход</strong>
                <span style="font-size: 12px; color: #666;">к каждому ребенку</span>
            </div>
        </div>
    </div>
</section>

<!-- Quick Links Section instead of full content -->
<section class="container" style="padding: 60px 20px; text-align: center;">
    <h2 style="font-family: var(--font-heading); margin-bottom: 40px; font-size: 32px;">МАДОУ №128 — Лучшее место для вашего ребенка</h2>
    
    <div class="quick-links-grid">
        <div class="card" style="padding: 40px 20px; transition: transform 0.3s; border-bottom: 4px solid var(--btn-primary-bg);">
            <span class="material-icons" style="font-size: 48px; color: var(--btn-primary-bg); margin-bottom: 20px;">info</span>
            <h3 style="font-family: var(--font-heading); margin-bottom: 15px; font-size: 22px;">О нашем садике</h3>
            <p style="color: #666; margin-bottom: 20px;">Узнайте больше о нашей философии, инфраструктуре и педагогическом составе.</p>
            <a href="about.php" class="btn btn-outline">Подробнее</a>
        </div>
        
        <div class="card" style="padding: 40px 20px; transition: transform 0.3s; border-bottom: 4px solid #4CAF50;">
            <span class="material-icons" style="font-size: 48px; color: #4CAF50; margin-bottom: 20px;">star</span>
            <h3 style="font-family: var(--font-heading); margin-bottom: 15px; font-size: 22px;">Почему мы?</h3>
            <p style="color: #666; margin-bottom: 20px;">500+ семей доверяют нам. Посмотрите, какие уникальные условия мы создаем для детей.</p>
            <a href="advantages.php" class="btn btn-outline" style="border-color: #4CAF50; color: #4CAF50;">Наши преимущества</a>
        </div>
        
        <div class="card" style="padding: 40px 20px; transition: transform 0.3s; border-bottom: 4px solid #1976D2;">
            <span class="material-icons" style="font-size: 48px; color: #1976D2; margin-bottom: 20px;">school</span>
            <h3 style="font-family: var(--font-heading); margin-bottom: 15px; font-size: 22px;">Программы развития</h3>
            <p style="color: #666; margin-bottom: 20px;">От творчества до подготовки к школе. Всестороннее развитие талантов каждого малыша.</p>
            <a href="programs.php" class="btn btn-outline" style="border-color: #1976D2; color: #1976D2;">Посмотреть программы</a>
        </div>
    </div>
</section>

<style>
.card:hover {
    transform: translateY(-5px);
}
</style>

<?php require __DIR__ . '/includes/footer.php'; ?>
