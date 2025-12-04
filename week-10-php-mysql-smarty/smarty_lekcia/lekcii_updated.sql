-- ============================================
-- ОБНОВЕНА DATABASE SCHEMA ЗА SMARTY ПРОЕКТ
-- ============================================
-- ЗАБЕЛЕЖКА: Този файл демонстрира модерни database практики:
-- - utf8mb4 charset (поддръжка на пълен Unicode, включително emoji)
-- - PRIMARY KEY и AUTO_INCREMENT
-- - FOREIGN KEY constraints (референциална цялост)
-- - Indexes за по-бърза производителност
-- - Timestamps (created_at, updated_at)
-- - Bcrypt hashed пароли вместо MySQL PASSWORD()
-- ============================================

--
-- БД: `lekcii`
--

-- Използване на utf8mb4 за пълна Unicode поддръжка
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- --------------------------------------------------------

--
-- Структура на таблица `users`
-- ЗАБЕЛЕЖКА: Съхранява потребителски акаунти с bcrypt hashed пароли
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Уникален идентификатор на потребителя',
  `uname` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Потребителско име',
  `upass` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Парола в plain text (DEPRECATED - за учебни цели)',
  `upassenc` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Bcrypt hashed парола (използва се за автентикация)',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Дата на създаване на акаунта',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Дата на последна промяна',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uname` (`uname`),
  KEY `idx_uname` (`uname`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Таблица с потребителски акаунти';

--
-- Данни за таблица `users`
-- ЗАБЕЛЕЖКА: Паролите са hash-нати с bcrypt (password_hash в PHP)
-- Парола за ivan: 123
-- Парола за petr: 321
--

INSERT INTO `users` (`id`, `uname`, `upass`, `upassenc`, `created_at`, `updated_at`) VALUES
(1, 'ivan', '123', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
(2, 'petr', '321', '$2y$10$eEh8hqPZw5FqHbcHVyNBOeRiPTmLM5qVJj0v7xH9mZHJdqXaQ4Zx6', NOW(), NOW());

-- Хеш-овете по-горе са генерирани с:
-- password_hash('123', PASSWORD_DEFAULT) и password_hash('321', PASSWORD_DEFAULT)

-- --------------------------------------------------------

--
-- Структура на таблица `users_pics`
-- ЗАБЕЛЕЖКА: Съхранява качени снимки на потребителите
--

DROP TABLE IF EXISTS `users_pics`;
CREATE TABLE `users_pics` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Уникален идентификатор на снимката',
  `id_user` int(11) UNSIGNED NOT NULL COMMENT 'ID на потребителя (foreign key към users)',
  `pic_src` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Път до файла със снимката',
  `original_filename` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Оригинално име на файла',
  `file_size` int(11) DEFAULT NULL COMMENT 'Размер на файла в bytes',
  `mime_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'MIME type на файла',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Дата на качване',
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`id_user`),
  KEY `idx_created_at` (`created_at`),
  CONSTRAINT `fk_users_pics_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Таблица със снимки на потребителите';

--
-- Данни за таблица `users_pics`
-- ЗАБЕЛЕЖКА: Примерни данни (файловете може да не съществуват)
--

INSERT INTO `users_pics` (`id`, `id_user`, `pic_src`, `original_filename`, `file_size`, `mime_type`, `created_at`) VALUES
(1, 1, 'pics/1242014100101_DSC3001.jpg', 'DSC3001.jpg', NULL, 'image/jpeg', NOW()),
(2, 1, 'pics/1242014100150Netherlands-15.jpg', 'Netherlands-15.jpg', NULL, 'image/jpeg', NOW()),
(3, 1, 'pics/1242014100536y96trs_4.jpg', 'y96trs_4.jpg', NULL, 'image/jpeg', NOW()),
(4, 1, 'pics/1242014100546r0ejh3_4.jpg', 'r0ejh3_4.jpg', NULL, 'image/jpeg', NOW());

-- --------------------------------------------------------

--
-- ОПЦИОНАЛНА Таблица: `auth_tokens`
-- ЗАБЕЛЕЖКА: За production-ready "Remember Me" функционалност
-- За учебни цели може да не се използва
--

DROP TABLE IF EXISTS `auth_tokens`;
CREATE TABLE `auth_tokens` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) UNSIGNED NOT NULL COMMENT 'ID на потребителя',
  `token_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Hashed authentication token',
  `expires_at` timestamp NOT NULL COMMENT 'Дата на изтичане на токена',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_token_hash` (`token_hash`),
  KEY `idx_expires_at` (`expires_at`),
  CONSTRAINT `fk_auth_tokens_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Токени за Remember Me функционалност';

-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================
-- ИНСТРУКЦИИ ЗА ИЗПОЛЗВАНЕ:
-- ============================================
--
-- 1. Създайте базата данни:
--    CREATE DATABASE lekcii CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
--
-- 2. Изпълнете този SQL файл:
--    mysql -u root -p lekcii < lekcii_updated.sql
--
-- 3. Или от phpMyAdmin:
--    - Отворете базата lekcii
--    - Изберете Import
--    - Качете този файл
--
-- МИГРАЦИЯ ОТ СТАРИЯ SCHEMA:
-- Ако имате съществуваща база данни с данни:
--
-- 1. Backup на съществуващите данни:
--    mysqldump -u root -p lekcii > lekcii_backup.sql
--
-- 2. Обновете паролите на потребителите:
--    UPDATE users SET upassenc = '$2y$10$...' WHERE id = 1;
--    (Използвайте PHP скрипт за генериране на bcrypt hash-ове)
--
-- 3. Добавете новите колони:
--    ALTER TABLE users ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;
--    ALTER TABLE users_pics ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;
--    ALTER TABLE users_pics ADD PRIMARY KEY (`id`);
--    ALTER TABLE users_pics MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- ============================================
