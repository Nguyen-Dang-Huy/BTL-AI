CREATE DATABASE IF NOT EXISTS web_company CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE web_company;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    avatar VARCHAR(255) DEFAULT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL
);

INSERT INTO users (name, email, password, role, created_at, updated_at)
VALUES (
    'Admin',
    'admin@example.com',
    '$2y$10$pSzk2ccSopx6x/e5Dw7bmeWwE9XxTH7Y6fRj6VK0f96mVd0CvM6x2',
    'admin',
    NOW(),
    NOW()
);
