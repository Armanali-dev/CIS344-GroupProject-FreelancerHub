CREATE DATABASE freelancerhub; 
USE freelancerhub; 

-- USERS TABLE
CREATE TABLE users ( 
id INT AUTO_INCREMENT PRIMARY KEY, 
username VARCHAR(100) NOT NULL, 
email VARCHAR(100) UNIQUE NOT NULL, 
password VARCHAR(255) NOT NULL, 
role ENUM('client','freelancer') NOT NULL 
); 

-- JOBS TABLE
CREATE TABLE jobs ( 
job_id INT AUTO_INCREMENT PRIMARY KEY, 
client_id INT, 
title VARCHAR(150), 
description TEXT, 
budget DECIMAL(10,2), 
FOREIGN KEY (client_id) REFERENCES users(id) 
); 

-- BIDS TABLE
CREATE TABLE bids ( 
bid_id INT AUTO_INCREMENT PRIMARY KEY, 
job_id INT, 
freelancer_id INT, 
bid_amount DECIMAL(10,2), 
message TEXT, 
FOREIGN KEY (job_id) REFERENCES jobs(job_id), 
FOREIGN KEY (freelancer_id) REFERENCES users(id) 
); 

-- SAMPLE USERS
INSERT INTO users (username, email, password, role) VALUES 
('client1', 'client1@mail.com', MD5('12345'), 'client'), 
('freelancer1', 'free1@mail.com', MD5('12345'), 'freelancer'); 

-- SAMPLE JOBS
INSERT INTO jobs (client_id, title, description, budget) VALUES 
(1, 'Website Design', 'Need a portfolio website designed.', 200.00); 

-- SAMPLE BIDS
INSERT INTO bids (job_id, freelancer_id, bid_amount, message) VALUES 
(1, 2, 180.00, 'I can deliver this in 3 days.'); 

ALTER TABLE bids ADD COLUMN status ENUM('pending','accepted') DEFAULT 'pending'; 

SELECT jobs.title, users.username AS freelancer, bids.bid_amount 
FROM bids 
JOIN jobs ON bids.job_id = jobs.job_id 
JOIN users ON bids.freelancer_id = users.id; 