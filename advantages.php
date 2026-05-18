<?php
require_once __DIR__ . '/functions.php';
require __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 60px 20px;">
    <div style="text-align: center; max-width: 800px; margin: 0 auto 60px;">
        <h1 style="font-family: var(--font-heading); color: var(--dark); margin-bottom: 20px; font-size: 42px;">Почему родители выбирают нас?</h1>
        <p style="font-size: 18px; color: #666;">
            Мы стремимся стать лучшим местом для дошкольного развития вашего ребенка. Вот несколько причин, почему более 500 семей доверяют нам самое ценное.
        </p>
    </div>

    <div class="advantages-grid">
        <div style="background: #fce4ec; padding: 40px; border-radius: 20px; position: relative; overflow: hidden;">
            <div style="position: absolute; right: -20px; top: -20px; opacity: 0.1;">
                <span class="material-icons" style="font-size: 150px;">groups</span>
            </div>
            <h3 style="font-family: var(--font-heading); font-size: 24px; margin-bottom: 15px; display: flex; align-items: center; gap: 15px;">
                <span class="material-icons" style="color: #c2185b; background: #fff; padding: 10px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">groups</span>
                Маленькие группы
            </h3>
            <p style="font-size: 16px; line-height: 1.6; color: #555;">
                В наших группах не более 8-12 детей. Это позволяет воспитателю уделить максимум внимания каждому ребенку, вовремя заметить его успехи или трудности, а также обеспечить высокий уровень безопасности. Мы за индивидуальный подход!
            </p>
        </div>

        <div style="background: var(--secondary); padding: 40px; border-radius: 20px; position: relative; overflow: hidden;">
            <div style="position: absolute; right: -20px; top: -20px; opacity: 0.1;">
                <span class="material-icons" style="font-size: 150px;">toys</span>
            </div>
            <h3 style="font-family: var(--font-heading); font-size: 24px; margin-bottom: 15px; display: flex; align-items: center; gap: 15px;">
                <span class="material-icons" style="color: #4CAF50; background: #fff; padding: 10px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">toys</span>
                Игровой формат обучения
            </h3>
            <p style="font-size: 16px; line-height: 1.6; color: #555;">
                Дети лучше всего познают мир через игру. Наши занятия построены так, чтобы ребенок даже не замечал, что он учится. Комфортная среда и увлекательные задания развивают креативность и любовь к знаниям с ранних лет.
            </p>
        </div>

        <div style="background: #e3f2fd; padding: 40px; border-radius: 20px; position: relative; overflow: hidden;">
            <div style="position: absolute; right: -20px; top: -20px; opacity: 0.1;">
                <span class="material-icons" style="font-size: 150px;">school</span>
            </div>
            <h3 style="font-family: var(--font-heading); font-size: 24px; margin-bottom: 15px; display: flex; align-items: center; gap: 15px;">
                <span class="material-icons" style="color: #1976D2; background: #fff; padding: 10px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">school</span>
                Адаптация к школе
            </h3>
            <p style="font-size: 16px; line-height: 1.6; color: #555;">
                Мы обеспечиваем плавную подготовку к школьной жизни. Ребенок учится самостоятельности, работе в коллективе, умению слушать учителя и концентрироваться на задачах. Наши выпускники идут в первый класс с уверенностью!
            </p>
        </div>

        <div style="background: #fff3e0; padding: 40px; border-radius: 20px; position: relative; overflow: hidden;">
            <div style="position: absolute; right: -20px; top: -20px; opacity: 0.1;">
                <span class="material-icons" style="font-size: 150px;">medical_services</span>
            </div>
            <h3 style="font-family: var(--font-heading); font-size: 24px; margin-bottom: 15px; display: flex; align-items: center; gap: 15px;">
                <span class="material-icons" style="color: #F57C00; background: #fff; padding: 10px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">medical_services</span>
                Медицинское сопровождение
            </h3>
            <p style="font-size: 16px; line-height: 1.6; color: #555;">
                В садике постоянно присутствует квалифицированный медицинский работник. Мы строго следим за температурным режимом, проветриванием, кварцеванием помещений и общим самочувствием каждого малыша.
            </p>
        </div>
    </div>
    
    <div style="text-align: center; margin-top: 40px;">
        <a href="login.php" class="btn btn-primary" style="font-size: 18px; padding: 15px 40px;">Записать ребенка к нам</a>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
