-- =============================================
-- МАДОУ №128 — Структура базы данных
-- =============================================

CREATE DATABASE IF NOT EXISTS `madou128` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `madou128`;

-- Пользователи (родители)
CREATE TABLE IF NOT EXISTS `users` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `full_name`  VARCHAR(150) NOT NULL,
    `email`      VARCHAR(150) NOT NULL UNIQUE,
    `phone`      VARCHAR(20)  DEFAULT NULL,
    `password`   VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Администраторы
CREATE TABLE IF NOT EXISTS `admins` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `email`      VARCHAR(150) NOT NULL UNIQUE,
    `password`   VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Группы детского сада
CREATE TABLE IF NOT EXISTS `groups` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`       VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Дети (привязаны к родителю и группе)
CREATE TABLE IF NOT EXISTS `children` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`    INT UNSIGNED NOT NULL,
    `group_id`   INT UNSIGNED DEFAULT NULL,
    `full_name`  VARCHAR(150) NOT NULL,
    `birth_date` DATE         DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`)  REFERENCES `users`(`id`)  ON DELETE CASCADE,
    FOREIGN KEY (`group_id`) REFERENCES `groups`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Программы (кружки/занятия)
CREATE TABLE IF NOT EXISTS `programs` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`        VARCHAR(150) NOT NULL,
    `description` TEXT         DEFAULT NULL,
    `category`    VARCHAR(80)  DEFAULT NULL,
    `icon`        VARCHAR(100) DEFAULT 'star',
    `color`       VARCHAR(20)  DEFAULT '#E6D5A7',
    `is_active`   TINYINT(1)   NOT NULL DEFAULT 1,
    `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Слоты расписания
CREATE TABLE IF NOT EXISTS `schedule_slots` (
    `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `program_id`    INT UNSIGNED NOT NULL,
    `day_of_week`   TINYINT UNSIGNED NOT NULL COMMENT '1=Пн, 2=Вт, 3=Ср, 4=Чт, 5=Пт',
    `time_start`    TIME         NOT NULL,
    `time_end`      TIME         NOT NULL,
    `room`          VARCHAR(80)  DEFAULT NULL,
    `max_slots`     TINYINT UNSIGNED NOT NULL DEFAULT 8,
    `specific_date` DATE         DEFAULT NULL COMMENT 'Для разовых занятий, иначе NULL',
    `is_active`     TINYINT(1)   NOT NULL DEFAULT 1,
    FOREIGN KEY (`program_id`) REFERENCES `programs`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Привязка групп к слотам расписания
CREATE TABLE IF NOT EXISTS `group_enrollments` (
    `id`               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `group_id`         INT UNSIGNED NOT NULL,
    `schedule_slot_id` INT UNSIGNED NOT NULL,
    UNIQUE KEY `unique_group_slot` (`group_id`, `schedule_slot_id`),
    FOREIGN KEY (`group_id`)         REFERENCES `groups`(`id`)         ON DELETE CASCADE,
    FOREIGN KEY (`schedule_slot_id`) REFERENCES `schedule_slots`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Записи на занятия (для индивидуальных записей)
CREATE TABLE IF NOT EXISTS `enrollments` (
    `id`               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `child_id`         INT UNSIGNED NOT NULL,
    `schedule_slot_id` INT UNSIGNED NOT NULL,
    `enrolled_at`      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `status`           ENUM('active','cancelled') NOT NULL DEFAULT 'active',
    UNIQUE KEY `unique_enrollment` (`child_id`, `schedule_slot_id`),
    FOREIGN KEY (`child_id`)         REFERENCES `children`(`id`)       ON DELETE CASCADE,
    FOREIGN KEY (`schedule_slot_id`) REFERENCES `schedule_slots`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- История посещений
CREATE TABLE IF NOT EXISTS `attendance` (
    `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `enrollment_id` INT UNSIGNED NOT NULL,
    `visit_date`    DATE         NOT NULL,
    `present`       TINYINT(1)   NOT NULL DEFAULT 1,
    FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Отсутствия/Болезни
CREATE TABLE IF NOT EXISTS `absences` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `child_id`   INT UNSIGNED NOT NULL,
    `start_date` DATE         NOT NULL,
    `end_date`   DATE         NOT NULL,
    `reason`     TEXT         DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`child_id`) REFERENCES `children`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- Начальные данные
-- =============================================

-- Администратор (пароль: admin123)
INSERT IGNORE INTO `admins` (`email`, `password`) VALUES
('admin@madou128.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Программы
INSERT IGNORE INTO `programs` (`id`, `name`, `description`, `category`, `icon`, `color`) VALUES
(1, 'Занимательный английский',  'Игровые занятия для знакомства с основами английского языка.',                               'Языки',          'language',       '#BDD3E9'),
(2, 'Песочные краски',           'Творческие занятия рисованием цветным песком для развития мелкой моторики.',                 'Творчество',     'brush',          '#F4C2D7'),
(3, 'Пластилинография',          'Создание картин и композиций из пластилина, развитие пространственного мышления.',           'Лепка',          'palette',        '#E6D5A7'),
(4, 'Остров сокровищ',           'Познавательные квесты и игры для развития логики и командной работы.',                       'Игры',           'explore',        '#6B5C3E'),
(5, 'Математические ступеньки',  'Увлекательное введение в мир цифр, счёта и простых математических операций.',               'Логика',         'calculate',      '#BDD3E9'),
(6, 'Занимательная геометрия',   'Изучение геометрических фигур и их свойств через практические задания.',                     'Точные науки',   'architecture',   '#F4C2D7'),
(7, 'Будущие инженеры',          'Основы конструирования и моделирования для развития технического мышления.',                 'Конструирование','construction',   '#E6D5A7'),
(8, 'Подготовка к школе',        'Комплексная подготовка к первому классу: чтение, счёт, письмо, рисование.',                 'Развитие',       'school',         '#BDD3E9');

-- Слоты расписания (Пн–Пт)
INSERT IGNORE INTO `schedule_slots` (`id`, `program_id`, `day_of_week`, `time_start`, `time_end`, `room`, `max_slots`) VALUES
-- Подготовка к школе (пн-пт)
( 1, 8, 1, '08:30', '08:55', 'Зал',       12),
( 2, 8, 2, '08:30', '08:55', 'Зал',       12),
( 3, 8, 3, '08:30', '08:55', 'Зал',       12),
( 4, 8, 4, '08:30', '08:55', 'Зал',       12),
( 5, 8, 5, '08:30', '08:55', 'Зал',       12),
-- 09:15
( 6, 7, 1, '09:15', '10:00', 'Кабинет 1',  8),
( 7, 2, 2, '09:15', '10:00', 'Муз. зал',   8),
( 8, 3, 3, '09:15', '10:00', 'Студия',     8),
( 9, 5, 4, '09:15', '10:00', 'Кабинет 2',  8),
(10, 6, 5, '09:15', '10:00', 'Кабинет 1',  8),
-- 10:30 Прогулка
(11, 4, 1, '10:30', '11:30', 'Улица',     20),
(12, 4, 2, '10:30', '11:30', 'Улица',     20),
(13, 4, 3, '10:30', '11:30', 'Улица',     20),
(14, 4, 4, '10:30', '11:30', 'Улица',     20),
(15, 4, 5, '10:30', '11:30', 'Улица',     20);

-- =============================================
-- Таблицы безопасности
-- =============================================

-- Rate Limiter: отслеживаем количество запросов с каждого IP
CREATE TABLE IF NOT EXISTS `rate_limits` (
    `ip`            VARCHAR(45)  NOT NULL,
    `endpoint`      VARCHAR(100) NOT NULL,
    `hits`          INT UNSIGNED NOT NULL DEFAULT 1,
    `window_start`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `blocked_until` TIMESTAMP    NULL DEFAULT NULL,
    PRIMARY KEY (`ip`, `endpoint`)
) ENGINE=InnoDB;

-- Login Guard: записы попыток входа (защита от брутфорса)
CREATE TABLE IF NOT EXISTS `login_attempts` (
    `id`           INT UNSIGNED  AUTO_INCREMENT PRIMARY KEY,
    `ip`           VARCHAR(45)   NOT NULL,
    `endpoint`     VARCHAR(50)   NOT NULL,
    `attempted_at` TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `success`      TINYINT(1)    NOT NULL DEFAULT 0,
    INDEX `idx_ip_endpoint_time` (`ip`, `endpoint`, `attempted_at`)
) ENGINE=InnoDB;

