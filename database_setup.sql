-- Pet Shelter database setup (MySQL)
-- Run: mysql -u <user> -p < database_setup.sql

CREATE DATABASE IF NOT EXISTS test_bd
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE test_bd;

-- Optional: disable checks while recreating schema
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS users_items;
DROP TABLE IF EXISTS donations;
DROP TABLE IF EXISTS items;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    surname VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    image VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    image VARCHAR(255) NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT NULL,
    gender ENUM('female', 'male', 'unisex') NOT NULL DEFAULT 'unisex',
    category_id INT UNSIGNED NULL,
    CONSTRAINT fk_items_categories
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE SET NULL
        ON UPDATE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE users_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    users_id INT UNSIGNED NOT NULL,
    pets_id INT UNSIGNED NOT NULL,
    image VARCHAR(255) NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT NULL,
    gender ENUM('female', 'male', 'unisex') NOT NULL DEFAULT 'unisex',
    category_id INT UNSIGNED NULL,
    CONSTRAINT uq_users_items UNIQUE (users_id, pets_id),
    CONSTRAINT fk_users_items_user
        FOREIGN KEY (users_id) REFERENCES users(id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,
    CONSTRAINT fk_users_items_item
        FOREIGN KEY (pets_id) REFERENCES items(id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,
    CONSTRAINT fk_users_items_categories
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE SET NULL
        ON UPDATE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE donations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(255) NOT NULL,
    card_number VARCHAR(32) NOT NULL,
    CVV VARCHAR(10) NOT NULL,
    date VARCHAR(20) NOT NULL,
    amount DECIMAL(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB;

-- Optional seed categories used by UI
INSERT INTO categories (title, image) VALUES
('Cats', 'categories/cats.jpg'),
('Dogs', 'categories/dogs.jpg');

-- Optional admin user:
-- Generate hash in PHP: password_hash('admin123', PASSWORD_DEFAULT)
-- Then replace <PASTE_HASH_HERE> below.
-- INSERT INTO users (name, surname, email, password, role)
-- VALUES ('Admin', 'User', 'admin@example.com', '<PASTE_HASH_HERE>', 'admin');
