-- =====================================================
-- Sen Reservation - Script de création de la base
-- =====================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Création de la base de données
CREATE DATABASE IF NOT EXISTS `sen_reservation` 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sen_reservation`;

-- -----------------------------------------------------
-- Table: users
-- -----------------------------------------------------
DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `bookings`;
DROP TABLE IF EXISTS `services`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'client', 'prestataire') NOT NULL DEFAULT 'client',
    `phone` VARCHAR(20) NULL,
    `address` TEXT NULL,
    `avatar` VARCHAR(255) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_users_email` (`email`),
    INDEX `idx_users_role` (`role`)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Table: categories
-- -----------------------------------------------------
CREATE TABLE `categories` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `description` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_categories_slug` (`slug`)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Table: services
-- -----------------------------------------------------
CREATE TABLE `services` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `category_id` INT UNSIGNED NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `slug` VARCHAR(220) NOT NULL,
    `description` TEXT NOT NULL,
    `price` DECIMAL(10, 2) NOT NULL,
    `duration` INT UNSIGNED DEFAULT 60 COMMENT 'Durée en minutes',
    `image` VARCHAR(255) NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE RESTRICT,
    INDEX `idx_services_user` (`user_id`),
    INDEX `idx_services_category` (`category_id`),
    INDEX `idx_services_price` (`price`),
    INDEX `idx_services_active` (`is_active`),
    UNIQUE KEY `unique_service_slug_user` (`user_id`, `slug`)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Table: bookings
-- -----------------------------------------------------
CREATE TABLE `bookings` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `service_id` INT UNSIGNED NOT NULL,
    `client_id` INT UNSIGNED NOT NULL,
    `date` DATE NOT NULL,
    `time` TIME NOT NULL,
    `status` ENUM('en_attente', 'accepte', 'refuse', 'termine', 'annule') NOT NULL DEFAULT 'en_attente',
    `notes` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`client_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_bookings_service` (`service_id`),
    INDEX `idx_bookings_client` (`client_id`),
    INDEX `idx_bookings_date` (`date`),
    INDEX `idx_bookings_status` (`status`)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Table: reviews
-- -----------------------------------------------------
CREATE TABLE `reviews` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `booking_id` INT UNSIGNED NOT NULL UNIQUE,
    `rating` TINYINT UNSIGNED NOT NULL CHECK (rating BETWEEN 1 AND 5),
    `comment` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE CASCADE,
    INDEX `idx_reviews_rating` (`rating`)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Table: payments
-- -----------------------------------------------------
CREATE TABLE `payments` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `booking_id` INT UNSIGNED NOT NULL,
    `amount` DECIMAL(10, 2) NOT NULL,
    `status` ENUM('en_attente', 'paye', 'rembourse', 'echoue') NOT NULL DEFAULT 'en_attente',
    `payment_method` VARCHAR(50) DEFAULT 'especes',
    `transaction_id` VARCHAR(100) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE CASCADE,
    INDEX `idx_payments_booking` (`booking_id`),
    INDEX `idx_payments_status` (`status`)
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;

-- -----------------------------------------------------
-- Données initiales
-- -----------------------------------------------------

-- Catégories par défaut
INSERT INTO `categories` (`name`, `slug`, `description`) VALUES
('Coiffure', 'coiffure', 'Services de coiffure et coiffeur'),
('Bien-être', 'bien-etre', 'Massage, spa et soins'),
('Ménage', 'menage', 'Services de ménage et nettoyage'),
('Cours particuliers', 'cours-particuliers', 'Soutien scolaire et formations'),
('Dépannage', 'depannage', 'Plomberie, électricité, réparations'),
('Autre', 'autre', 'Autres services locaux');

-- Admin par défaut: admin@senreservation.com / password
-- Exécutez "php database/seed.php" pour définir le mot de passe Admin123!
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Administrateur', 'admin@senreservation.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
