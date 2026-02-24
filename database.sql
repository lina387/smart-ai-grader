CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(100),
    role VARCHAR(20)
);

INSERT INTO users (name,email,password,role) VALUES
('Teacher','teacher@gmail.com','123','teacher'),
('Student','student@gmail.com','123','student');

CREATE TABLE grades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100),
    subject VARCHAR(100),
    marks INT,
    grade VARCHAR(5),
    feedback TEXT
);
