<?php
require_once __DIR__ . '/../functions.php';
requireAdmin();

// Fetch absences
$absences = db()->query('
    SELECT a.*, c.full_name as child_name, g.name as group_name, u.full_name as parent_name, u.phone
    FROM absences a
    JOIN children c ON c.id = a.child_id
    LEFT JOIN `groups` g ON g.id = c.group_id
    JOIN users u ON u.id = c.user_id
    ORDER BY a.start_date DESC
')->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="container cabinet-layout" style="padding: 40px 0;">
    <?php require __DIR__ . '/includes/sidebar.php'; ?>
    
    <main class="cabinet-content">
        <h2 style="font-family: var(--font-heading); margin-bottom: 20px;">Заявления об отсутствии (Болезни)</h2>
        
        <div class="admin-table-wrap">
        <div class="card" style="padding: 0; overflow: hidden; min-width: 560px;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead style="background-color: var(--secondary); color: var(--dark);">
                    <tr>
                        <th style="padding: 15px 20px;">Ребенок</th>
                        <th style="padding: 15px 20px;">Период</th>
                        <th style="padding: 15px 20px;">Причина</th>
                        <th style="padding: 15px 20px;">Родитель</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($absences)): ?>
                        <tr><td colspan="4" style="padding: 20px; text-align: center;">Нет записей об отсутствии</td></tr>
                    <?php endif; ?>
                    
                    <?php foreach ($absences as $a): 
                        $is_current = (strtotime($a['start_date']) <= time() && strtotime($a['end_date']) >= strtotime('today'));
                    ?>
                        <tr style="border-bottom: 1px solid #eee; <?= $is_current ? 'background-color: #fff8e1;' : '' ?>">
                            <td style="padding: 15px 20px;">
                                <strong><?= h($a['child_name']) ?></strong>
                                <?php if ($a['group_name']): ?>
                                    <br><span style="background: #e3f2fd; color: #1565c0; padding: 2px 6px; border-radius: 4px; font-size: 11px;">Группа: <?= h($a['group_name']) ?></span>
                                <?php endif; ?>
                                <?php if ($is_current): ?>
                                    <br><span style="color: #f57f17; font-size: 11px; font-weight: bold; text-transform: uppercase;">Сейчас болеет</span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 15px 20px; white-space: nowrap;">
                                с <?= date('d.m.Y', strtotime($a['start_date'])) ?><br>
                                по <?= date('d.m.Y', strtotime($a['end_date'])) ?>
                            </td>
                            <td style="padding: 15px 20px; max-width: 200px;">
                                <?= nl2br(h($a['reason'])) ?>
                                <br><span style="color: #999; font-size: 11px;">Добавлено: <?= date('d.m.Y H:i', strtotime($a['created_at'])) ?></span>
                            </td>
                            <td style="padding: 15px 20px;">
                                <?= h($a['parent_name']) ?><br>
                                <small style="color: #666;"><?= h($a['phone']) ?></small>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        </div><!-- /admin-table-wrap -->
<style>
@media (max-width: 768px) {
    .admin-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; border-radius: 16px; }
}
</style>
    </main>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
