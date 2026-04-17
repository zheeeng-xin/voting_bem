CREATE DATABASE voting_bem;
USE voting_bem;
CREATE TABLE voting (
id INT AUTO_INCREMENT PRIMARY KEY,
nama VARCHAR(100),
nim VARCHAR(50),
jurusan VARCHAR(100),
pilihan ENUM('1','2')
);