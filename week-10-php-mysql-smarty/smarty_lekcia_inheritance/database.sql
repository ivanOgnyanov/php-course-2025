-- База от данни за примера „Сайт за снимки със Smarty“.
-- Самостоятелна е - не зависи от базите от предишните седмици и не ги променя.
--
-- Изпълнява се веднъж като root:
--   phpMyAdmin -> SQL (без избрана база) -> поставете съдържанието и изпълнете
--   или: mysql -u root -p -e "source database.sql"
--
-- Може да се изпълни повторно - съществуващите таблици и данни не се изтриват.

CREATE DATABASE IF NOT EXISTS smarty_gallery
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE smarty_gallery;

-- Потребители. Паролата се пази само като хеш от password_hash().
CREATE TABLE IF NOT EXISTS users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Качени снимки. file_path е пътят спрямо папката на сайта, например pics/3f2a...c1.jpeg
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

-- Демонстрационен потребител: demo / Demo-2026!
INSERT IGNORE INTO users (username, password_hash)
VALUES ('demo', '$2y$10$gGrbQLjo09NNGcgmAn3jWunUJBpkDJ7XahqDDeVKdkS0axQNpMmTq');

-- Отделен акаунт за приложението - само четене и писане на данни в smarty_gallery.
-- Паролата трябва да съвпада с DB_PASS в config.php.
CREATE USER IF NOT EXISTS 'gallery_app'@'localhost' IDENTIFIED BY 'Gallery-App-2026!';
GRANT SELECT, INSERT, UPDATE, DELETE ON smarty_gallery.* TO 'gallery_app'@'localhost';
