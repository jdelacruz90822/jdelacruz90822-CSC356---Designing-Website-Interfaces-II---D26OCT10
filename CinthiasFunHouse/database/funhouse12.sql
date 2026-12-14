-- Import this file through phpMyAdmin's Import tab.
CREATE DATABASE IF NOT EXISTS cinthias_fun_house
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE cinthias_fun_house;

CREATE TABLE IF NOT EXISTS scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    player_name VARCHAR(50) NOT NULL,
    score INT NOT NULL DEFAULT 0,
    date_played TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
