-- SafeCity database
-- Import this file in phpMyAdmin (Import tab) to create the database and tables.

CREATE DATABASE IF NOT EXISTS safecity;
USE safecity;

-- Stores every registered account.
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    area VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Stores help requests sent by citizens.
CREATE TABLE IF NOT EXISTS help_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    location VARCHAR(100) NOT NULL,
    people INT NOT NULL,
    type VARCHAR(50) NOT NULL,
    details TEXT,
    status VARCHAR(50) NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Sample accounts. The password for all of them is: password123
INSERT INTO users (name, email, phone, area, password, role) VALUES
('Sample Coordinator', 'coordinator@safecity.com', '01700000001', 'Central District', '$2y$10$PNxv5P9viDf1xaFDlM5l/OOfDk2EJHpzYi.9RXfK0MOeUaDufFA/W', 'Emergency Coordinator'),
('Sample Citizen', 'citizen@safecity.com', '01700000002', 'North District', '$2y$10$PNxv5P9viDf1xaFDlM5l/OOfDk2EJHpzYi.9RXfK0MOeUaDufFA/W', 'Citizen');

-- Sample help requests for the sample citizen.
INSERT INTO help_requests (user_id, location, people, type, details, status) VALUES
((SELECT id FROM users WHERE email = 'citizen@safecity.com'), 'North District', 3, 'Medical', 'Elderly person needs medicine.', 'Assigned to a team'),
((SELECT id FROM users WHERE email = 'citizen@safecity.com'), 'Central District', 2, 'Food', 'Need food for two days.', 'Pending');

-- Missions shown on the Rescue Team page.
CREATE TABLE IF NOT EXISTS missions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    location VARCHAR(100) NOT NULL,
    task VARCHAR(150) NOT NULL,
    priority VARCHAR(20) NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'Assigned',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Evacuees registered by the Shelter Manager.
CREATE TABLE IF NOT EXISTS evacuees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    household INT NOT NULL,
    assistance VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample missions.
INSERT IGNORE INTO missions (id, location, task, priority, status) VALUES
(101, 'North District', 'Evacuate residents', 'High', 'Accepted'),
(102, 'River Road', 'Deliver medical kits', 'Medium', 'On the way');

-- Sample accounts for the two new portals. Password for both: password123
INSERT IGNORE INTO users (name, email, phone, area, password, role) VALUES
('Sample Rescuer', 'rescue@safecity.com', '01700000003', 'North District', '$2y$10$PNxv5P9viDf1xaFDlM5l/OOfDk2EJHpzYi.9RXfK0MOeUaDufFA/W', 'Rescue Team Member'),
('Sample Shelter Manager', 'shelter@safecity.com', '01700000004', 'North District', '$2y$10$PNxv5P9viDf1xaFDlM5l/OOfDk2EJHpzYi.9RXfK0MOeUaDufFA/W', 'Shelter Manager');
