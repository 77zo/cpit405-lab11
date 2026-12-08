-- Abdulaziz Bukhari - 2338742
CREATE DATABASE IF NOT EXISTS movie_night_lab11 CHARACTER SET utf8mb4;
USE movie_night_lab11;
CREATE TABLE IF NOT EXISTS users (id INT PRIMARY KEY AUTO_INCREMENT, email VARCHAR(254) NOT NULL UNIQUE, name VARCHAR(80) NOT NULL, secret VARCHAR(255) NOT NULL);
CREATE TABLE IF NOT EXISTS rooms (code CHAR(8) PRIMARY KEY, title VARCHAR(100) NOT NULL, host INT NOT NULL REFERENCES users(id), phase ENUM('nominating','voting','closed') NOT NULL DEFAULT 'nominating', round_no INT NOT NULL DEFAULT 1, created_at TIMESTAMP(6) DEFAULT CURRENT_TIMESTAMP(6));
CREATE TABLE IF NOT EXISTS members (room CHAR(8) NOT NULL REFERENCES rooms(code) ON DELETE CASCADE, user_id INT NOT NULL REFERENCES users(id), PRIMARY KEY(room,user_id));
CREATE TABLE IF NOT EXISTS nominees (id INT PRIMARY KEY AUTO_INCREMENT, room CHAR(8) NOT NULL REFERENCES rooms(code), movie_id VARCHAR(64) NOT NULL, title VARCHAR(255) NOT NULL, poster VARCHAR(512) NOT NULL, active BOOLEAN DEFAULT TRUE, UNIQUE(room,movie_id));
CREATE TABLE IF NOT EXISTS votes (room CHAR(8) NOT NULL REFERENCES rooms(code), round_no INT NOT NULL, voter INT NOT NULL REFERENCES users(id), nominee INT NOT NULL REFERENCES nominees(id), PRIMARY KEY(room,round_no,voter));

INSERT IGNORE INTO users (name, email, secret) VALUES
 ('Example Host', 'sample-host@example.test', '!disabled-seed-account'),
 ('Example Guest', 'sample-guest@example.test', '!disabled-seed-account');
INSERT IGNORE INTO rooms (code, title, host, phase)
 SELECT 'DECAFB01', 'Sample Movie Night', id, 'closed' FROM users WHERE email = 'sample-host@example.test';
INSERT IGNORE INTO members (room, user_id)
 SELECT 'DECAFB01', id FROM users WHERE email IN ('sample-host@example.test', 'sample-guest@example.test');
INSERT IGNORE INTO nominees (room, movie_id, title, poster)
 VALUES ('DECAFB01', 'tt1375666', 'Inception', ''), ('DECAFB01', 'tt0816692', 'Interstellar', '');
INSERT IGNORE INTO votes (room, round_no, voter, nominee)
 SELECT 'DECAFB01', 1, u.id, n.id FROM users u
 JOIN nominees n ON n.room = 'DECAFB01' AND n.movie_id = 'tt1375666'
 WHERE u.email IN ('sample-host@example.test', 'sample-guest@example.test');

