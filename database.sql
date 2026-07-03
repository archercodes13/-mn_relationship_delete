DROP DATABASE IF EXISTS mini_mn_delete_english;
CREATE DATABASE mini_mn_delete_english CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mini_mn_delete_english;

CREATE TABLE student (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100)
);

CREATE TABLE subject (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100)
);

CREATE TABLE student_subject (
    student_id INT,
    subject_id INT,
    PRIMARY KEY (student_id, subject_id)
);

INSERT INTO student (name) VALUES
('Anna'),
('Peter'),
('Jane');

INSERT INTO subject (name) VALUES
('Mathematics'),
('English'),
('Programming');

INSERT INTO student_subject (student_id, subject_id) VALUES
(1, 1),
(1, 3),
(2, 1),
(3, 2);
