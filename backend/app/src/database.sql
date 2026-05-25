-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Campaigns table
CREATE TABLE IF NOT EXISTS campaigns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description LONGTEXT,
    goal_amount DECIMAL(10, 2) NOT NULL,
    current_amount DECIMAL(10, 2) DEFAULT 0.00,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Donations table
CREATE TABLE IF NOT EXISTS donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    campaign_id INT NOT NULL,
    donor_name VARCHAR(255) NOT NULL,
    donor_email VARCHAR(255) NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    message LONGTEXT,
    mollie_payment_id VARCHAR(255),
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (campaign_id) REFERENCES campaigns(id) ON DELETE CASCADE,
    INDEX idx_campaign_id (campaign_id),
    INDEX idx_status (status)
);

-- Insert sample data
INSERT INTO users (username, email, password) VALUES 
('john_doe', 'john.doe@example.com', '$2y$12$ORi3QkfYriloY1EZD7RQb.owjyFidghTdPS6/4P0SwA1AJ0RRPC2C'),
('jane_smith', 'jane.smith@example.com', '$2y$12$8RmDLT9eI7sLTjBCcManYOSQzglrca/INCZz/oOLq5hJ8hU1V3d2K');

INSERT INTO campaigns (title, description, goal_amount, current_amount, is_active) VALUES 
('Build a School', 'Help us build a new school in rural areas', 50000.00, 12500.00, TRUE),
('Water Well Project', 'Provide clean water to villages', 25000.00, 8000.00, TRUE),
('Medical Camp', 'Organize a medical camp for underprivileged', 15000.00, 5000.00, TRUE);

INSERT INTO donations (campaign_id, donor_name, donor_email, amount, message, status) VALUES 
(1, 'Alice Johnson', 'alice@example.com', 500.00, 'Great initiative!', 'completed'),
(1, 'Bob Wilson', 'bob@example.com', 1000.00, 'Happy to help', 'completed'),
(2, 'Charlie Brown', 'charlie@example.com', 250.00, NULL, 'completed'),
(3, 'Diana Prince', 'diana@example.com', 2000.00, 'Supporting healthcare', 'completed');
