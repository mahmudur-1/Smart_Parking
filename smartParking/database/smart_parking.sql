
DROP DATABASE IF EXISTS smart_parking;
CREATE DATABASE smart_parking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smart_parking;

-- 1. Admins Table
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- Increased length for future password hashing
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admins (username, password) VALUES ('admin', 'admin123');

-- 2. Parking Managers Table (NEW - Based on 2_Parking_Manager.php)
CREATE TABLE parking_managers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    assigned_location VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO parking_managers (name, email, phone, assigned_location) VALUES 
('John Carter', 'john@example.com', '+1 234 567 890', 'Downtown Plaza'),
('Sarah Ahmed', 'sarah@example.com', '+1 987 654 321', 'North Wing Terminal');

-- 3. Parking Locations Table (UPGRADED - Based on 3_Parking_Locations.php)
CREATE TABLE parking_locations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    location_name VARCHAR(100) NOT NULL,
    address TEXT,
    capacity INT NOT NULL,
    status ENUM('Active', 'Maintenance', 'Closed') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO parking_locations (location_name, address, capacity, status) VALUES 
('Downtown Parking', '123 Main St, Central District', 120, 'Active'),
('City Mall Parking', '45 Commerce Blvd', 80, 'Active');

-- 4. Drivers Table (UPGRADED - Based on 4_Drivers_Approval.php)
CREATE TABLE drivers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    vehicle_number VARCHAR(50) NOT NULL, -- Added to match UI
    status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO drivers (name, email, vehicle_number, status) VALUES 
('Ahmed Rahman', 'ahmed@example.com', 'DHK-3456', 'Pending'),
('Sarah Malik', 'sarah.m@example.com', 'K-9022', 'Pending'),
('Michael Lee', 'mike@example.com', 'CTG-7789', 'Approved');

-- 5. Pricing Rules Table (UPGRADED - Based on 5_Pricing_Rules.php)
CREATE TABLE pricing_rules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    target_name VARCHAR(100) NOT NULL, -- Represents Location or Vehicle
    base_price DECIMAL(10,2) NOT NULL,
    peak_price DECIMAL(10,2) NOT NULL, -- Added peak pricing from UI
    status ENUM('Active', 'Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO pricing_rules (target_name, base_price, peak_price, status) VALUES 
('Downtown Parking - Car', 3.00, 5.00, 'Active'),
('Downtown Parking - Bike', 1.50, 2.50, 'Active');

-- 6. Violation Categories Table (NEW - Based on 6.1 & 6.2)
CREATE TABLE violation_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO violation_categories (category_name, description) VALUES 
('Illegal Parking', 'Parking in unauthorized or restricted areas'),
('Overstay', 'Vehicle stayed longer than reserved time slot'),
('Blocking', 'Blocking other vehicles or designated parking lanes');

-- 7. Violations Record Table
CREATE TABLE violations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    driver_name VARCHAR(100) NOT NULL,
    violation_type VARCHAR(100) NOT NULL,
    fine_amount DECIMAL(10,2) NOT NULL,
    status ENUM('Unpaid', 'Paid') DEFAULT 'Unpaid',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO violations (driver_name, violation_type, fine_amount, status) VALUES 
('Ahmed Rahman', 'Illegal Parking', 50.00, 'Unpaid'),
('Sarah Malik', 'Overstay', 30.00, 'Paid');