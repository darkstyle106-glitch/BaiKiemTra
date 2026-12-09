CREATE DATABASE IF NOT EXISTS shop_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    price DECIMAL(12,2) NOT NULL DEFAULT 0,
    quantity INT NOT NULL DEFAULT 0,
    category_id INT NOT NULL,
    CONSTRAINT fk_products_categories
      FOREIGN KEY (category_id) REFERENCES categories(id)
      ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO categories (name) VALUES
('Điện thoại'), ('Laptop'), ('Phụ kiện');

INSERT INTO products (name, price, quantity, category_id) VALUES
('Điện thoại mẫu A', 4500000, 10, 1),
('Điện thoại mẫu B', 6200000, 7, 1),
('Laptop mẫu A', 15500000, 5, 2),
('Chuột không dây', 250000, 20, 3);
