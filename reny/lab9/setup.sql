-- Өгөгдлийн сан үүсгэх
CREATE DATABASE IF NOT EXISTS lab9_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lab9_db;

-- Хэрэглэгчийн хүснэгт үүсгэх
CREATE TABLE IF NOT EXISTS login (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    lastname  VARCHAR(100) NOT NULL,
    firstname VARCHAR(100) NOT NULL,
    email     VARCHAR(150) NOT NULL UNIQUE,
    password  VARCHAR(255) NOT NULL,
    phone     VARCHAR(20)
);

-- Туршилтын өгөгдөл оруулах
INSERT INTO login (lastname, firstname, email, password, phone) VALUES
('Батболд', 'Нарандэлгэр', 'test@example.com', '123456', '99001122'),
('Ганболд',  'Өлзийбаяр',  'user@test.mn',     'pass123', '88776655');