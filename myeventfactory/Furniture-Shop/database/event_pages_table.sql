-- Run this SQL directly in your Hostinger phpMyAdmin or MySQL console
-- Database: u276796116_myevent

CREATE TABLE IF NOT EXISTS `event_pages` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `type` varchar(255) NOT NULL COMMENT 'birthday | baby-shower | naming-ceremony | rukhwat | concierge-service',
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `hero_image` varchar(255) DEFAULT NULL,
  `packages` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`packages`)),
  `gallery` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery`)),
  `testimonials` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`testimonials`)),
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `event_pages_type_unique` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Also register migration in Laravel migrations table
INSERT INTO `migrations` (`migration`, `batch`) 
VALUES ('2026_05_30_000000_create_event_pages_table', (SELECT COALESCE(MAX(batch),0)+1 FROM migrations AS m2))
ON DUPLICATE KEY UPDATE id=id;
