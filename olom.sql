-- 1. حذف دیتابیس اگر وجود داشته باشد (با احتیاط!)
DROP DATABASE IF EXISTS `olom`;

-- 2. ایجاد دیتابیس با تنظیمات مناسب فارسی
CREATE DATABASE `olom`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `olom`;

SET NAMES utf8mb4;
SET TIME_ZONE = '+03:30';  -- برای ایران

-- ===============================
-- جدول کاربران (users)
-- ===============================
CREATE TABLE `users` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`        VARCHAR(50)  NOT NULL,
    `family`      VARCHAR(50)  NOT NULL,
    `email`       VARCHAR(100) NOT NULL UNIQUE,
    `password`    VARCHAR(255) NOT NULL,
    `role`        ENUM('admin','teacher','student') NOT NULL DEFAULT 'student',
    `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `last_login`  TIMESTAMP    NULL DEFAULT NULL,
    `status`      TINYINT      NOT NULL DEFAULT 1,     -- 1=active, 0=inactive, 2=banned
    INDEX idx_role (`role`),
    INDEX idx_email (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- کاربر تست (رمز خام: 12345678)
INSERT INTO `users` (`name`, `family`, `email`, `password`, `role`, `status`)
VALUES (
    'تست',
    'دانش‌آموز',
    'test@example.com',
    '$2y$10$zX8qW9vK8pL5mN7oPqRsTuJ4kL5mN7oPqRsTuJ4kL5mN7oPqRsTuJ',
    'student',
    1
);

-- کاربر معلم تست (رمز خام: 12345678)
INSERT INTO `users` (`name`, `family`, `email`, `password`, `role`, `status`)
VALUES (
    'تست',
    'معلم',
    'teacher@example.com',
    '$2y$10$zX8qW9vK8pL5mN7oPqRsTuJ4kL5mN7oPqRsTuJ4kL5mN7oPqRsTuJ',
    'teacher',
    1
);

-- کاربر ادمین تست (رمز خام: admin123)
INSERT INTO `users` (`name`, `family`, `email`, `password`, `role`, `status`)
VALUES (
    'مدیر',
    'سیستم',
    'admin@olom.ir',
    '$2y$10$zX8qW9vK8pL5mN7oPqRsTuJ4kL5mN7oPqRsTuJ4kL5mN7oPqRsTuJ',
    'admin',
    1
);

-- ===============================
-- جدول دوره‌ها (programs)
-- ===============================
CREATE TABLE `programs` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NOT NULL,
    `image` VARCHAR(255) DEFAULT NULL,
    `grade_level` VARCHAR(50) DEFAULT NULL,
    `subject` ENUM('زیست','شیمی','فیزیک','علوم زمین','عمومی') NOT NULL,
    `duration_minutes` INT DEFAULT 60,
    `total_sessions` INT DEFAULT 10,
    `is_free` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `status` ENUM('draft','published') DEFAULT 'draft'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===============================
-- جدول ثبت‌نام دانش‌آموز در دوره (enrollments)
-- ===============================
CREATE TABLE `enrollments` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `program_id` INT UNSIGNED NOT NULL,
    `enrolled_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `progress_percentage` TINYINT DEFAULT 0,
    UNIQUE KEY unique_enroll (`user_id`, `program_id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`program_id`) REFERENCES `programs`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===============================
-- جدول کوئیزها (quizzes)
-- ===============================
CREATE TABLE `quizzes` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `grade_level` VARCHAR(50) NULL,
    `subject` ENUM('زیست','شیمی','فیزیک','علوم زمین','عمومی') NOT NULL,
    `duration_minutes` SMALLINT DEFAULT 20,
    `total_questions` SMALLINT NOT NULL,
    `created_by` INT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `status` ENUM('draft','active','archived') DEFAULT 'draft',
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===============================
-- جدول پست‌های بلاگ (blog_posts)
-- ===============================
CREATE TABLE `blog_posts` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `content` TEXT NOT NULL,
    `excerpt` TEXT NULL,
    `featured_image` VARCHAR(255) NULL,
    `author_id` INT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `status` ENUM('draft','published') DEFAULT 'draft',
    `views` INT UNSIGNED DEFAULT 0,
    FOREIGN KEY (`author_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===============================
-- جدول سوالات کاربران (user_questions)
-- ===============================
CREATE TABLE `user_questions` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NULL,
    `name` VARCHAR(100) NULL,
    `email` VARCHAR(100) NULL,
    `question` TEXT NOT NULL,
    `answer` TEXT NULL,
    `answered_by` INT UNSIGNED NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `answered_at` TIMESTAMP NULL,
    `status` ENUM('pending','answered') DEFAULT 'pending',
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`answered_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO programs (title, description, image, grade_level, subject, duration_minutes, total_sessions, is_free, status)
VALUES 
('فیزیک پایه برای کودکان', 'کشف قوانین حرکت، نیرو، انرژی و الکتریسیته با آزمایش‌های ساده و مجازی. مناسب پایه سوم تا پنجم.', 'https://images.unsplash.com/photo-1581092160560-1c1e428e9d65?auto=format&fit=crop&w=800&q=80', 'سوم تا پنجم', 'فیزیک', 60, 10, 1, 'published'),

('زیست‌شناسی بدن انسان', 'یادگیری سلول‌ها، اندام‌ها، گیاهان و جانوران با انیمیشن و شبیه‌ساز میکروسکوپ. خیلی جذاب و آسان!', 'https://images.pexels.com/photos/356040/pexels-photo-356040.jpeg?auto=compress&cs=tinysrgb&w=800', 'چهارم تا ششم', 'زیست', 75, 12, 1, 'published'),

('شیمی رنگارنگ و واکنش‌ها', 'آزمایش‌های شیمیایی ایمن، انفجارهای رنگی، اسید و باز و جدول تناوبی با شبیه‌ساز مجازی.', 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80', 'پنجم تا ششم', 'شیمی', 50, 8, 1, 'published'),

('علوم زمین و محیط زیست', 'سیاره زمین، آب و هوا، کوه‌ها، فسیل‌ها و حفاظت محیط زیست با نقشه‌های تعاملی و ویدیو.', 'https://images.pexels.com/photos/356036/pexels-photo-356036.jpeg?auto=compress&cs=tinysrgb&w=800', 'سوم تا ششم', 'علوم زمین', 45, 9, 1, 'published');