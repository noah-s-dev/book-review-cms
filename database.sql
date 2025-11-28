-- Book Review CMS Database Schema
-- Create database and tables for the Book Review CMS

CREATE DATABASE IF NOT EXISTS book_review_cms;
USE book_review_cms;

-- Users table for authentication
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Reviews table for book reviews
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_title VARCHAR(255) NOT NULL,
    book_author VARCHAR(255) NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    review_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_book_title (book_title),
    INDEX idx_book_author (book_author),
    INDEX idx_rating (rating),
    INDEX idx_created_at (created_at)
);

-- Insert sample admin user (password: admin123)
INSERT INTO users (username, email, password_hash, first_name, last_name) VALUES 
('admin', 'admin@example.com', '$2y$10$X8bLuuuALJGcrd0sqXTfMO/PYXy8LNiISGlzNktxc46x2DrpKlcWW', 'Admin', 'User');

-- Insert sample reviews
INSERT INTO reviews (user_id, book_title, book_author, rating, review_text) VALUES 
(1, 'The Great Gatsby', 'F. Scott Fitzgerald', 5, 'A masterpiece of American literature. Fitzgerald\'s prose is beautiful and the story is both tragic and compelling. The themes of wealth, love, and the American Dream are expertly woven throughout.'),
(1, '1984', 'George Orwell', 5, 'A chilling and prophetic novel that remains incredibly relevant today. Orwell\'s vision of a totalitarian future is both terrifying and thought-provoking. A must-read for anyone interested in dystopian fiction.'),
(1, 'To Kill a Mockingbird', 'Harper Lee', 4, 'A powerful story about justice, morality, and growing up in the American South. Lee\'s characters are well-developed and the narrative tackles important social issues with grace and sensitivity.');

