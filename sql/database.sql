-- IAPT Internship Portal Database Schema
-- Complete database setup with all tables and sample data

-- Create database (uncomment and modify if needed)
-- CREATE DATABASE iapt_portal;
-- USE iapt_portal;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','mentor','intern') NOT NULL
);

-- Mentors table
CREATE TABLE mentors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Interns table
CREATE TABLE interns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    mentor_id INT,
    domain VARCHAR(100),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (mentor_id) REFERENCES mentors(id) ON DELETE SET NULL
);

-- Tasks table
CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    intern_id INT NOT NULL,
    task_date DATE NOT NULL,
    description TEXT NOT NULL,
    status ENUM('pending','completed') DEFAULT 'pending',
    FOREIGN KEY (intern_id) REFERENCES interns(id) ON DELETE CASCADE
);

-- Logs table (includes repo_link and rating columns)
CREATE TABLE logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    intern_id INT NOT NULL,
    log_date DATE NOT NULL,
    content TEXT NOT NULL,
    repo_link VARCHAR(255) NULL,
    rating INT NULL,
    FOREIGN KEY (intern_id) REFERENCES interns(id) ON DELETE CASCADE
);

-- Evaluations table
CREATE TABLE evaluations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mentor_id INT NOT NULL,
    intern_id INT NOT NULL,
    score INT NOT NULL,
    star_rating INT NOT NULL,
    comments TEXT,
    eval_date DATE NOT NULL,
    FOREIGN KEY (mentor_id) REFERENCES mentors(id) ON DELETE CASCADE,
    FOREIGN KEY (intern_id) REFERENCES interns(id) ON DELETE CASCADE
);

-- Sample data for testing
INSERT INTO users (username, password, role) VALUES
('admin1', SHA2('adminpass',256), 'admin'),
('mentor1', SHA2('mentorpass',256), 'mentor'),
('intern1', SHA2('internpass',256), 'intern');

INSERT INTO mentors (user_id, name, email) VALUES
(2, 'Mentor One', 'mentor1@example.com');

INSERT INTO interns (user_id, name, email, mentor_id, domain) VALUES
(3, 'Intern One', 'intern1@example.com', 1, 'Web Development');

INSERT INTO tasks (intern_id, task_date, description, status) VALUES
(1, CURDATE(), 'Complete project setup', 'pending');

INSERT INTO logs (intern_id, log_date, content, repo_link) VALUES
(1, CURDATE(), 'Set up the project and database.', 'https://github.com/example/repo');

INSERT INTO evaluations (mentor_id, intern_id, score, star_rating, comments, eval_date) VALUES
(1, 1, 8, 4, 'Good start!', CURDATE());
