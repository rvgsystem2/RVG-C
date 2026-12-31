-- Sirf tab chalaiye jab server par "php artisan migrate" nahi chala sakte. phpMyAdmin > SQL mein.
CREATE TABLE IF NOT EXISTS `website_trades` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `work` varchar(40) NOT NULL,
  `hits` int unsigned NOT NULL DEFAULT 1,
  `setup` json NULL,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  UNIQUE KEY `website_trades_work_unique` (`work`)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
