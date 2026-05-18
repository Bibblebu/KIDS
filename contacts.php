<?php
require_once __DIR__ . '/functions.php';
require __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 60px 20px; max-width: 860px; margin: 0 auto;">
    <h1 style="font-family: var(--font-heading); color: var(--dark); margin-bottom: 10px; font-size: 42px; text-align: center;">Контакты</h1>
    <p style="text-align: center; color: #777; font-size: 17px; margin-bottom: 40px;">Мы всегда рады ответить на ваши вопросы</p>

    <div class="card" style="padding: 0; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 40px rgba(0,0,0,.06);">

        <!-- Адрес -->
        <div style="display: flex; align-items: flex-start; gap: 20px; padding: 32px 40px; border-bottom: 1px solid #f0f0f0;">
            <div style="width: 52px; height: 52px; background: #e8f5e9; border-radius: 14px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <span class="material-icons" style="font-size: 28px; color: #4CAF50;">location_on</span>
            </div>
            <div>
                <strong style="display: block; font-size: 13px; text-transform: uppercase; letter-spacing: .8px; color: #999; margin-bottom: 6px;">Адрес</strong>
                <span style="color: #333; font-size: 17px; line-height: 1.5;">
                    Владимирская область, город Владимир,<br>
                    ул. Соколова-Соколенка, д. 16а
                </span>
            </div>
        </div>

        <!-- Телефоны -->
        <div style="display: flex; align-items: flex-start; gap: 20px; padding: 32px 40px; border-bottom: 1px solid #f0f0f0;">
            <div style="width: 52px; height: 52px; background: #e3f2fd; border-radius: 14px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <span class="material-icons" style="font-size: 28px; color: #2196F3;">phone</span>
            </div>
            <div>
                <strong style="display: block; font-size: 13px; text-transform: uppercase; letter-spacing: .8px; color: #999; margin-bottom: 6px;">Телефоны</strong>
                <a href="tel:+74922210647" style="display: block; color: #333; font-size: 17px; text-decoration: none; margin-bottom: 4px;"
                   onmouseover="this.style.color='#2196F3'" onmouseout="this.style.color='#333'">
                    +7 (4922) 21-06-47
                </a>
                <a href="tel:+74922210686" style="display: block; color: #333; font-size: 17px; text-decoration: none;"
                   onmouseover="this.style.color='#2196F3'" onmouseout="this.style.color='#333'">
                    +7 (4922) 21-06-86
                </a>
            </div>
        </div>

        <!-- Email -->
        <div style="display: flex; align-items: flex-start; gap: 20px; padding: 32px 40px; border-bottom: 1px solid #f0f0f0;">
            <div style="width: 52px; height: 52px; background: #fff3e0; border-radius: 14px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <span class="material-icons" style="font-size: 28px; color: #FF9800;">email</span>
            </div>
            <div>
                <strong style="display: block; font-size: 13px; text-transform: uppercase; letter-spacing: .8px; color: #999; margin-bottom: 6px;">Электронная почта</strong>
                <a href="mailto:education@vladimir-city.ru" style="color: #333; font-size: 17px; text-decoration: none;"
                   onmouseover="this.style.color='#FF9800'" onmouseout="this.style.color='#333'">
                    education@vladimir-city.ru
                </a>
            </div>
        </div>

        <!-- Руководитель -->
        <div style="display: flex; align-items: flex-start; gap: 20px; padding: 32px 40px;">
            <div style="width: 52px; height: 52px; background: #fce4ec; border-radius: 14px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <span class="material-icons" style="font-size: 28px; color: #E91E63;">manage_accounts</span>
            </div>
            <div>
                <strong style="display: block; font-size: 13px; text-transform: uppercase; letter-spacing: .8px; color: #999; margin-bottom: 6px;">Руководитель</strong>
                <span style="color: #333; font-size: 17px;">Иванова Мария Александровна</span>
            </div>
        </div>

    </div><!-- /card -->

    <!-- Ссылка на карту -->
    <a href="https://yandex.ru/maps/?text=Владимир%2C+ул.+Соколова-Соколенка%2C+16а" target="_blank" rel="noopener"
       style="display: flex; align-items: center; justify-content: center; gap: 12px; margin-top: 24px; padding: 18px 32px; background: #fff; border: 2px solid #e0e0e0; border-radius: 14px; text-decoration: none; color: #333; font-size: 16px; font-weight: 500; box-shadow: 0 4px 12px rgba(0,0,0,.05); transition: all .2s;"
       onmouseover="this.style.borderColor='#4CAF50'; this.style.color='#4CAF50'; this.style.boxShadow='0 6px 20px rgba(0,0,0,.09)';"
       onmouseout="this.style.borderColor='#e0e0e0'; this.style.color='#333'; this.style.boxShadow='0 4px 12px rgba(0,0,0,.05)';">
        <span class="material-icons" style="font-size: 24px; color: #4CAF50;">map</span>
        Открыть на карте
    </a>


</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
