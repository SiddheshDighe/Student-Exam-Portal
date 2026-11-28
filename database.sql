-- Online Exam System: run this once in phpMyAdmin (Import) or the mysql CLI
CREATE DATABASE IF NOT EXISTS exam_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE exam_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS questions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  question VARCHAR(500) NOT NULL,
  choice1 VARCHAR(200) NOT NULL,
  choice2 VARCHAR(200) NOT NULL,
  choice3 VARCHAR(200) NOT NULL,
  choice4 VARCHAR(200) NOT NULL,
  correct TINYINT NOT NULL CHECK (correct BETWEEN 1 AND 4)
);

CREATE TABLE IF NOT EXISTS results (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  score INT NOT NULL,
  total INT NOT NULL,
  taken_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO questions (question, choice1, choice2, choice3, choice4, correct) VALUES
('Which language is used to style web pages?', 'HTML', 'CSS', 'SQL', 'PHP', 2),
('What does SQL stand for?', 'Structured Query Language', 'Simple Question Language', 'Sequential Query Logic', 'Standard Queue List', 1),
('Which HTML tag creates a hyperlink?', '<a>', '<link>', '<href>', '<p>', 1),
('Where does PHP code run?', 'In the browser', 'On the server', 'Inside the database only', 'On the printer', 2),
('Which SQL statement retrieves data from a table?', 'INSERT', 'UPDATE', 'SELECT', 'DELETE', 3),
('What does HTTP status code 404 mean?', 'Server error', 'Page not found', 'OK', 'Redirect', 2),
('Which of these is a relational database?', 'MySQL', 'HTML', 'CSS', 'Bootstrap', 1),
('What is the purpose of a primary key?', 'Encrypt data', 'Uniquely identify each row', 'Sort the table', 'Delete duplicates', 2),
('Which symbol starts a variable name in PHP?', '@', '$', '#', '&', 2),
('Which JavaScript keyword declares a constant?', 'var', 'let', 'const', 'static', 3);
