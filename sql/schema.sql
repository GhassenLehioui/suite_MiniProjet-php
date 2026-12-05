-- Exercice 11 — PDO / MySQL : schéma de la base Nexora
CREATE DATABASE IF NOT EXISTS nexora CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nexora;

CREATE TABLE IF NOT EXISTS messages (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom        VARCHAR(80)  NOT NULL,
    email      VARCHAR(120) NOT NULL,
    sujet      ENUM('cloud','ia','securite','web') NOT NULL,
    message    TEXT         NOT NULL,
    lu         TINYINT(1)   NOT NULL DEFAULT 0,
    ip         VARCHAR(45)  NULL,
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_sujet (sujet),
    INDEX idx_created (created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS subscribers (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email      VARCHAR(120) NOT NULL UNIQUE,
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admins (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Compte de démonstration : admin / admin123 (à changer en production)
INSERT INTO admins (username, password_hash)
VALUES ('admin', '$2y$10$aRfZNTlHlqfMjz01WY1Zyez3DOD8CVd6uEJm1dBKt0.SLK/FkgIGa')
ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash);
