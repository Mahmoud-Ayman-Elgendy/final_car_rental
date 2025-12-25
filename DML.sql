-- ========================================================
-- 1. INSERT CUSTOMERS (Egyptian Data)
-- ========================================================
INSERT INTO customers (ssn, fname, lname, phone, email, address, password) VALUES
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


-- ========================================================
-- 2. INSERT CARS (12 Cars)
-- ========================================================
INSERT INTO cars (model, year, plate_id, color, price, status) VALUES
('Nissan Sunny', 2023, 'ABC 123', 'Silver', 800.00, 'active'),   
('Toyota Corolla', 2024, 'XYZ 987', 'Black', 1500.00, 'active'), 
('Fiat Tipo', 2022, 'MNB 456', 'Red', 700.00, 'active'),         
('Mitsubishi Lancer', 2020, 'AAA 111', 'White', 600.00, 'active'),

('Kia Cerato', 2023, 'EFG 555', 'Blue', 1100.00, 'active'),      
('Renault Logan', 2021, 'RST 222', 'Black', 500.00, 'active'),   
('Mercedes C180', 2025, 'BMW 888', 'Black', 3500.00, 'active'),  

('Hyundai Tucson', 2024, 'JEEP 77', 'Grey', 2000.00, 'active'),  
('Kia Sportage', 2023, 'KIA 999', 'White', 1900.00, 'active'),   
('BYD F3', 2021, 'BYD 333', 'Silver', 450.00, 'active'),         

('BMW 320i', 2024, 'ZAY 123', 'Blue', 3200.00, 'active'),        
('Jeep Renegade', 2022, 'REN 456', 'Orange', 1800.00, 'active'); 


-- ========================================================
-- 3. INSERT OFFICES
-- ========================================================
INSERT INTO offices (car_id, office_name, office_location) VALUES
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


-- ========================================================
-- 4. INSERT RESERVATIONS (Proof of Flexibility)
-- ========================================================
INSERT INTO reservations (customer_ssn, car_id, status, start_date, end_date, payment) VALUES
('30101010001', 1, 'accepted', '2025-01-01', '2025-01-05', 3200.00),
('30101010002', 7, 'completed', '2024-12-10', '2024-12-15', 17500.00),
('30101010003', 11, 'pending', '2025-02-01', '2025-02-03', 6400.00),
('30101010004', 9, 'completed', '2024-11-20', '2024-11-25', 9500.00),
('30101010005', 2, 'active', '2025-01-20', '2025-01-22', 3000.00),
('30101010006', 5, 'pending', '2025-03-05', '2025-03-10', 5500.00),
('30101010007', 10, 'accepted', '2025-01-15', '2025-01-18', 1350.00),

-- TEST CASE: CANCELLED & RE-BOOKED
-- 1. Ahmed reserves Jeep Renegade -> CANCELLED (Cost calculated: 7200)
('30101010001', 12, 'cancelled', '2025-04-01', '2025-04-05', 7200.00),

-- 2. Ahmed reserves THE SAME JEEP on THE SAME DATES -> ACCEPTED
-- This proves your database allows re-booking.
('30101010001', 12, 'accepted', '2025-04-01', '2025-04-05', 7200.00);




