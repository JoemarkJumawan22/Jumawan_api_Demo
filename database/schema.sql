CREATE DATABASE IF NOT EXISTS joemark_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE joemark_db;

CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO items (name, description, price) VALUES
('Sample Item 1', 'This is the first sample item.', 19.99),
('Sample Item 2', 'This is the second sample item.', 29.99),
('Sample Item 3', 'This is the third sample item.', 39.99);
