CREATE DATABASE IF NOT EXISTS student_db;
USE student_db;

CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  age INT NOT NULL,
  course VARCHAR(100) NOT NULL
);

INSERT INTO students (name, age, course) VALUES
('Mahek Dhebariya', 18, 'CSE'),
('Yatri Pavasiya', 19, 'IT'),
('Tulsi Dhameliya', 18, 'CE'),
('Hardi Patel', 20, 'CSE'),
('Priyal Rathod', 18, 'IT');
