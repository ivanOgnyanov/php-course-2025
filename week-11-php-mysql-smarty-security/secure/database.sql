-- База от данни за примера „Сайт за снимки - защитена версия“ (седмица 11).
-- Самостоятелна е - не зависи от базите от предишните седмици и не ги променя.
--
-- Изпълнява се веднъж като root:
--   phpMyAdmin -> SQL (без избрана база) -> поставете съдържанието и изпълнете
--   или: mysql -u root -p -e "source database.sql"
--
-- Може да се изпълни повторно - съществуващите таблици и данни не се изтриват.

CREATE DATABASE IF NOT EXISTS secure_gallery
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE secure_gallery;

-- Потребители. Паролата се пази само като хеш от password_hash().
-- role определя достъпа до администраторските страници (вж. requireRole() в src/auth.php).
CREATE TABLE IF NOT EXISTS users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Качени снимки. file_path е пътят спрямо public/, например pics/3f2a...c1.jpeg
CREATE TABLE IF NOT EXISTS photos (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    file_path   VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Токени за „Запомни ме“. В базата се пази SHA-256 хеш на токена, а не самият токен.
CREATE TABLE IF NOT EXISTS remember_tokens (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    token_hash  CHAR(64)     NOT NULL UNIQUE,
    expires_at  DATETIME     NOT NULL,
    user_agent  VARCHAR(255) NULL,
    created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Неуспешни опити за вход - за ограничаването им (вж. src/login_attempts.php)
CREATE TABLE IF NOT EXISTS login_attempts (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username     VARCHAR(50) NOT NULL,
    ip_address   VARCHAR(45) NOT NULL,          -- 45 символа побират и IPv6
    attempted_at TIMESTAMP   DEFAULT CURRENT_TIMESTAMP,
    INDEX (ip_address, attempted_at)
) ENGINE=InnoDB;

-- Демонстрационни потребители:
--   demo  / Demo-Gallery-2026   (роля user)
--   admin / Admin-Gallery-2026  (роля admin)
INSERT IGNORE INTO users (username, password_hash, role) VALUES
    ('demo',  '$2y$10$AETjaiXXpQFcxhVO5Ec30.EtUG5MWiUFM9cNS08qpuow7HZ//s7o6', 'user'),
    ('admin', '$2y$10$32dbEX531e8ax3KmkUVDCeCdmcGl9jfP0SK3eUZvssMRkLdVyFRLe', 'admin');

-- Отделен акаунт за приложението - само четене и писане на данни в secure_gallery.
-- Без DROP, ALTER, CREATE: дори при SQL инжекция таблиците не могат да бъдат изтрити.
-- Паролата трябва да съвпада с DB_PASS в .env.
CREATE USER IF NOT EXISTS 'secure_gallery_app'@'localhost' IDENTIFIED BY 'Secure-Gallery-App-2026!';
GRANT SELECT, INSERT, UPDATE, DELETE ON secure_gallery.* TO 'secure_gallery_app'@'localhost';
