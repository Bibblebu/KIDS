<?php
require_once __DIR__ . '/functions.php';
require __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 60px 20px; max-width: 800px; margin: 0 auto; text-align: center;">
    <h1 style="font-family: var(--font-heading); color: var(--dark); margin-bottom: 30px; font-size: 42px;">Документы</h1>
    
    <div class="card" style="padding: 40px; text-align: left;">
        <p style="font-size: 18px; color: #555; margin-bottom: 20px;">Здесь будут размещены официальные документы, лицензии и уставы МАДОУ №128.</p>
        <ul style="list-style: none; padding: 0;">
            <li style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
                <span class="material-icons" style="vertical-align: middle; color: #1976D2; margin-right: 10px;">description</span>
                <a href="<?= SITE_URL ?>/doc_ustav.php" style="color: #333; text-decoration: none; font-weight: bold; transition: color 0.3s;" onmouseover="this.style.color='#1976D2'" onmouseout="this.style.color='#333'">Устав образовательной организации</a>
            </li>
            <li style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
                <span class="material-icons" style="vertical-align: middle; color: #1976D2; margin-right: 10px;">verified</span>
                <a href="<?= SITE_URL ?>/doc_license.php" style="color: #333; text-decoration: none; font-weight: bold; transition: color 0.3s;" onmouseover="this.style.color='#1976D2'" onmouseout="this.style.color='#333'">Лицензия на осуществление образовательной деятельности</a>
            </li>
            <li style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
                <span class="material-icons" style="vertical-align: middle; color: #1976D2; margin-right: 10px;">assignment</span>
                <a href="<?= SITE_URL ?>/assets/doc/Otchet_2_1753952909.pdf" download
                   style="color: #333; text-decoration: none; font-weight: bold; transition: color 0.3s;"
                   onmouseover="this.style.color='#1976D2'" onmouseout="this.style.color='#333'">Приказ</a>
            </li>
            <li style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
                <span class="material-icons" style="vertical-align: middle; color: #1976D2; margin-right: 10px;">fact_check</span>
                <a href="<?= SITE_URL ?>/assets/doc/Licen_05.03.2026_1772704766.pdf" download
                   style="color: #333; text-decoration: none; font-weight: bold; transition: color 0.3s;"
                   onmouseover="this.style.color='#1976D2'" onmouseout="this.style.color='#333'">Выписка</a>
            </li>
        </ul>

    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
