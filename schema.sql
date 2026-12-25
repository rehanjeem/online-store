CREATE DATABASE IF NOT EXISTS demo_store CHARACTER SET utf8mb4;
USE demo_store;
CREATE TABLE IF NOT EXISTS admins (username VARCHAR(50) PRIMARY KEY, password_hash VARCHAR(255) NOT NULL);
CREATE TABLE IF NOT EXISTS products (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, description VARCHAR(255), price DECIMAL(10,2) NOT NULL);
CREATE TABLE IF NOT EXISTS orders (id INT AUTO_INCREMENT PRIMARY KEY, customer_name VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL, total DECIMAL(10,2) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS order_items (id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, product_name VARCHAR(100) NOT NULL, price DECIMAL(10,2) NOT NULL, qty INT NOT NULL, FOREIGN KEY (order_id) REFERENCES orders(id));
INSERT IGNORE INTO products (id, name, description, price) VALUES
(1,'Wireless Mouse','Compact 2.4 GHz mouse',12.50),(2,'USB Keyboard','Full-size wired keyboard',18.00),(3,'Laptop Stand','Adjustable aluminium stand',24.90)
