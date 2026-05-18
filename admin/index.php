<?php
require_once __DIR__ . '/../functions.php';
requireAdmin();

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add_program') {
            $name = trim($_POST['name']);
            $category = trim($_POST['category']);
            $description = trim($_POST['description'] ?? '');
            $icon = trim($_POST['icon'] ?? '') ?: 'star';
            $color = trim($_POST['color'] ?? '') ?: '#E6D5A7';
            
            if ($name) {
                $stmt = db()->prepare('INSERT INTO programs (name, category, description, icon, color) VALUES (?, ?, ?, ?, ?)');
                $stmt->execute([$name, $category, $description, $icon, $color]);
                $msg = 'Программа добавлена.';
            }
        } elseif ($_POST['action'] === 'update_program') {
            $id = (int)$_POST['program_id'];
            $name = trim($_POST['name']);
            $category = trim($_POST['category']);
            $description = trim($_POST['description']);
            $icon = trim($_POST['icon']) ?: 'star';
            $color = trim($_POST['color']) ?: '#E6D5A7';
            $is_active = isset($_POST['is_active']) ? 1 : 0;
            
            $stmt = db()->prepare('UPDATE programs SET name=?, category=?, description=?, icon=?, color=?, is_active=? WHERE id=?');
            $stmt->execute([$name, $category, $description, $icon, $color, $is_active, $id]);
            $msg = 'Программа обновлена.';
        } elseif ($_POST['action'] === 'delete_program') {
            $id = (int)$_POST['program_id'];
            $stmt = db()->prepare('DELETE FROM programs WHERE id=?');
            $stmt->execute([$id]);
            $msg = 'Программа удалена.';
        }
    }
}

// Fetch all programs including inactive ones
$programs = db()->query('SELECT * FROM programs ORDER BY is_active DESC, id DESC')->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="container cabinet-layout" style="padding: 40px 0;">
    <?php require __DIR__ . '/includes/sidebar.php'; ?>
    
    <main class="cabinet-content">
        <h2 style="font-family: var(--font-heading); margin-bottom: 20px;">Управление программами обучения</h2>
        
        <?php if ($msg): ?>
            <div style="background-color: #e8f5e9; color: #2e7d32; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                <?= h($msg) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['edit'])): 
            $id = (int)$_GET['edit'];
            $stmt = db()->prepare('SELECT * FROM programs WHERE id = ?');
            $stmt->execute([$id]);
            $p = $stmt->fetch();
            if ($p):
        ?>
            <div class="card">
                <h3>Редактирование: <?= h($p['name']) ?></h3>
                <form method="post" action="index.php">
                    <input type="hidden" name="action" value="update_program">
                    <input type="hidden" name="program_id" value="<?= $p['id'] ?>">
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                        <div>
                            <label style="display: block; margin-bottom: 5px;">Название</label>
                            <input type="text" name="name" value="<?= h($p['name']) ?>" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;" required>
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px;">Категория</label>
                            <input type="text" name="category" value="<?= h($p['category']) ?>" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <label style="display: block; margin-bottom: 8px;">Иконка программы</label>
                            <input type="hidden" name="icon" id="editSelectedIcon" value="<?= h($p['icon']) ?>">
                            <div style="display: flex; flex-wrap: wrap; gap: 6px;" id="editIconPicker">
                                <?php
                                $icons = ['star','school','brush','music_note','sports_soccer','calculate','science','auto_stories','emoji_nature','palette','construction','psychology','sports_gymnastics','directions_run','local_library','emoji_objects','child_care','cake','extension','fitness_center','landscape','architecture','biotech','code','restaurant'];
                                foreach ($icons as $ic):
                                    $active = ($ic === $p['icon']);
                                ?>
                                <button type="button" class="edit-icon-btn" data-icon="<?= $ic ?>"
                                    onclick="selectEditIcon(this)"
                                    style="background:<?= $active ? '#EDE0C4' : '#f5f5f5' ?>; border:2px solid <?= $active ? '#6B5C3E' : 'transparent' ?>; border-radius:8px; padding:0; cursor:pointer; transition:all .2s; display:flex; align-items:center; justify-content:center; width:44px; height:44px; flex-shrink:0;"
                                    title="<?= $ic ?>">
                                    <span class="material-icons" style="font-size:22px; color:#6B5C3E;"><?= $ic ?></span>
                                </button>
                                <?php endforeach; ?>
                            </div>
                            <button type="button" id="showMoreEditIcons" onclick="expandIcons('editIconPicker','showMoreEditIcons')" style="display:none; margin-top:8px; background:#f0ece0; border:1px solid #c5b99a; border-radius:8px; padding:6px 14px; cursor:pointer; font-size:13px; color:#6B5C3E; width:100%;">Показать все ↓</button>
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px;">Цвет HEX</label>
                            <input type="color" name="color" value="<?= h($p['color']) ?>" class="form-control" style="width: 100%; height: 42px; padding: 5px; border: 1px solid #ddd; border-radius: 4px;">
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px;">Описание</label>
                        <textarea name="description" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; min-height: 80px;"><?= h($p['description']) ?></textarea>
                    </div>

                    <div style="margin-bottom: 25px;">
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                            <input type="checkbox" name="is_active" value="1" <?= $p['is_active'] ? 'checked' : '' ?>>
                            <span>Программа активна (отображается на сайте)</span>
                        </label>
                    </div>
                    
                    <div style="display: flex; gap: 15px;">
                        <button type="submit" class="btn btn-primary">Сохранить изменения</button>
                        <a href="index.php" class="btn" style="background: #e0e0e0; color: #333; text-decoration: none; padding: 12px 24px; border-radius: 4px; font-weight: 500;">Отмена</a>
                    </div>
                </form>
            </div>
        <?php 
            endif;
        else: 
        ?>
            <div class="card" style="margin-bottom: 30px;">
                <h3>Добавить новую программу</h3>
                <form method="post" action="index.php" class="add-prog-form" style="margin-top: 15px;">
                    <input type="hidden" name="action" value="add_program">
                    <div style="display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 14px;">
                        <input type="text" name="name" class="form-control" placeholder="Название" required style="padding: 10px; border: 1px solid #ddd; border-radius: 4px; flex-grow: 1; min-width: 180px;">
                        <input type="text" name="category" class="form-control" placeholder="Категория" style="padding: 10px; border: 1px solid #ddd; border-radius: 4px; width: 150px;">
                        <input type="color" name="color" value="#E6D5A7" class="form-control" style="padding: 5px; border: 1px solid #ddd; border-radius: 4px; width: 60px; height: 42px;" title="Цвет иконки">
                    </div>
                    <!-- Выбор иконки -->
                    <div style="margin-bottom: 14px;">
                        <label style="font-size: 13px; color: #666; display: block; margin-bottom: 8px;">Иконка программы:</label>
                        <input type="hidden" name="icon" id="selectedIcon" value="star">
                        <div id="iconPicker" style="display: flex; flex-wrap: wrap; gap: 6px;">
                            <?php
                            $icons = ['star','school','brush','music_note','sports_soccer','calculate','science','auto_stories','emoji_nature','palette','construction','psychology','sports_gymnastics','directions_run','local_library','emoji_objects','child_care','cake','extension','fitness_center','landscape','architecture','biotech','code','restaurant'];
                            foreach ($icons as $ic): ?>
                            <button type="button" class="icon-btn" data-icon="<?= $ic ?>"
                                onclick="selectIcon(this)"
                                style="background:#f5f5f5; border:2px solid transparent; border-radius:8px; padding:0; cursor:pointer; transition:all .2s; display:flex; align-items:center; justify-content:center; width:44px; height:44px; flex-shrink:0;"
                                title="<?= $ic ?>">
                                <span class="material-icons" style="font-size:22px; color:#6B5C3E;"><?= $ic ?></span>
                            </button>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" id="showMoreIcons" onclick="expandIcons('iconPicker','showMoreIcons')" style="display:none; margin-top:8px; background:#f0ece0; border:1px solid #c5b99a; border-radius:8px; padding:6px 14px; cursor:pointer; font-size:13px; color:#6B5C3E; width:100%;">Показать все ↓</button>
                    </div>
                    <button type="submit" class="btn btn-primary">Создать</button>
                </form>
                <script>
                function selectIcon(el) {
                    document.querySelectorAll('#iconPicker .icon-btn').forEach(function(b){
                        b.style.borderColor = 'transparent';
                        b.style.background = '#f5f5f5';
                    });
                    el.style.borderColor = '#6B5C3E';
                    el.style.background = '#EDE0C4';
                    document.getElementById('selectedIcon').value = el.dataset.icon;
                }
                function selectEditIcon(el) {
                    document.querySelectorAll('#editIconPicker .edit-icon-btn').forEach(function(b){
                        b.style.borderColor = 'transparent';
                        b.style.background = '#f5f5f5';
                    });
                    el.style.borderColor = '#6B5C3E';
                    el.style.background = '#EDE0C4';
                    document.getElementById('editSelectedIcon').value = el.dataset.icon;
                }
                /* Collapse на мобиле: показываем первые 5, остальные скрыты */
                function initIconCollapse(pickerId, btnId) {
                    if (window.innerWidth > 768) return;
                    var btns = document.querySelectorAll('#' + pickerId + ' button');
                    var showBtn = document.getElementById(btnId);
                    if (!showBtn || btns.length <= 5) return;
                    for (var i = 5; i < btns.length; i++) btns[i].style.display = 'none';
                    showBtn.style.display = 'block';
                }
                function expandIcons(pickerId, btnId) {
                    document.querySelectorAll('#' + pickerId + ' button').forEach(function(b){
                        b.style.display = 'flex';
                    });
                    document.getElementById(btnId).style.display = 'none';
                }
                document.addEventListener('DOMContentLoaded', function(){
                    /* Выделяем первую иконку по умолчанию */
                    var first = document.querySelector('#iconPicker .icon-btn');
                    if (first) selectIcon(first);
                    initIconCollapse('iconPicker', 'showMoreIcons');
                    initIconCollapse('editIconPicker', 'showMoreEditIcons');
                });
                </script>
            </div>


            <!-- Десктоп: таблица -->
            <div class="prog-table-desktop">
            <div class="card" style="padding: 0; overflow: hidden;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead style="background-color: var(--secondary); color: var(--dark);">
                        <tr>
                            <th style="padding: 15px 20px;">Название</th>
                            <th style="padding: 15px 20px;">Категория</th>
                            <th style="padding: 15px 20px;">Статус</th>
                            <th style="padding: 15px 20px;">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($programs as $p): ?>
                            <tr style="border-bottom: 1px solid #eee; <?= !$p['is_active'] ? 'opacity: 0.6;' : '' ?>">
                                <td style="padding: 15px 20px; font-weight: 500;">
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <span class="material-icons" style="color: <?= $p['color'] ?>;"><?= h($p['icon']) ?></span>
                                        <?= h($p['name']) ?>
                                    </div>
                                </td>
                                <td style="padding: 15px 20px;"><?= h($p['category']) ?></td>
                                <td style="padding: 15px 20px;">
                                    <?php if ($p['is_active']): ?>
                                        <span style="background: #e8f5e9; color: #2e7d32; padding: 4px 8px; border-radius: 12px; font-size: 12px;">Активна</span>
                                    <?php else: ?>
                                        <span style="background: #ffebee; color: #c62828; padding: 4px 8px; border-radius: 12px; font-size: 12px;">Скрыта</span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 15px 20px;">
                                    <div class="admin-actions" style="display: flex; gap: 8px; flex-wrap: wrap;">
                                        <a href="index.php?edit=<?= $p['id'] ?>" class="btn btn-outline" style="padding: 6px 12px; font-size: 13px;">Изменить</a>
                                        <form method="post" action="index.php" onsubmit="return confirm('Удалить эту программу?');">
                                            <input type="hidden" name="action" value="delete_program">
                                            <input type="hidden" name="program_id" value="<?= $p['id'] ?>">
                                            <button type="submit" class="btn" style="background: #fee2e2; color: #991b1b; padding: 6px 12px; font-size: 13px; border: none; cursor: pointer;">Удалить</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            </div><!-- /prog-table-desktop -->

            <!-- Мобилл: карточки -->
            <div class="prog-cards-mobile">
                <?php foreach ($programs as $p): ?>
                <div class="card" style="margin-bottom: 12px; padding: 16px; <?= !$p['is_active'] ? 'opacity:0.6;' : '' ?>">
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 10px;">
                        <span class="material-icons" style="color: <?= $p['color'] ?>; font-size: 28px;"><?= h($p['icon']) ?></span>
                        <div>
                            <div style="font-weight: 600; font-size: 15px;"><?= h($p['name']) ?></div>
                            <div style="color: #666; font-size: 13px;"><?= h($p['category']) ?></div>
                        </div>
                        <div style="margin-left: auto;">
                            <?php if ($p['is_active']): ?>
                                <span style="background: #e8f5e9; color: #2e7d32; padding: 3px 8px; border-radius: 10px; font-size: 12px;">Активна</span>
                            <?php else: ?>
                                <span style="background: #ffebee; color: #c62828; padding: 3px 8px; border-radius: 10px; font-size: 12px;">Скрыта</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <a href="index.php?edit=<?= $p['id'] ?>" class="btn btn-outline" style="flex: 1; text-align: center; padding: 8px; font-size: 13px;">Изменить</a>
                        <form method="post" action="index.php" onsubmit="return confirm('Удалить эту программу?');" style="flex:1;">
                            <input type="hidden" name="action" value="delete_program">
                            <input type="hidden" name="program_id" value="<?= $p['id'] ?>">
                            <button type="submit" style="width:100%; background:#fee2e2; color:#991b1b; padding:8px; font-size:13px; border:none; border-radius:8px; cursor:pointer;">Удалить</button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

<style>
.add-prog-form input[type=text], .add-prog-form input[type=color] { box-sizing: border-box; }
.prog-cards-mobile { display: none; }
@media (max-width: 768px) {
    .add-prog-form { flex-direction: column !important; }
    .add-prog-form input[type=text] { width: 100% !important; }
    .add-prog-form input[type=color] { width: 100% !important; height: 44px; }
    .add-prog-form button { width: 100%; }
    .prog-table-desktop { display: none; }
    .prog-cards-mobile  { display: block; }
}
</style>

        <?php endif; ?>
    </main>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
