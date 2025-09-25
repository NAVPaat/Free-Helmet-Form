-- Database schema
CREATE DATABASE IF NOT EXISTS helmet_claim;
USE helmet_claim;

-- Table for claims
CREATE TABLE IF NOT EXISTS claims (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    ic_number VARCHAR(20) NOT NULL UNIQUE,
    state VARCHAR(50) NOT NULL,
    profile_picture VARCHAR(255),
    claimed_at DATETIME NOT NULL
);

-- Table for settings
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value VARCHAR(100) NOT NULL
);

-- Default monthly limit
INSERT INTO settings (setting_key, setting_value)
VALUES ('monthly_limit', '200')
ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value);
