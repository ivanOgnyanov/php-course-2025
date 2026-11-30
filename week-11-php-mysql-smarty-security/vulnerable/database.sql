-- База от данни за лабораторията с уязвим код (седмица 11).
-- Самостоятелна е - не зависи от другите бази от курса и не ги променя.
--
-- Изпълнява се като root:
--   phpMyAdmin -> SQL (без избрана база) -> поставете съдържанието и изпълнете
--   или: mysql -u root -p -e "source database.sql"
--
-- Повторното изпълнение връща таблиците в началното им състояние.
-- Същото прави и бутонът „Възстанови базата“ на началната страница на лабораторията.

CREATE DATABASE IF NOT EXISTS vulnerable_lab
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE vulnerable_lab;

-- BEGIN LAB DATA (тази част се изпълнява и от reset.php)
DROP TABLE IF EXISTS notes;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS users;

-- ❌ НАРОЧНО: колоната password пази паролите в явен вид (A04).
-- Колоната password_hash съдържа хешове на същите пароли - използва се само от решенията в solutions/.
-- В истинска база има само password_hash.
CREATE TABLE users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    password      VARCHAR(50)  NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    email         VARCHAR(100) NOT NULL,
    role          ENUM('user', 'admin') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB;

CREATE TABLE messages (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    author     VARCHAR(50)  NOT NULL,
    body       TEXT         NOT NULL,
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE notes (
    id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    title   VARCHAR(100) NOT NULL,
    body    TEXT         NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO users (id, username, password, password_hash, email, role) VALUES
    (1, 'admin',  'Adm1n-Not-In-Any-List-2026', '$2y$10$O.2bBySieERUqcfglRBZPuXGKdAok9H6WuWKSji.7vt5JIdOCc7hO', 'admin@lab.example', 'admin'),
    (2, 'georgi', 'georgi123', '$2y$10$JbIvugr69t8tVDK3sSGPEe0QJU5r8IHQzVuTn.vOnH8DFsVSyA2Jm', 'georgi@lab.example', 'user'),
    (3, 'maria',  'maria1990', '$2y$10$JFjzmUWF3RGsyqQ2Qu3NWeSuYOC1T92KFV88.TIYyKlIIjm.YTIK.', 'maria@lab.example', 'user');

INSERT INTO messages (author, body) VALUES
    ('georgi', 'Здравейте! Някой знае ли кога е изпитът по сървърно програмиране?'),
    ('maria', 'В сесията, но първо трябва да предадем курсовите проекти.'),
    ('admin', 'Напомняне: не споделяйте паролите си с никого.');

INSERT INTO notes (user_id, title, body) VALUES
    (1, 'Служебни данни', 'Wi-Fi в кабинета: Lab-Office / паролата е на бележка под клавиатурата.'),
    (2, 'Идеи за курсовата', 'Сайт за снимки с вход, роли и качване на файлове.'),
    (2, 'Пазаруване', 'Кафе, флашка 64 GB, тетрадка.'),
    (3, 'Лично', 'Рожден ден на Георги - 15 май. Да купя подарък.');
-- END LAB DATA

-- Акаунт на приложението.
-- ❌ НАРОЧНО: всички права върху базата (вкл. DROP) - за да „успее“ упражнение 4.
-- Защитената версия (../secure/database.sql) дава само SELECT, INSERT, UPDATE, DELETE.
CREATE USER IF NOT EXISTS 'vulnerable_lab_app'@'localhost' IDENTIFIED BY 'Vulnerable-Lab-2026!';
GRANT ALL PRIVILEGES ON vulnerable_lab.* TO 'vulnerable_lab_app'@'localhost';
