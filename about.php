<?php
require_once __DIR__ . '/functions.php';
require __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 60px 20px;">
    <h1 style="font-family: var(--font-heading); color: var(--dark); margin-bottom: 30px; font-size: 42px; text-align: center;">О нашем детском саде</h1>
    
    <div class="about-grid" style="align-items: center; margin-bottom: 60px;">
        <div>
            <h2 style="font-family: var(--font-heading); color: var(--btn-primary-bg); margin-bottom: 20px;">Добро пожаловать в МАДОУ №128!</h2>
            <p style="font-size: 18px; line-height: 1.6; color: #555; margin-bottom: 20px;">
                Наш детский сад — это не просто место, где ребенок проводит время, пока родители на работе. Это настоящая страна чудес, где каждый день наполнен новыми открытиями, смехом и творчеством.
            </p>
            <p style="font-size: 18px; line-height: 1.6; color: #555; margin-bottom: 20px;">
                Мы создаем максимально комфортную, безопасную и поддерживающую среду для гармоничного развития личности каждого малыша. Наши воспитатели — это чуткие профессионалы, которые умеют найти подход к каждому ребенку, разглядеть его таланты и помочь им раскрыться.
            </p>
            <div style="background-color: var(--secondary); padding: 25px; border-radius: 12px; border-left: 5px solid var(--btn-primary-bg);">
                <p style="margin: 0; font-size: 18px; color: #333; font-style: italic;">
                    «Мы верим, что дети должны расти в атмосфере любви, уважения и свободы самовыражения. Только так можно воспитать счастливых и уверенных в себе людей!»
                </p>
            </div>
        </div>
        <div style="position: relative;">
            <div style="width: 100%; padding-top: 100%; background: var(--tertiary); border-radius: 50%; overflow: hidden; position: relative;">
                <img src="assets/images/kindergarten_kids_playing.png" alt="Children playing" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div class="about-badge" style="position: absolute; bottom: 10%; right: 0; background: #fff; padding: 15px 25px; border-radius: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 15px;">
                <span class="material-icons" style="color: #4CAF50; font-size: 32px;">verified</span>
                <div>
                    <div style="font-weight: bold; font-size: 18px;">20+ лет</div>
                    <div style="color: #666; font-size: 14px;">опыта работы с детьми</div>
                </div>
            </div>
        </div>
    </div>

    <div style="margin-top: 80px;">
        <h2 style="font-family: var(--font-heading); text-align: center; margin-bottom: 40px; font-size: 32px;">Наша инфраструктура</h2>
        <div class="infra-grid">
            <div class="card" style="text-align: center; padding: 40px 20px;">
                <span class="material-icons" style="font-size: 48px; color: #e91e63; margin-bottom: 15px;">restaurant</span>
                <h3 style="margin-bottom: 15px;">Здоровое питание</h3>
                <p style="color: #666;">5-разовое сбалансированное питание, приготовленное на нашей собственной кухне с учетом всех детских потребностей.</p>
            </div>
            <div class="card" style="text-align: center; padding: 40px 20px;">
                <span class="material-icons" style="font-size: 48px; color: #4CAF50; margin-bottom: 15px;">park</span>
                <h3 style="margin-bottom: 15px;">Зеленая территория</h3>
                <p style="color: #666;">Огромная огороженная парковая зона с современными игровыми комплексами и теневыми навесами для прогулок на свежем воздухе.</p>
            </div>
            <div class="card" style="text-align: center; padding: 40px 20px;">
                <span class="material-icons" style="font-size: 48px; color: #2196F3; margin-bottom: 15px;">security</span>
                <h3 style="margin-bottom: 15px;">Безопасность</h3>
                <p style="color: #666;">Закрытая территория с видеонаблюдением, пропускным режимом и современной системой пожарной безопасности.</p>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
