CREATE DATABASE IF NOT EXISTS donation_db;
USE donation_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(50) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE campaigns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description LONGTEXT NOT NULL,
    target_amount DECIMAL(10, 2) NOT NULL,
    current_amount DECIMAL(10, 2) DEFAULT 0,
    image_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    campaign_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (campaign_id) REFERENCES campaigns(id) ON DELETE CASCADE
);

-- Insert admin user
INSERT INTO users (email, password_hash, role) VALUES
('admin@donation.com', '$2y$12$GYlrg8aVHQif0.NtSxRoW.VsOqxKzFsXLaYX0DNp9emE/7SGosE0S', 'admin');

-- Insert sample campaigns
INSERT INTO campaigns (title, description, target_amount, current_amount, image_url) VALUES
('Emergency Relief Fund', 'Help us provide emergency aid to those in need during natural disasters and crises. Your donation can save lives.', 10000, 8750, 'https://images.unsplash.com/photo-1532996122724-8f3c2cd83c5d?w=400'),
('Education Initiative', 'Support education programs for underprivileged children. We provide school supplies and scholarships.', 5000, 4200, 'https://images.unsplash.com/photo-1427504494785-cdafb3d3b798?w=400'),
('Health & Wellness', 'Fund medical facilities in rural areas. Help us build clinics and provide healthcare services.', 15000, 12450, 'https://images.unsplash.com/photo-1631217314831-c6227db76b6e?w=400'),
('Environment Protection', 'Help us plant trees and protect our planet. Join our reforestation campaign.', 3000, 2100, 'https://images.unsplash.com/photo-1559027615-cd2628902d4a?w=400'),
('Water & Sanitation', 'Provide clean drinking water to communities in need. Every dollar helps us build wells.', 8000, 6500, 'https://images.unsplash.com/photo-1559027772-d8b6b5c6f4f7?w=400'),
('Food Security', 'Combat hunger in our communities. We distribute food packages and support local farmers.', 7500, 5900, 'https://images.unsplash.com/photo-1559322695-0c0b5e3c1f8f?w=400'),
('Animal Welfare', 'Protect and care for abandoned animals. Your donation helps us run shelters.', 4500, 3200, 'https://images.unsplash.com/photo-1559027616-cd4628902d4a?w=400'),
('Women Empowerment', 'Support programs that empower women through job training and financial independence.', 6000, 4800, 'https://images.unsplash.com/photo-1559027515-cd4f2b6d1c5f?w=400');

-- Insert sample donations
INSERT INTO donations (user_id, campaign_id, amount) VALUES
(1, 1, 500),
(1, 2, 300),
(1, 3, 250),
(1, 4, 100),
(1, 1, 2000),
(1, 1, 1000),
(1, 3, 1500),
(1, 5, 1500),
(1, 2, 1900),
(1, 6, 1500),
(1, 7, 1000),
(1, 8, 800),
(1, 2, 1000),
(1, 4, 600),
(1, 5, 1000),
(1, 6, 2400),
(1, 7, 1200),
(1, 8, 1900),
(1, 1, 1750),
(1, 3, 2700);
