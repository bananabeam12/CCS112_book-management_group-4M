CREATE DATABASE IF NOT EXISTS book_management; -- dont change db name, is used in docker-compose
USE book_management;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    isbn VARCHAR(50) NOT NULL UNIQUE,
    category_id INT,
    year_published INT,
    quantity INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

INSERT INTO categories (name) VALUES
    ('Fiction'), ('Science'), ('Technology'), ('History');

INSERT INTO books (title, author, isbn, category_id, year_published, quantity) VALUES
    ('Clean Code', 'Robert C. Martin', '9780132350884', 3, 2008, 5),
    ('A Brief History of Time', 'Stephen Hawking', '9780553380163', 2, 1988, 3),
    ('1984', 'George Orwell', '9780451524935', 1, 1949, 7);