-- Suha Jewellery Shop Database
CREATE DATABASE IF NOT EXISTS suha_jewellery;
USE suha_jewellery;

-- Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    stock INT DEFAULT 0,
    featured BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Admin Table
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Sample Categories
INSERT INTO categories (name, description, image) VALUES
('Necklaces', 'Beautiful necklaces for every occasion', 'necklace-category.jpg'),
('Rings', 'Elegant rings to express your style', 'ring-category.jpg'),
('Earrings', 'Stunning earrings to complete your look', 'earring-category.jpg'),
('Bracelets', 'Charming bracelets for your wrist', 'bracelet-category.jpg');

-- Insert Sample Products
INSERT INTO products (category_id, name, description, price, image, stock, featured) VALUES
(1, 'Diamond Pendant Necklace', 'Exquisite diamond pendant necklace with 18K gold chain. Perfect for special occasions.', 2999.99, 'diamond-pendant.jpg', 15, 1),
(1, 'Pearl Strand Necklace', 'Classic white pearl strand necklace, timeless elegance.', 899.99, 'pearl-necklace.jpg', 20, 1),
(2, 'Solitaire Diamond Ring', 'Stunning solitaire diamond ring in platinum setting.', 4999.99, 'solitaire-ring.jpg', 10, 1),
(2, 'Gold Wedding Band', 'Traditional 18K gold wedding band, simple and elegant.', 1299.99, 'gold-band.jpg', 25, 0),
(3, 'Diamond Stud Earrings', 'Brilliant diamond stud earrings, perfect for daily wear.', 1999.99, 'diamond-stud.jpg', 18, 1),
(3, 'Gold Hoop Earrings', 'Elegant gold hoop earrings, versatile and stylish.', 599.99, 'gold-hoop.jpg', 30, 0),
(4, 'Tennis Bracelet', 'Diamond tennis bracelet with 18K gold links.', 3499.99, 'tennis-bracelet.jpg', 12, 1),
(4, 'Charm Bracelet', 'Delicate charm bracelet with multiple pendants.', 799.99, 'charm-bracelet.jpg', 22, 0);

-- Insert Admin (password: admin123 - you should change this!)
INSERT INTO admin (username, password, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@suha.com');

