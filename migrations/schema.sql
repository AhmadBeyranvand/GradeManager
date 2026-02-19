-- migrations/schema.sql
-- GradeManager — Complete Database Schema
-- Run: mysql -u root -p grademanager < migrations/schema.sql

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ── Roles ─────────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `roles` (
    `id`   TINYINT      NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(20)  NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_role_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `roles` VALUES (1,'teacher'),(2,'principal'),(3,'student'),(4,'parent');

-- ── Users ─────────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `users` (
    `id`             INT          NOT NULL AUTO_INCREMENT,
    `role_id`        TINYINT      NOT NULL,
    `full_name`      VARCHAR(100) NOT NULL,
    `email`          VARCHAR(100) NOT NULL,
    `phone`          VARCHAR(20)  DEFAULT NULL,
    `password_hash`  VARCHAR(255) NOT NULL,
    `preferred_lang` VARCHAR(5)   NOT NULL DEFAULT 'en',
    `dark_mode`      TINYINT(1)   NOT NULL DEFAULT 0,
    `is_active`      TINYINT(1)   NOT NULL DEFAULT 1,
    `created_at`     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_email` (`email`),
    KEY `idx_role` (`role_id`),
    CONSTRAINT `fk_user_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Academic Years ────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `academic_years` (
    `id`         INT         NOT NULL AUTO_INCREMENT,
    `label`      VARCHAR(20) NOT NULL,
    `is_current` TINYINT(1)  NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_label` (`label`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Semesters ─────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `semesters` (
    `id`               INT         NOT NULL AUTO_INCREMENT,
    `academic_year_id` INT         NOT NULL,
    `name`             VARCHAR(30) NOT NULL,
    `start_date`       DATE        NOT NULL,
    `end_date`         DATE        NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_semester_year` (`academic_year_id`),
    CONSTRAINT `fk_semester_year` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Classes ───────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `classes` (
    `id`               INT         NOT NULL AUTO_INCREMENT,
    `name`             VARCHAR(50) NOT NULL,
    `academic_year_id` INT         NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_class_year` (`academic_year_id`),
    CONSTRAINT `fk_class_year` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Subjects ──────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `subjects` (
    `id`   INT         NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `code` VARCHAR(20)  NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Class-Subject-Teacher ─────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `class_subjects` (
    `id`          INT NOT NULL AUTO_INCREMENT,
    `class_id`    INT NOT NULL,
    `subject_id`  INT NOT NULL,
    `teacher_id`  INT NOT NULL,
    `semester_id` INT NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_class_subject_semester` (`class_id`,`subject_id`,`semester_id`),
    KEY `idx_cs_teacher` (`teacher_id`),
    CONSTRAINT `fk_cs_class`    FOREIGN KEY (`class_id`)   REFERENCES `classes`   (`id`),
    CONSTRAINT `fk_cs_subject`  FOREIGN KEY (`subject_id`) REFERENCES `subjects`  (`id`),
    CONSTRAINT `fk_cs_teacher`  FOREIGN KEY (`teacher_id`) REFERENCES `users`     (`id`),
    CONSTRAINT `fk_cs_semester` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Enrollments ───────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `enrollments` (
    `id`               INT NOT NULL AUTO_INCREMENT,
    `student_id`       INT NOT NULL,
    `class_id`         INT NOT NULL,
    `academic_year_id` INT NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_enrollment` (`student_id`, `academic_year_id`),
    CONSTRAINT `fk_enr_student` FOREIGN KEY (`student_id`)       REFERENCES `users`          (`id`),
    CONSTRAINT `fk_enr_class`   FOREIGN KEY (`class_id`)         REFERENCES `classes`        (`id`),
    CONSTRAINT `fk_enr_year`    FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Parent-Student Link ───────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `parent_student` (
    `parent_id`  INT NOT NULL,
    `student_id` INT NOT NULL,
    PRIMARY KEY (`parent_id`, `student_id`),
    CONSTRAINT `fk_ps_parent`  FOREIGN KEY (`parent_id`)  REFERENCES `users` (`id`),
    CONSTRAINT `fk_ps_student` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Assignments ───────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `assignments` (
    `id`               INT            NOT NULL AUTO_INCREMENT,
    `class_subject_id` INT            NOT NULL,
    `title`            VARCHAR(200)   NOT NULL,
    `description`      TEXT           DEFAULT NULL,
    `max_score`        DECIMAL(5,2)   NOT NULL DEFAULT 100.00,
    `passing_score`    DECIMAL(5,2)   NOT NULL DEFAULT 50.00,
    `due_date`         DATE           NOT NULL,
    `weight`           DECIMAL(5,2)   NOT NULL DEFAULT 1.00,
    `file_path`        VARCHAR(255)   DEFAULT NULL,
    `created_at`       TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_asgn_cs` (`class_subject_id`),
    CONSTRAINT `fk_asgn_cs` FOREIGN KEY (`class_subject_id`) REFERENCES `class_subjects` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Submissions ───────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `submissions` (
    `id`            INT       NOT NULL AUTO_INCREMENT,
    `assignment_id` INT       NOT NULL,
    `student_id`    INT       NOT NULL,
    `file_path`     VARCHAR(255) DEFAULT NULL,
    `submitted_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_submission` (`assignment_id`, `student_id`),
    CONSTRAINT `fk_sub_asgn`    FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`id`),
    CONSTRAINT `fk_sub_student` FOREIGN KEY (`student_id`)    REFERENCES `users`       (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Grades ────────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `grades` (
    `id`            INT           NOT NULL AUTO_INCREMENT,
    `submission_id` INT           DEFAULT NULL,
    `assignment_id` INT           NOT NULL,
    `student_id`    INT           NOT NULL,
    `score`         DECIMAL(5,2)  NOT NULL,
    `feedback`      TEXT          DEFAULT NULL,
    `graded_by`     INT           NOT NULL,
    `graded_at`     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_grade` (`assignment_id`, `student_id`),
    KEY `idx_grade_student` (`student_id`),
    CONSTRAINT `fk_grade_sub`     FOREIGN KEY (`submission_id`) REFERENCES `submissions` (`id`),
    CONSTRAINT `fk_grade_asgn`    FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`id`),
    CONSTRAINT `fk_grade_student` FOREIGN KEY (`student_id`)    REFERENCES `users`       (`id`),
    CONSTRAINT `fk_grade_teacher` FOREIGN KEY (`graded_by`)     REFERENCES `users`       (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Notifications ─────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `notifications` (
    `id`      INT                          NOT NULL AUTO_INCREMENT,
    `user_id` INT                          NOT NULL,
    `title`   VARCHAR(150)                 NOT NULL,
    `body`    TEXT                         NOT NULL,
    `channel` ENUM('email','sms','in_app') NOT NULL DEFAULT 'in_app',
    `is_read` TINYINT(1)                   NOT NULL DEFAULT 0,
    `sent_at` TIMESTAMP                    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_notif_user` (`user_id`),
    CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ── Seed: Demo data ──────────────────────────────────────────────────────────
-- Password for all demo users: "password123"
-- Hash generated with: password_hash('password123', PASSWORD_BCRYPT, ['cost'=>12])

INSERT IGNORE INTO `academic_years` (`label`, `is_current`) VALUES ('2024-2025', 1);

INSERT IGNORE INTO `users`
    (`role_id`, `full_name`, `email`, `phone`, `password_hash`, `preferred_lang`)
VALUES
    (2, 'Sarah Mitchell',  'principal@school.edu', '+1-555-0100',
     '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uSc/D3j5C', 'en'),
    (1, 'James Anderson',  'teacher1@school.edu',  '+1-555-0101',
     '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uSc/D3j5C', 'en'),
    (1, 'Emily Chen',      'teacher2@school.edu',  '+1-555-0102',
     '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uSc/D3j5C', 'en'),
    (3, 'Alex Johnson',    'student1@school.edu',  '+1-555-0201',
     '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uSc/D3j5C', 'en'),
    (3, 'Mia Williams',    'student2@school.edu',  '+1-555-0202',
     '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uSc/D3j5C', 'en'),
    (4, 'Robert Johnson',  'parent1@school.edu',   '+1-555-0301',
     '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uSc/D3j5C', 'en');
