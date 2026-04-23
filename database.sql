
CREATE DATABASE IF NOT EXISTS smart_parking4;
USE smart_parking4;

CREATE TABLE users(
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(50),
password VARCHAR(50),
role VARCHAR(20)
);

INSERT INTO users VALUES (1,'admin','admin123','admin');

CREATE TABLE slots(
slot_id VARCHAR(10) PRIMARY KEY,
vehicle_type VARCHAR(20),
status VARCHAR(20)
);

CREATE TABLE bookings(
id INT AUTO_INCREMENT PRIMARY KEY,
customer_name VARCHAR(100),
vehicle_name VARCHAR(100),
vehicle_type VARCHAR(20),
slot_id VARCHAR(10),
duration INT,
start_time DATETIME,
status VARCHAR(20),
email VARCHAR(100)
);

CREATE TABLE waiting_list(
id INT AUTO_INCREMENT PRIMARY KEY,
customer_name VARCHAR(100),
vehicle_type VARCHAR(20),
email VARCHAR(100)
);
INSERT INTO slots VALUES('B1','2-wheeler','available');
INSERT INTO slots VALUES('B2','2-wheeler','available');
INSERT INTO slots VALUES('B3','2-wheeler','available');
INSERT INTO slots VALUES('B4','2-wheeler','available');
INSERT INTO slots VALUES('B5','2-wheeler','available');
INSERT INTO slots VALUES('B6','2-wheeler','available');
INSERT INTO slots VALUES('B7','2-wheeler','available');
INSERT INTO slots VALUES('B8','2-wheeler','available');
INSERT INTO slots VALUES('B9','2-wheeler','available');
INSERT INTO slots VALUES('B10','2-wheeler','available');
INSERT INTO slots VALUES('B11','2-wheeler','available');
INSERT INTO slots VALUES('B12','2-wheeler','available');
INSERT INTO slots VALUES('B13','2-wheeler','available');
INSERT INTO slots VALUES('B14','2-wheeler','available');
INSERT INTO slots VALUES('B15','2-wheeler','available');
INSERT INTO slots VALUES('C1','4-wheeler','available');
INSERT INTO slots VALUES('C2','4-wheeler','available');
INSERT INTO slots VALUES('C3','4-wheeler','available');
INSERT INTO slots VALUES('C4','4-wheeler','available');
INSERT INTO slots VALUES('C5','4-wheeler','available');
INSERT INTO slots VALUES('C6','4-wheeler','available');
INSERT INTO slots VALUES('C7','4-wheeler','available');
INSERT INTO slots VALUES('C8','4-wheeler','available');
INSERT INTO slots VALUES('C9','4-wheeler','available');
INSERT INTO slots VALUES('C10','4-wheeler','available');
INSERT INTO slots VALUES('C11','4-wheeler','available');
INSERT INTO slots VALUES('C12','4-wheeler','available');
INSERT INTO slots VALUES('C13','4-wheeler','available');
INSERT INTO slots VALUES('C14','4-wheeler','available');
INSERT INTO slots VALUES('C15','4-wheeler','available');
