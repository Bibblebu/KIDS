<?php
// =============================================
// Вспомогательные функции
// =============================================
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/rate_limiter.php';
require_once __DIR__ . '/includes/login_guard.php';

// ---------- Аутентификация ----------

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function isAdmin(): bool {
    return isset($_SESSION['admin_id']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/login.php');
        exit;
    }
    
    // Check if user actually exists in the database
    if (getCurrentUser() === null) {
        unset($_SESSION['user_id']);
        header('Location: ' . SITE_URL . '/login.php');
        exit;
    }
}

function requireAdmin(): void {
    if (!isAdmin()) {
        header('Location: ' . SITE_URL . '/admin/login.php');
        exit;
    }
    
    // Check if admin actually exists in the database
    $stmt = db()->prepare('SELECT id FROM admins WHERE id = ?');
    $stmt->execute([$_SESSION['admin_id']]);
    if (!$stmt->fetch()) {
        unset($_SESSION['admin_id']);
        header('Location: ' . SITE_URL . '/admin/login.php');
        exit;
    }
}

function getCurrentUser(): ?array {
    if (!isLoggedIn()) return null;
    $stmt = db()->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch() ?: null;
}

// ---------- Программы ----------

function getAllPrograms(): array {
    return db()->query('SELECT * FROM programs WHERE is_active = 1 ORDER BY id')->fetchAll();
}

function getProgramById(int $id): ?array {
    $stmt = db()->prepare('SELECT * FROM programs WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

// ---------- Расписание ----------

function getWeekSchedule(?string $startDate = null, ?string $endDate = null): array {
    $sql = '
        SELECT ss.*, p.name AS program_name, p.color AS program_color,
               p.category, p.icon,
               (
                   SELECT GROUP_CONCAT(g.name SEPARATOR ", ") 
                   FROM group_enrollments ge 
                   JOIN `groups` g ON g.id = ge.group_id 
                   WHERE ge.schedule_slot_id = ss.id
               ) as group_names
        FROM schedule_slots ss
        JOIN programs p ON p.id = ss.program_id
        WHERE ss.is_active = 1
    ';
    
    $params = [];
    if ($startDate && $endDate) {
        $sql .= ' AND ss.specific_date >= ? AND ss.specific_date <= ? ';
        $params = [$startDate, $endDate];
    }
    
    $sql .= ' ORDER BY ss.time_start, ss.day_of_week';
    
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getSlotById(int $id): ?array {
    $stmt = db()->prepare('
        SELECT ss.*, p.name AS program_name, p.color AS program_color
        FROM schedule_slots ss
        JOIN programs p ON p.id = ss.program_id
        WHERE ss.id = ?
    ');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

// ---------- Дети ----------

function getChildrenByUser(int $userId): array {
    $stmt = db()->prepare('
        SELECT c.*, g.name as group_name 
        FROM children c 
        LEFT JOIN `groups` g ON g.id = c.group_id 
        WHERE c.user_id = ?
    ');
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

// ---------- Записи ----------

function getEnrollmentsByChild(int $childId): array {
    $stmt = db()->prepare('
        SELECT ss.id as schedule_slot_id, ss.time_start, ss.time_end, ss.room, ss.day_of_week,
               p.name AS program_name, p.color AS program_color, p.category
        FROM children c
        JOIN group_enrollments ge ON ge.group_id = c.group_id
        JOIN schedule_slots ss ON ss.id = ge.schedule_slot_id
        JOIN programs p ON p.id = ss.program_id
        WHERE c.id = ? AND ss.is_active = 1
        ORDER BY ss.day_of_week, ss.time_start
    ');
    $stmt->execute([$childId]);
    return $stmt->fetchAll();
}

function isEnrolled(int $childId, int $slotId): bool {
    $stmt = db()->prepare('SELECT id FROM enrollments WHERE child_id = ? AND schedule_slot_id = ? AND status = "active"');
    $stmt->execute([$childId, $slotId]);
    return (bool)$stmt->fetch();
}

// ---------- Отсутствия (Болезни) ----------

function getAbsencesByChild(int $childId): array {
    $stmt = db()->prepare('SELECT * FROM absences WHERE child_id = ? ORDER BY start_date DESC');
    $stmt->execute([$childId]);
    return $stmt->fetchAll();
}

function addAbsence(int $childId, string $startDate, string $endDate, string $reason): bool {
    $stmt = db()->prepare('INSERT INTO absences (child_id, start_date, end_date, reason) VALUES (?, ?, ?, ?)');
    return $stmt->execute([$childId, $startDate, $endDate, $reason]);
}

// ---------- История ----------

function getAttendanceByChild(int $childId, int $limit = 20): array {
    $stmt = db()->prepare('
        SELECT a.*, ss.time_start, ss.time_end, ss.room, ss.day_of_week,
               p.name AS program_name, p.color AS program_color
        FROM attendance a
        JOIN enrollments e ON e.id = a.enrollment_id
        JOIN schedule_slots ss ON ss.id = e.schedule_slot_id
        JOIN programs p ON p.id = ss.program_id
        WHERE e.child_id = ?
        ORDER BY a.visit_date DESC
        LIMIT ?
    ');
    $stmt->execute([$childId, $limit]);
    return $stmt->fetchAll();
}

// ---------- Рекомендательная система ----------

/**
 * Возвращает карту «категория => кол-во занятий» для конкретного ребенка.
 * Базируется на занятиях, которые ребенок фактически посещает через группу.
 */
function getChildCategoryMap(int $childId): array {
    $stmt = db()->prepare('
        SELECT p.category, COUNT(*) AS cnt
        FROM children c
        JOIN group_enrollments ge ON ge.group_id = c.group_id
        JOIN schedule_slots ss ON ss.id = ge.schedule_slot_id AND ss.is_active = 1
        JOIN programs p ON p.id = ss.program_id AND p.is_active = 1
        WHERE c.id = ?
        GROUP BY p.category
    ');
    $stmt->execute([$childId]);
    $rows = $stmt->fetchAll();
    $map = [];
    foreach ($rows as $row) {
        $map[$row['category']] = (int)$row['cnt'];
    }
    return $map;
}

/**
 * Возвращает все существующие категории активных программ.
 */
function getAllCategories(): array {
    return db()->query(
        'SELECT DISTINCT category FROM programs WHERE is_active = 1 AND category IS NOT NULL ORDER BY category'
    )->fetchAll(PDO::FETCH_COLUMN);
}

/**
 * Умный рекомендатор: находит категории, которых нет у ребенка,
 * и возвращает по 1-2 случайных программы из каждой «пустой» категории.
 * Результат: массив ['category' => string, 'reason' => string, 'programs' => array[]]
 */
function getRecommendationsForChild(int $childId): array {
    $allCategories  = getAllCategories();
    $coveredMap     = getChildCategoryMap($childId);
    $coveredCategories = array_keys($coveredMap);

    // Категории без единого занятия
    $missing = array_diff($allCategories, $coveredCategories);

    // Категории с очень малым покрытием (1 занятие) — тоже рекомендуем
    $thin = [];
    foreach ($coveredMap as $cat => $cnt) {
        if ($cnt === 1) $thin[] = $cat;
    }

    $recommendations = [];

    // Описания-советы по каждой категории
    $reasonMap = [
        'Языки'          => 'Знание иностранных языков с раннего возраста — ключ к глобальному мышлению.',
        'Творчество'     => 'Творческие занятия развивают воображение и нестандартное мышление.',
        'Лепка'          => 'Лепка отлично тренирует мелкую моторику и пространственное воображение.',
        'Игры'           => 'Командные игры формируют социальные навыки и лидерские качества.',
        'Логика'         => 'Логические задачи формируют аналитическое мышление с детства.',
        'Точные науки'   => 'Введение в науку развивает любознательность и системное мышление.',
        'Конструирование'=> 'Конструирование закладывает основы инженерного мышления.',
        'Развитие'       => 'Комплексные занятия ускоряют готовность к школьному обучению.',
    ];

    $processedCategories = [];

    foreach ([$missing, $thin] as $categoryList) {
        foreach ($categoryList as $cat) {
            if (in_array($cat, $processedCategories)) continue;
            $processedCategories[] = $cat;

            $stmt = db()->prepare(
                'SELECT * FROM programs WHERE category = ? AND is_active = 1 ORDER BY RAND() LIMIT 2'
            );
            $stmt->execute([$cat]);
            $programs = $stmt->fetchAll();

            if (empty($programs)) continue;

            $isMissing = in_array($cat, $missing);
            $reason = $reasonMap[$cat]
                ?? ($isMissing
                    ? 'Добавьте занятие в эту область для гармоничного развития.'
                    : 'У вашего ребенка мало занятий в этой категории.');

            $recommendations[] = [
                'category' => $cat,
                'is_missing' => $isMissing,
                'reason'   => $reason,
                'programs' => $programs,
            ];
        }
    }

    return $recommendations;
}

/**
 * «Индекс гармонии» — процент покрытых категорий от общего числа.
 * Возвращает число от 0 до 100.
 */
function getHarmonyIndex(int $childId): int {
    $allCategories = getAllCategories();
    if (empty($allCategories)) return 100;
    $coveredMap = getChildCategoryMap($childId);
    $covered = count(array_intersect($allCategories, array_keys($coveredMap)));
    return (int)round($covered / count($allCategories) * 100);
}

// ---------- Утилиты ----------

function dayName(int $day): string {
    return ['', 'Понедельник', 'Вторник', 'Среда', 'Четверг', 'Пятница'][$day] ?? '';
}

function dayNameShort(int $day): string {
    return ['', 'Пн', 'Вт', 'Ср', 'Чт', 'Пт'][$day] ?? '';
}

function h(?string $str): string {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

/**
 * Валидация телефона: должен содержать ровно 11 цифр.
 * Принимает форматы: 79001234567, +7 (900) 123-45-67, 8-900-123-45-67 и т.д.
 * Возвращает очищенную строку из 11 цифр или false при ошибке.
 */
function validatePhone(string $phone): string|false {
    $digits = preg_replace('/\D/', '', $phone); // оставляем только цифры
    if (strlen($digits) !== 11) return false;
    return $digits;
}

function formatTime(string $time): string {
    return substr($time, 0, 5);
}

function flash(string $key, string $msg = ''): string {
    if ($msg !== '') {
        $_SESSION['flash'][$key] = $msg;
        return '';
    }
    $val = $_SESSION['flash'][$key] ?? '';
    unset($_SESSION['flash'][$key]);
    return $val;
}
