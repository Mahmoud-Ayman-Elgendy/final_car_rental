-- ============================================
-- CREATE TABLES
-- ============================================

CREATE TABLE cars (
    car_id INT AUTO_INCREMENT PRIMARY KEY,
    model VARCHAR(50) NOT NULL,
    year INT NOT NULL,
    plate_id VARCHAR(20) UNIQUE NOT NULL,
    color VARCHAR(20) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    status VARCHAR(20) DEFAULT 'active'
);

CREATE TABLE offices (
    car_id INT NOT NULL,
    office_name VARCHAR(50) NOT NULL,
    office_location VARCHAR(100) NOT NULL,
    FOREIGN KEY (car_id) REFERENCES cars(car_id) ON DELETE CASCADE
);

CREATE TABLE customers (
    ssn VARCHAR(20) PRIMARY KEY,
    fname VARCHAR(50) NOT NULL,
    lname VARCHAR(50) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    address VARCHAR(200) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE reservations (
    reservation_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_ssn VARCHAR(20) NOT NULL,
    car_id INT NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    payment DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (customer_ssn) REFERENCES customers(ssn) ON DELETE CASCADE,
    FOREIGN KEY (car_id) REFERENCES cars(car_id) ON DELETE CASCADE
);


-- ============================================
-- INSERT SAMPLE DATA
-- ============================================

INSERT INTO customers VALUES
('30101010001', 'Ahmed', 'Ali', '01012345678', 'ahmed@gmail.com', '15 Makram Ebeid, Nasr City', '123'),
('30101010002', 'Sara', 'Mahmoud', '01223344556', 'sara@gmail.com', '10 Loran St, Alexandria', '123'),
('30101010003', 'Mohamed', 'Hassan', '01155667788', 'mohamed@gmail.com', '5 Road 9, Maadi', '123'),
('30101010004', 'Nour', 'Ezzat', '01599887766', 'nour@gmail.com', 'Zamalek, Cairo', '123'),
('30101010005', 'Omar', 'Kamal', '01011223344', 'omar@gmail.com', '6th of October City', '123'),
('30101010006', 'Mona', 'Farouk', '01299887766', 'mona@gmail.com', 'Heliopolis, Cairo', '123'),
('30101010007', 'Youssef', 'Nabil', '01122334455', 'youssef@gmail.com', 'Smouha, Alexandria', '123'),
('30101010008', 'Heba', 'Salim', '01055554444', 'heba@gmail.com', 'Dokki, Giza', '123'),
('30101010009', 'Khaled', 'Amer', '01266667777', 'khaled@gmail.com', 'Rehab City, Cairo', '123'),
('30101010010', 'Laila', 'Samir', '01588889999', 'laila@gmail.com', 'Madinaty, Cairo', '123');

INSERT INTO cars (model, year, plate_id, color, price, status) VALUES
('Nissan Sunny', 2023, 'ABC 123', 'Silver', 800, 'active'),
('Toyota Corolla', 2024, 'XYZ 987', 'Black', 1500, 'active'),
('Fiat Tipo', 2022, 'MNB 456', 'Red', 700, 'active'),
('Mitsubishi Lancer', 2020, 'AAA 111', 'White', 600, 'active'),
('Kia Cerato', 2023, 'EFG 555', 'Blue', 1100, 'active'),
('Renault Logan', 2021, 'RST 222', 'Black', 500, 'active'),
('Mercedes C180', 2025, 'BMW 888', 'Black', 3500, 'active'),
('Hyundai Tucson', 2024, 'JEEP 77', 'Grey', 2000, 'active'),
('Kia Sportage', 2023, 'KIA 999', 'White', 1900, 'active'),
('BYD F3', 2021, 'BYD 333', 'Silver', 450, 'active'),
('BMW 320i', 2024, 'ZAY 123', 'Blue', 3200, 'active'),
('Jeep Renegade', 2022, 'REN 456', 'Orange', 1800, 'active');

INSERT INTO offices VALUES
(1, 'Nasr City Branch', 'Abbas El Akkad'),
(2, 'Nasr City Branch', 'Abbas El Akkad'),
(3, 'Nasr City Branch', 'Abbas El Akkad'),
(4, 'Nasr City Branch', 'Abbas El Akkad'),
(5, 'Alexandria Branch', 'Green Plaza'),
(6, 'Alexandria Branch', 'Green Plaza'),
(7, 'Alexandria Branch', 'Green Plaza'),
(8, 'Maadi Branch', 'Road 9'),
(9, 'Maadi Branch', 'Road 9'),
(10, 'Maadi Branch', 'Road 9'),
(11, 'Zayed Branch', 'Arkan Plaza'),
(12, 'Zayed Branch', 'Arkan Plaza');

INSERT INTO reservations VALUES
(1, '30101010001', 1, 'accepted', '2025-01-01', '2025-01-05', 3200),
(2, '30101010002', 7, 'completed', '2024-12-10', '2024-12-15', 17500),
(3, '30101010003', 11, 'pending', '2025-02-01', '2025-02-03', 6400),
(4, '30101010004', 9, 'completed', '2024-11-20', '2024-11-25', 9500),
(5, '30101010005', 2, 'active', '2025-01-20', '2025-01-22', 3000),
(6, '30101010006', 5, 'pending', '2025-03-05', '2025-03-10', 5500),
(7, '30101010007', 10, 'accepted', '2025-01-15', '2025-01-18', 1350),
(8, '30101010001', 12, 'cancelled', '2025-04-01', '2025-04-05', 7200),
(9, '30101010001', 12, 'accepted', '2025-04-01', '2025-04-05', 7200);


-- ============================================
-- SELECT QUERIES (VIEW DATA)
-- ============================================

-- View all cars with office info
SELECT c.*, o.office_name, o.office_location
FROM cars c
JOIN offices o ON c.car_id = o.car_id;

-- View all customers
SELECT * FROM customers;

-- View all reservations with customer & car info
SELECT r.*, c.fname, c.lname, car.model, car.plate_id
FROM reservations r
JOIN customers c ON r.customer_ssn = c.ssn
JOIN cars car ON r.car_id = car.car_id
ORDER BY r.reservation_id DESC;

-- View one customer's reservations
SELECT r.*, car.model, car.year, car.color, o.office_name
FROM reservations r
JOIN cars car ON r.car_id = car.car_id
JOIN offices o ON car.car_id = o.car_id
WHERE r.customer_ssn = '30101010001'
ORDER BY r.reservation_id DESC;


-- ============================================
-- INSERT QUERIES (ADD DATA)
-- ============================================

-- Add new customer
INSERT INTO customers VALUES ('SSN', 'FirstName', 'LastName', 'Phone', 'email@email.com', 'Address', 'password123');

-- Add new car
INSERT INTO cars (model, year, plate_id, color, price, status) 
VALUES ('Model', 2024, 'PLATE', 'Color', 500, 'active');

-- Add office for car
INSERT INTO offices VALUES (LAST_INSERT_ID(), 'Branch Name', 'Location');

-- Make reservation
INSERT INTO reservations (customer_ssn, car_id, start_date, end_date, payment, status)
VALUES ('30101010001', 1, '2025-01-20', '2025-01-25', 2500, 'pending');


-- ============================================
-- UPDATE QUERIES (MODIFY DATA)
-- ============================================

-- Change car status
UPDATE cars SET status = 'rented' WHERE car_id = 1;
UPDATE cars SET status = 'active' WHERE car_id = 1;
UPDATE cars SET status = 'out of service' WHERE car_id = 1;

-- Change reservation status
UPDATE reservations SET status = 'accepted' WHERE reservation_id = 1;
UPDATE reservations SET status = 'completed' WHERE reservation_id = 1;
UPDATE reservations SET status = 'cancelled' WHERE reservation_id = 1;


-- ============================================
-- DELETE QUERIES (REMOVE DATA)
-- ============================================

-- Delete car (auto-deletes offices because of CASCADE)
DELETE FROM cars WHERE car_id = 1;

-- Delete customer (auto-deletes reservations because of CASCADE)
DELETE FROM customers WHERE ssn = '30101010001';

-- Delete reservation
DELETE FROM reservations WHERE reservation_id = 1;


-- ============================================
-- SEARCH & FILTER
-- ============================================

-- Search cars by model or color
SELECT c.*, o.office_name FROM cars c
JOIN offices o ON c.car_id = o.car_id
WHERE c.model LIKE '%Nissan%' OR c.color LIKE '%Black%';

-- Find cars cheaper than $1000/day
SELECT * FROM cars WHERE price < 1000 AND status = 'active';

-- Find reservations between dates
SELECT * FROM reservations
WHERE start_date >= '2025-01-01' AND end_date <= '2025-01-31';


-- ============================================
-- STATISTICS & REPORTS
-- ============================================

-- Total cars in system
SELECT COUNT(*) as total_cars FROM cars;

-- Total customers
SELECT COUNT(*) as total_customers FROM customers;

-- Total revenue from completed reservations
SELECT SUM(payment) as total_revenue FROM reservations WHERE status = 'completed';

-- Daily payments grouped by date
SELECT start_date, SUM(payment) as daily_total, COUNT(*) as num_rentals
FROM reservations
WHERE status IN ('completed', 'accepted')
GROUP BY start_date;

-- Check if car is available on specific date
SELECT * FROM reservations
WHERE car_id = 1
AND '2025-01-20' >= start_date
AND '2025-01-20' <= end_date
AND status IN ('accepted', 'rented');


