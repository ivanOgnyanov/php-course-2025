-- Подготовка на базата lekcii за версията secure/
-- Изпълнява се веднъж като root, СЛЕД lekcii.sql:
--   phpMyAdmin -> база lekcii -> SQL -> поставете съдържанието и изпълнете
--   или: mysql -u root -p lekcii -e "source setup.sql"

USE lekcii;

-- 1. Колона за хеша на паролата (password_hash).
--    Старите колони upass и upassenc стават незадължителни - новите потребители нямат парола в явен вид.
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NULL AFTER uname,
    MODIFY upass    VARCHAR(50)  NULL,
    MODIFY upassenc VARCHAR(100) NULL;

-- 2. Токени за „Запомни ме“.
--    user_id е INT, защото users.id е INT - типовете трябва да съвпадат за външния ключ.
CREATE TABLE IF NOT EXISTS remember_tokens (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT          NOT NULL,
    token_hash  CHAR(64)     NOT NULL UNIQUE,   -- SHA-256 на токена, не самият токен
    expires_at  DATETIME     NOT NULL,
    user_agent  VARCHAR(255) NULL,              -- от кое устройство/браузър
    created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Отделен акаунт за приложението - само четене и писане на данни в lekcii.
--    Паролата трябва да съвпада с DB_PASS в config.php.
CREATE USER IF NOT EXISTS 'lekcii_app'@'localhost' IDENTIFIED BY 'Lekcii-App-2026!';
GRANT SELECT, INSERT, UPDATE, DELETE ON lekcii.* TO 'lekcii_app'@'localhost';
