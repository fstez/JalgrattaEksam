-- Создание базы данных
CREATE DATABASE IF NOT EXISTS jalgrattaeksam CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE jalgrattaeksam;

-- Таблица категорий
CREATE TABLE IF NOT EXISTS category (
    Id int PRIMARY KEY AUTO_INCREMENT,
    Name varchar(60) NOT NULL
);

-- Таблица экзаменаторов
CREATE TABLE IF NOT EXISTS examier (
    Id int PRIMARY KEY AUTO_INCREMENT,
    Name varchar(40) NOT NULL,
    Surname varchar(50) NOT NULL
);

-- Таблица пользователей
CREATE TABLE IF NOT EXISTS users (
    Id int PRIMARY KEY AUTO_INCREMENT,
    Username varchar(50) NOT NULL UNIQUE,
    Email varchar(100) NOT NULL UNIQUE,
    Password varchar(255) NOT NULL,
    FullName varchar(100),
    Role enum('user', 'admin') DEFAULT 'user',
    CreatedAt datetime DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username (Username),
    INDEX idx_email (Email)
);

-- Таблица экзаменов
CREATE TABLE IF NOT EXISTS eksamid (
    ID int PRIMARY KEY AUTO_INCREMENT,
    Datee datetime NOT NULL,
    Place varchar(60) NOT NULL,
    Time varchar(10),
    Duration int NOT NULL,
    Examier int NOT NULL,
    Category int NOT NULL,
    FOREIGN KEY (Examier) REFERENCES examier(Id) ON DELETE RESTRICT,
    FOREIGN KEY (Category) REFERENCES category(Id) ON DELETE RESTRICT,
    INDEX idx_date (Datee),
    INDEX idx_examier (Examier),
    INDEX idx_category (Category)
);

-- Таблица регистраций на экзамены
CREATE TABLE IF NOT EXISTS exam_registrations (
    Id int PRIMARY KEY AUTO_INCREMENT,
    UserId int NOT NULL,
    ExamId int NOT NULL,
    RegisteredAt datetime DEFAULT CURRENT_TIMESTAMP,
    Status enum('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    FOREIGN KEY (UserId) REFERENCES users(Id) ON DELETE CASCADE,
    FOREIGN KEY (ExamId) REFERENCES eksamid(ID) ON DELETE CASCADE,
    UNIQUE KEY unique_registration (UserId, ExamId),
    INDEX idx_user (UserId),
    INDEX idx_exam (ExamId),
    INDEX idx_status (Status)
);
