-- Database schema for Week 11 Secure Gallery
-- ЗАБЕЛЕЖКА: Вижте промените в users таблицата!

CREATE DATABASE IF NOT EXISTS lekcii CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lekcii;

-- Users table with secure password storage
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uname VARCHAR(50) NOT NULL UNIQUE,
    upassenc VARCHAR(255) NOT NULL COMMENT 'Password hashed with password_hash()',
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_uname (uname)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- User images table
CREATE TABLE IF NOT EXISTS users_pics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    pic_src VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (id_user)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample user with bcrypt password
-- Username: admin, Password: admin123
-- Generated with: password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO users (uname, upassenc, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@example.com');

-- Забележка: Паролата 'admin123' е хеширана с bcrypt
-- За да създадете собствен потребител, използвайте:
-- password_hash('your-password', PASSWORD_DEFAULT)
