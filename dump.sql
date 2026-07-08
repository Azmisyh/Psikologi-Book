-- SQL dump generated from project migrations and seeders
-- Use with MySQL/MariaDB
-- Import into an existing database selected in phpMyAdmin.
SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `fines`;
DROP TABLE IF EXISTS `loans`;
DROP TABLE IF EXISTS `members`;
DROP TABLE IF EXISTS `books`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `cache_locks`;
DROP TABLE IF EXISTS `cache`;
DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `job_batches`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `remember_token` VARCHAR(100) DEFAULT NULL,
  `role` VARCHAR(50) NOT NULL DEFAULT 'user',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `books` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `author` VARCHAR(255) NOT NULL,
  `publisher` VARCHAR(255) DEFAULT NULL,
  `year` YEAR DEFAULT NULL,
  `stock` INT NOT NULL DEFAULT 0,
  `category_id` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `books_category_id_index` (`category_id`),
  CONSTRAINT `books_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `members` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(255) DEFAULT NULL,
  `address` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `members_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `loans` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `member_id` BIGINT UNSIGNED NOT NULL,
  `book_id` BIGINT UNSIGNED NOT NULL,
  `borrow_date` DATE NOT NULL,
  `return_date` DATE DEFAULT NULL,
  `status` VARCHAR(50) NOT NULL DEFAULT 'borrowed',
  `fine_amount` DECIMAL(10,2) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `loans_member_id_index` (`member_id`),
  KEY `loans_book_id_index` (`book_id`),
  CONSTRAINT `loans_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  CONSTRAINT `loans_book_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `fines` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `loan_id` BIGINT UNSIGNED NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `status` VARCHAR(50) NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fines_loan_id_index` (`loan_id`),
  CONSTRAINT `fines_loan_id_foreign` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` VARCHAR(255) NOT NULL,
  `user_id` BIGINT UNSIGNED DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` TEXT DEFAULT NULL,
  `payload` LONGTEXT NOT NULL,
  `last_activity` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
  `key` VARCHAR(255) NOT NULL,
  `value` MEDIUMTEXT NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` VARCHAR(255) NOT NULL,
  `owner` VARCHAR(255) NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` VARCHAR(255) NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `attempts` TINYINT UNSIGNED NOT NULL,
  `reserved_at` INT DEFAULT NULL,
  `available_at` INT NOT NULL,
  `created_at` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `total_jobs` INT NOT NULL,
  `pending_jobs` INT NOT NULL,
  `failed_jobs` INT NOT NULL,
  `failed_job_ids` LONGTEXT NOT NULL,
  `options` MEDIUMTEXT DEFAULT NULL,
  `cancelled_at` INT DEFAULT NULL,
  `created_at` INT NOT NULL,
  `finished_at` INT DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(255) NOT NULL,
  `connection` TEXT NOT NULL,
  `queue` TEXT NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `exception` LONGTEXT NOT NULL,
  `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`,`name`,`email`,`email_verified_at`,`password`,`remember_token`,`role`,`created_at`,`updated_at`) VALUES
(1,'Admin Perpustakaan','admin@example.com',NOW(),'password','', 'admin', NOW(), NOW()),
(2,'Petugas','petugas@example.com',NOW(),'password','', 'petugas', NOW(), NOW());

INSERT INTO `categories` (`id`,`name`,`description`,`created_at`,`updated_at`) VALUES
(1,'Sastra','Buku sastra dan karya fiksi',NOW(),NOW()),
(2,'Psikologi','Buku ilmu psikologi dan pengembangan diri',NOW(),NOW()),
(3,'Teknologi','Buku tentang teknologi dan pemrograman',NOW(),NOW());

INSERT INTO `books` (`id`,`title`,`author`,`publisher`,`year`,`stock`,`category_id`,`created_at`,`updated_at`) VALUES
(1,'Belajar Laravel','Andi Pratama','Gramedia','2020',5,3,NOW(),NOW()),
(2,'Psikologi Remaja','Siti Aminah','Pustaka','2018',3,2,NOW(),NOW()),
(3,'Novel Senja','Budi Santoso','Indah Press','2019',2,1,NOW(),NOW()),
(4,'Algoritma dan Struktur Data','Rizki H','TechBooks','2017',4,3,NOW(),NOW()),
(5,'Terapi Kognitif','Dewi Lestari','MindPress','2016',1,2,NOW(),NOW()),
(6,'Cerita Rakyat','Anonim','FolkPress','2015',6,1,NOW(),NOW()),
(7,'Pemrograman PHP','Agus Kurniawan','CodeHouse','2021',2,3,NOW(),NOW()),
(8,'Manajemen Emosi','Lina Putri','SelfHelp','2014',2,2,NOW(),NOW());

INSERT INTO `members` (`id`,`name`,`email`,`phone`,`address`,`created_at`,`updated_at`) VALUES
(1,'Member Satu','member1@example.com','081234567890','Jl. Mawar 1',NOW(),NOW()),
(2,'Member Dua','member2@example.com','081234567891','Jl. Mawar 2',NOW(),NOW()),
(3,'Member Tiga','member3@example.com','081234567892','Jl. Mawar 3',NOW(),NOW()),
(4,'Member Empat','member4@example.com','081234567893','Jl. Mawar 4',NOW(),NOW()),
(5,'Member Lima','member5@example.com','081234567894','Jl. Mawar 5',NOW(),NOW()),
(6,'Member Enam','member6@example.com','081234567895','Jl. Mawar 6',NOW(),NOW());

INSERT INTO `loans` (`id`,`member_id`,`book_id`,`borrow_date`,`return_date`,`status`,`fine_amount`,`created_at`,`updated_at`) VALUES
(1,1,1,'2026-06-01',NULL,'borrowed',0.00,NOW(),NOW()),
(2,2,2,'2026-06-05',NULL,'borrowed',0.00,NOW(),NOW()),
(3,3,3,'2026-06-10',NULL,'borrowed',0.00,NOW(),NOW()),
(4,4,4,'2026-06-15','2026-06-20','returned',0.00,NOW(),NOW());

INSERT INTO `fines` (`id`,`loan_id`,`amount`,`status`,`created_at`,`updated_at`) VALUES
(1,1,5000.00,'pending',NOW(),NOW()),
(2,2,6000.00,'pending',NOW(),NOW()),
(3,3,7000.00,'pending',NOW(),NOW()),
(4,4,8000.00,'paid',NOW(),NOW());

SET FOREIGN_KEY_CHECKS=1;
