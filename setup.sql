-- IT Complex database schema
CREATE DATABASE IF NOT EXISTS hfinder;
USE hfinder;

-- 1. Admins table
CREATE TABLE IF NOT EXISTS admins (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT COMMENT 'Unique identifier for admin',
    name VARCHAR(255) NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE COMMENT 'Unique username for login',
    password VARCHAR(255) NOT NULL COMMENT 'Bcrypt hashed password (min 8 chars)',
    role ENUM('super_admin', 'admin') NOT NULL DEFAULT 'admin' COMMENT 'Role: super_admin or admin',
    region VARCHAR(100) NOT NULL COMMENT 'Geographic region (Northwest, Littoral, Centre, Southwest, West, South, East, North)',
    office_location VARCHAR(255) NOT NULL COMMENT 'Street address or building name for office',
    agent_image VARCHAR(255) NULL COMMENT 'Path to admin profile image',
     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Account creation timestamp',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last modification timestamp',
     UNIQUE KEY unique_username (username),
    INDEX idx_role (role),
    INDEX idx_region (region),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    COMMENT='Administrator accounts for Apex Home Finder system';

    -- 2. Notifications Table (Child Table - FIXED DATA TYPE)
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('info', 'success', 'warning', 'error') DEFAULT 'info',
    user_id BIGINT UNSIGNED, -- FIXED: Matches admins.id type
    status ENUM('unread', 'read') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES admins(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Properties table
CREATE TABLE IF NOT EXISTS properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category ENUM('House', 'Land') NOT NULL,
    type VARCHAR(100) NOT NULL, -- Added this to fix your error
    price_fr DECIMAL(15,2) NOT NULL,
    land_unit VARCHAR(50) DEFAULT NULL,
    quarter VARCHAR(100) NOT NULL,
    town VARCHAR(100) NOT NULL,
    region VARCHAR(100) NOT NULL,
    bedrooms INT DEFAULT 0,
    description LONGTEXT,
    location VARCHAR(255) NOT NULL,
    img1 VARCHAR(255),
    img2 VARCHAR(255),
    img3 VARCHAR(255),
    img4 VARCHAR(255),
    img5 VARCHAR(255),
    img6 VARCHAR(255),
    img7 VARCHAR(255),
    status ENUM('available', 'sold', 'rented') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE IF NOT EXISTS property (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category ENUM('House', 'Land', 'Apartment'),
    price_fr DECIMAL(15,2) NOT NULL,
    land_unit VARCHAR(50) DEFAULT NULL,
    quarter VARCHAR(100) NOT NULL,
    town VARCHAR(100) NOT NULL,
    region VARCHAR(100) NOT NULL,
    bedrooms INT DEFAULT 0,
    description LONGTEXT,
    location VARCHAR(255) NOT NULL,
    img1 VARCHAR(255),
    img2 VARCHAR(255),
    img3 VARCHAR(255),
    img4 VARCHAR(255),
    img5 VARCHAR(255),
    img6 VARCHAR(255),
    img7 VARCHAR(255),
    status ENUM('available', 'sold', 'rented') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Requested Properties table
CREATE TABLE IF NOT EXISTS requested_properties (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    property_id INT(11) DEFAULT NULL,
    property_title VARCHAR(255) DEFAULT 'General Inquiry',
    price DECIMAL(15,2), -- Added for price tracking
    customer_name VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(50) NOT NULL,
    move_in_date DATE DEFAULT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- 4. Demand Requests table
CREATE TABLE IF NOT EXISTS demand_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    property_type VARCHAR(100) NOT NULL,
    budget DECIMAL(15,2) NOT NULL,
    location VARCHAR(255) NOT NULL,
    message TEXT,
    status ENUM('pending', 'contacted', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. PROPERTY REQUESTS TABLE
CREATE TABLE IF NOT EXISTS property_requests (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    property_id INT(11),
    customer_name VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    move_in_date DATE,
    status ENUM('pending', 'contacted', 'closed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;




-- ========================================
-- TABLE: agents
-- Purpose: Store approved agents
-- ========================================
CREATE TABLE IF NOT EXISTS agents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
     email VARCHAR(255),
    image VARCHAR(255) DEFAULT 'default-agent.png',  
    region VARCHAR(100) NOT NULL,
    town VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    whatsapp VARCHAR(20) NOT NULL,
    quarter VARCHAR(100) NOT NULL,
    message TEXT NULL,
    approved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    rating DECIMAL(3,2) DEFAULT 0.00,
    is_trusted TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, 
    status ENUM('active', 'inactive') DEFAULT 'active',
    INDEX idx_region (region),
    INDEX idx_status (status),
    INDEX idx_approved_at (approved_at)
);


CREATE TABLE IF NOT EXISTS agent_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    image VARCHAR(255) NULL,
    region VARCHAR(100) NOT NULL,
    town VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    whatsapp VARCHAR(20) NOT NULL,
    message TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_created_at (created_at),
    INDEX idx_region (region)
);

-- 9. ANALYTICS TABLE
CREATE TABLE IF NOT EXISTS visitors (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR(45),
    visited_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS analytics (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    visited_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45),
    page VARCHAR(255),
    user_agent TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- Create hotels table
CREATE TABLE IF NOT EXISTS hotels (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    location VARCHAR(255) DEFAULT 'Bamenda, Cameroon',
    price_night DECIMAL(10,2) NOT NULL,
    price_day DECIMAL(10,2) NOT NULL,
    img1 VARCHAR(255),
    img2 VARCHAR(255),
    img3 VARCHAR(255),
    img4 VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create bookings table
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    whatsapp VARCHAR(20),
    email VARCHAR(255) NOT NULL,
    gender ENUM('male', 'female', 'other') NOT NULL,
    hotel_name VARCHAR(255) NOT NULL,
    booking_type ENUM('per_night', 'per_day') NOT NULL,
    user_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
