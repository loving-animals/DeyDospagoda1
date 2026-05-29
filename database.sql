CREATE DATABASE IF NOT EXISTS DeyDospagoda DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE DeyDospagoda;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NULL, -- Nullable for Google OAuth users
    google_id VARCHAR(255) NULL UNIQUE,
    role ENUM('Admin', 'Permission User', 'Normal User') DEFAULT 'Normal User',
    assigned_page VARCHAR(100) DEFAULT NULL, -- For Permission User restrictions
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Monks Table (ចំនួនព្រះសង្ឃ)
CREATE TABLE IF NOT EXISTS monks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    chhaya VARCHAR(100) NOT NULL UNIQUE,
    birthplace TEXT NOT NULL,
    phone VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Adsen Table (ព្រះសង្ឃមិនទើងឆាន់ - 1 time = 5000៛)
CREATE TABLE IF NOT EXISTS adsen_monk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    qty INT DEFAULT 1,
    money INT DEFAULT 5000,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Car Payment Table (ព្រះសង្ឃបង់ថ្លៃឡាន - 1 month = 45000៛)
CREATE TABLE IF NOT EXISTS car_monk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    payment_month VARCHAR(50) NOT NULL,
    money INT DEFAULT 45000,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT unique_monk_month UNIQUE (name, payment_month)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Study Absent Table (ព្រះសង្ឃអវត្តមានរៀន - 1 time = 10000៛)
CREATE TABLE IF NOT EXISTS study_monk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    qty INT DEFAULT 1,
    money INT DEFAULT 10000,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. News Table
CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    image_url VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Messages Table
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert a Default Administrator Account (Password: admin123)
INSERT INTO users (name, email, password, role) 
VALUES ('លោកគ្រូចៅអធិការ', 'admin@pagoda.com', '$2y$10$w3U6m86qG8pWhK4pD1g8eO6A9YyPzQ719BwExFpXJq7NUpZ/FwH6C', 'Admin')
ON DUPLICATE KEY UPDATE id=id;