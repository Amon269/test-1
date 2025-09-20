-- SQL script to create database and table for the CRUD system
CREATE DATABASE IF NOT EXISTS org_records CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE org_records;

CREATE TABLE IF NOT EXISTS records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
