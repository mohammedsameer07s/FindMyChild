-- Create Database
CREATE DATABASE IF NOT EXISTS missing_child_db;
USE missing_child_db;

-- Disable foreign key checks temporarily
SET FOREIGN_KEY_CHECKS = 0;

-- Users Table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('parent', 'volunteer', 'admin', 'police') DEFAULT 'volunteer',
    full_name VARCHAR(150) NOT NULL,
    address TEXT,
    verified BOOLEAN DEFAULT 0,
    verification_token VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX(email),
    INDEX(role)
);

-- Default admin account
INSERT INTO users (username, email, password, phone, role, full_name, address, verified, verification_token)
VALUES ('Admin', 'admin@example.com', 'Admin123', '', 'admin', 'Administrator', '', 1, NULL)
ON DUPLICATE KEY UPDATE
    email = VALUES(email),
    password = VALUES(password),
    phone = VALUES(phone),
    role = VALUES(role),
    full_name = VALUES(full_name),
    address = VALUES(address),
    verified = VALUES(verified),
    verification_token = VALUES(verification_token);

-- Missing Children Table
CREATE TABLE missing_children (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    child_name VARCHAR(150) NOT NULL,
    age INT NOT NULL,
    gender ENUM('Male', 'Female', 'Other'),
    description TEXT,
    photo_url VARCHAR(255),
    last_seen_location VARCHAR(255) NOT NULL,
    last_seen_date DATETIME NOT NULL,
    last_seen_latitude DECIMAL(10, 8),
    last_seen_longitude DECIMAL(11, 8),
    distinguishing_marks TEXT,
    clothes_description TEXT,
    status ENUM('Active', 'Found', 'Closed') DEFAULT 'Active',
    reward_amount DECIMAL(10, 2),
    case_number VARCHAR(50) UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX(child_name),
    INDEX(status),
    INDEX(created_at)
);

-- Sightings Table
CREATE TABLE sightings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    missing_child_id INT NOT NULL,
    user_id INT,
    description TEXT NOT NULL,
    location VARCHAR(255) NOT NULL,
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    sighting_date DATETIME NOT NULL,
    photo_url VARCHAR(255),
    confidence INT DEFAULT 50,
    status ENUM('Pending', 'Verified', 'Rejected') DEFAULT 'Pending',
    reporter_name VARCHAR(150),
    reporter_contact VARCHAR(30),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (missing_child_id) REFERENCES missing_children(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX(status),
    INDEX(missing_child_id)
);

-- Notifications Table
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    missing_child_id INT,
    type ENUM('case_nearby', 'sighting_reported', 'case_found', 'verification_pending') DEFAULT 'case_nearby',
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (missing_child_id) REFERENCES missing_children(id) ON DELETE SET NULL,
    INDEX(user_id),
    INDEX(is_read)
);

-- Admin Logs Table
CREATE TABLE admin_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    admin_id INT,
    action VARCHAR(255) NOT NULL,
    table_name VARCHAR(100),
    record_id INT,
    old_values JSON,
    new_values JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX(created_at)
);

-- Helpline Contacts Table
CREATE TABLE helpline_contacts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    type ENUM('Police', 'NGO', 'Hospital', 'Government') DEFAULT 'Police',
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    area_coverage VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX(type)
);

-- Create indexes for frequently searched columns
ALTER TABLE missing_children ADD FULLTEXT INDEX ft_child_name (child_name);
ALTER TABLE missing_children ADD FULLTEXT INDEX ft_description (description);
ALTER TABLE sightings ADD FULLTEXT INDEX ft_sighting_description (description);

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;
