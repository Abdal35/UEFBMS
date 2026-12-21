CREATE DATABASE IF NOT EXISTS university_event_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE university_event_booking;
SET NAMES utf8mb4;
SET time_zone='+05:00';
CREATE TABLE users(
 user_id INT PRIMARY KEY AUTO_INCREMENT, full_name VARCHAR(150) NOT NULL,
 email VARCHAR(180) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL,
 role ENUM('Student','Faculty','Coordinator','Facility Manager','Admin') NOT NULL,
 department VARCHAR(150) NOT NULL, active BOOLEAN NOT NULL DEFAULT 1,
 session_version INT NOT NULL DEFAULT 1
) ENGINE=InnoDB;
CREATE TABLE facilities(
 facility_id INT PRIMARY KEY AUTO_INCREMENT, name VARCHAR(150) NOT NULL UNIQUE,
 location VARCHAR(150) NOT NULL, capacity INT NOT NULL CHECK(capacity>0),
 category VARCHAR(100) NOT NULL DEFAULT 'General', active BOOLEAN NOT NULL DEFAULT 1
) ENGINE=InnoDB;
CREATE TABLE events(
 event_id INT PRIMARY KEY AUTO_INCREMENT, request_code VARCHAR(32) UNIQUE,
 title VARCHAR(150) NOT NULL, description TEXT NOT NULL, category VARCHAR(150) NOT NULL,
 department VARCHAR(150) NOT NULL, organizer_id INT NOT NULL,
 event_date DATE NOT NULL, start_time TIME NOT NULL, end_time TIME NOT NULL,
 expected_attendance INT NOT NULL CHECK(expected_attendance>0),
 contact_name VARCHAR(150) NOT NULL, contact_phone VARCHAR(30) NOT NULL, contact_email VARCHAR(180) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, CHECK(start_time<end_time), INDEX(event_date,start_time),
 FOREIGN KEY (organizer_id) REFERENCES users(user_id)
) ENGINE=InnoDB;
CREATE TABLE bookings(
 booking_id INT PRIMARY KEY AUTO_INCREMENT, event_id INT NOT NULL UNIQUE,
 requester_id INT NOT NULL, facility_id INT NOT NULL,
 coordinator_status ENUM('Pending','Under Review','Approved','Rejected') DEFAULT 'Pending' NOT NULL,
 facility_status ENUM('Pending','Approved','Rejected') DEFAULT 'Pending' NOT NULL,
 final_status ENUM('Pending','Approved','Rejected','Cancelled') DEFAULT 'Pending' NOT NULL,
 revision INT NOT NULL DEFAULT 1, INDEX(facility_id,final_status),
 FOREIGN KEY (event_id) REFERENCES events(event_id),
 FOREIGN KEY (requester_id) REFERENCES users(user_id),
 FOREIGN KEY (facility_id) REFERENCES facilities(facility_id)
) ENGINE=InnoDB;
CREATE TABLE approval_history(
 history_id INT PRIMARY KEY AUTO_INCREMENT, booking_id INT NOT NULL,
 actor_id INT NOT NULL, action VARCHAR(50) NOT NULL,
 old_status VARCHAR(50), new_status VARCHAR(50) NOT NULL, note TEXT NOT NULL,
 action_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (booking_id) REFERENCES bookings(booking_id),
 FOREIGN KEY (actor_id) REFERENCES users(user_id)
) ENGINE=InnoDB;
CREATE VIEW vw_booking_details AS
 SELECT b.*,e.request_code,e.title,e.description,e.category,e.department,e.event_date,e.start_time,e.end_time,
 e.expected_attendance,e.contact_name,e.contact_phone,e.contact_email,e.created_at,
 f.name facility_name,f.location,f.capacity,f.active,u.full_name requester_name
 FROM bookings b JOIN events e USING(event_id) JOIN facilities f USING(facility_id)
 JOIN users u ON b.requester_id=u.user_id;
INSERT INTO facilities(name,capacity,location,category) VALUES
('Main Auditorium',500,'Central Building','Auditorium'),
('Seminar Hall A',150,'Academic Block A','Seminar hall'),
('Seminar Hall B',100,'Academic Block B','Seminar hall'),
('Computer Lab 1',40,'Technology Centre • Level 1','Laboratory'),
('Computer Lab 2',35,'Technology Centre • Level 2','Laboratory'),
('Conference Room',30,'Administration Building','Meeting room'),
('Sports Hall',200,'Sports Centre','Sports');
INSERT INTO users(full_name,email,password_hash,role,department) VALUES ('Demo Student','student@campus.test','$2y$12$gGNHfD3eUYd3iFKrejESL.RrUKqFwh6pnLz/fYpn6oCrJqiX.cyEK','Student','Engineering');
INSERT INTO users(full_name,email,password_hash,role,department) VALUES ('Demo Faculty','faculty@campus.test','$2y$12$eaotkqlq4YwuPZ.p87vgSuhCZ2IL/Eo4Xi4DYAy5OZYcF4J1CW8Xe','Faculty','Engineering');
INSERT INTO users(full_name,email,password_hash,role,department) VALUES ('Demo Coordinator','coordinator@campus.test','$2y$12$pb7szLz90NKphd4pV5qW9.xqKjBpnAmJxfa5HXcnkpwGH8BJ7IqYK','Coordinator','Engineering');
INSERT INTO users(full_name,email,password_hash,role,department) VALUES ('Demo Facility Manager','manager@campus.test','$2y$12$6Opoq8/WCSESc4LKWy9zOuUQbbai1wk0Nk6pWtYj88XusFk0sy9Pa','Facility Manager','Engineering');
INSERT INTO users(full_name,email,password_hash,role,department) VALUES ('Demo Admin','admin@campus.test','$2y$12$Cj6ihqP.f8Kj9vMeP83HN.5OiI9GsQ1uisoRv1hks1S.Ig6TYwd5q','Admin','Engineering');
