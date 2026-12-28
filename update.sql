-- SafeCity update: Rescue Team missions and Shelter Manager evacuees.
-- If you ALREADY imported database.sql before, import ONLY this file.
-- (database.sql already includes everything below for new installs.)

USE safecity;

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
