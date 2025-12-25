-- 1. CARS
CREATE TABLE cars (
    car_id INT AUTO_INCREMENT PRIMARY KEY,
    model VARCHAR(50) NOT NULL,
    year INT NOT NULL,
    plate_id VARCHAR(20) UNIQUE NOT NULL,
    color VARCHAR(20) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'active'
);

-- 2. OFFICES
CREATE TABLE offices (
    car_id INT NOT NULL,
    office_name VARCHAR(50) NOT NULL,
    office_location VARCHAR(100) NOT NULL,
    FOREIGN KEY (car_id) REFERENCES cars(car_id) ON DELETE CASCADE
);

-- 3. CUSTOMERS (Updated Address to VARCHAR)
CREATE TABLE customers (
    ssn VARCHAR(20) PRIMARY KEY,
    fname VARCHAR(50) NOT NULL,
    lname VARCHAR(50) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    address VARCHAR(200) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- 4. RESERVATIONS
CREATE TABLE reservations (
    reservation_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_ssn VARCHAR(20) NOT NULL, 
    car_id INT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    payment DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (customer_ssn) REFERENCES customers(ssn) ON DELETE CASCADE,
    FOREIGN KEY (car_id) REFERENCES cars(car_id) ON DELETE CASCADE
);