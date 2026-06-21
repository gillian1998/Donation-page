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
    goal_amount DECIMAL(10, 2) NOT NULL,
    current_amount DECIMAL(10, 2) DEFAULT 0,
    image_url VARCHAR(500),
    is_active TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    campaign_id INT NOT NULL,
    donor_name VARCHAR(255) NOT NULL,
    donor_email VARCHAR(255) NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    message LONGTEXT,
    mollie_payment_id VARCHAR(255),
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (campaign_id) REFERENCES campaigns(id) ON DELETE CASCADE
);

-- Insert admin user
INSERT INTO users (email, password_hash, role) VALUES
('admin@donation.com', '$2y$12$GYlrg8aVHQif0.NtSxRoW.VsOqxKzFsXLaYX0DNp9emE/7SGosE0S', 'admin'),
('user@donation.com', '$2y$12$GYlrg8aVHQif0.NtSxRoW.VsOqxKzFsXLaYX0DNp9emE/7SGosE0S', 'user');

-- Insert sample campaigns
INSERT INTO campaigns (title, description, goal_amount, current_amount, image_url) VALUES
('Emergency Relief Fund', 'Help us provide emergency aid to those in need during natural disasters and crises. Your donation can save lives.', 10000, 8750, 'https://via.placeholder.com/400x250/3b82f6/ffffff?text=disaster,relief'),
('Education Initiative', 'Support education programs for underprivileged children. We provide school supplies and scholarships.', 5000, 4200, 'https://via.placeholder.com/400x250/3b82f6/ffffff?text=education,students'),
('Health & Wellness', 'Fund medical facilities in rural areas. Help us build clinics and provide healthcare services.', 15000, 12450, 'https://via.placeholder.com/400x250/3b82f6/ffffff?text=healthcare,hospital'),
('Environment Protection', 'Help us plant trees and protect our planet. Join our reforestation campaign.', 3000, 2100, 'https://via.placeholder.com/400x250/3b82f6/ffffff?text=environment,trees'),
('Water & Sanitation', 'Provide clean drinking water to communities in need. Every dollar helps us build wells.', 8000, 6500, 'https://via.placeholder.com/400x250/3b82f6/ffffff?text=water,clean'),
('Food Security', 'Combat hunger in our communities. We distribute food packages and support local farmers.', 7500, 5900, 'https://via.placeholder.com/400x250/3b82f6/ffffff?text=food,nutrition'),
('Animal Welfare', 'Protect and care for abandoned animals. Your donation helps us run shelters.', 4500, 3200, 'https://via.placeholder.com/400x250/3b82f6/ffffff?text=animals,pets'),
('Women Empowerment', 'Support programs that empower women through job training and financial independence.', 6000, 4800, 'https://via.placeholder.com/400x250/3b82f6/ffffff?text=women,empowerment'),
('Mental Health Support', 'Provide mental health counseling and support services to those struggling with anxiety and depression.', 5500, 3300, 'https://via.placeholder.com/400x250/3b82f6/ffffff?text=mental,health'),
('Community Centers', 'Build safe spaces for youth to learn, grow, and develop life skills in underserved neighborhoods.', 12000, 7650, 'https://via.placeholder.com/400x250/3b82f6/ffffff?text=community,center'),
('Clean Energy Initiative', 'Transition to renewable energy and reduce carbon footprint in developing regions.', 20000, 14500, 'https://via.placeholder.com/400x250/3b82f6/ffffff?text=renewable,energy'),
('Elderly Care Program', 'Support elderly populations with healthcare, nutrition, and companionship services.', 4200, 2890, 'https://via.placeholder.com/400x250/3b82f6/ffffff?text=elderly,care'),
('Children\'s Literacy', 'Establish libraries and reading programs to improve literacy rates among children.', 6800, 5120, 'https://via.placeholder.com/400x250/3b82f6/ffffff?text=books,reading'),
('Disaster Preparedness', 'Train communities and provide emergency supplies to prepare for natural disasters.', 9000, 6750, 'https://via.placeholder.com/400x250/3b82f6/ffffff?text=disaster,preparation'),
('Refugee Support', 'Provide shelter, food, and legal assistance to refugees fleeing conflict zones.', 11000, 8250, 'https://via.placeholder.com/400x250/3b82f6/ffffff?text=refugee,help'),
('Disability Services', 'Create employment and training opportunities for people with disabilities.', 7200, 5040, 'https://via.placeholder.com/400x250/3b82f6/ffffff?text=disability,inclusion'),
('Affordable Housing', 'Build and renovate affordable housing for low-income families and homeless individuals.', 25000, 18750, 'https://via.placeholder.com/400x250/3b82f6/ffffff?text=housing,home');

-- Insert 80+ sample donations
INSERT INTO donations (campaign_id, donor_name, donor_email, amount, message, status) VALUES
(1, 'John Smith', 'john@example.com', 500, 'Great cause!', 'paid'),
(2, 'Jane Doe', 'jane@example.com', 300, 'Love your work', 'paid'),
(3, 'Bob Wilson', 'bob@example.com', 250, NULL, 'paid'),
(4, 'Alice Johnson', 'alice@example.com', 100, 'Keep it up', 'paid'),
(1, 'Charlie Brown', 'charlie@example.com', 2000, 'Happy to help', 'paid'),
(1, 'Diana Prince', 'diana@example.com', 1000, NULL, 'paid'),
(3, 'Edward Norton', 'edward@example.com', 1500, 'Impressive initiative', 'paid'),
(5, 'Fiona Green', 'fiona@example.com', 1500, 'Water is life', 'paid'),
(2, 'George Miller', 'george@example.com', 1900, 'Education matters', 'paid'),
(6, 'Hannah White', 'hannah@example.com', 1500, NULL, 'paid'),
(7, 'Isaac Lee', 'isaac@example.com', 1000, 'Save our animals', 'paid'),
(8, 'Julia Smith', 'julia@example.com', 800, 'Empower women', 'paid'),
(2, 'Kevin Lopez', 'kevin@example.com', 1000, NULL, 'paid'),
(4, 'Laura Davis', 'laura@example.com', 600, 'Beautiful planet', 'paid'),
(5, 'Marcus Brown', 'marcus@example.com', 1000, 'Every drop counts', 'paid'),
(6, 'Nancy Taylor', 'nancy@example.com', 2400, 'Hunger is cruel', 'paid'),
(7, 'Oliver Garcia', 'oliver@example.com', 1200, NULL, 'paid'),
(8, 'Patricia Martinez', 'patricia@example.com', 1900, 'Women deserve respect', 'paid'),
(1, 'Quinn Anderson', 'quinn@example.com', 1750, 'Crisis support needed', 'paid'),
(3, 'Rachel Thomas', 'rachel@example.com', 2700, 'Healthcare is essential', 'paid'),
(9, 'Samuel Wright', 'samuel@example.com', 750, 'Mental health matters', 'paid'),
(10, 'Tanya Clark', 'tanya@example.com', 2000, 'Youth is our future', 'paid'),
(11, 'Ulysses Green', 'ulysses@example.com', 3500, 'Clean energy now', 'paid'),
(12, 'Vanessa Scott', 'vanessa@example.com', 400, 'Care for seniors', 'paid'),
(13, 'William Adams', 'william@example.com', 1300, 'Every child deserves to read', 'paid'),
(14, 'Xena Young', 'xena@example.com', 950, 'Disaster preparedness', 'paid'),
(15, 'Yuri Yamamoto', 'yuri@example.com', 2100, 'Help refugees', 'paid'),
(16, 'Zara Martinez', 'zara@example.com', 1600, 'Disability inclusion', 'paid'),
(17, 'Aaron Bell', 'aaron@example.com', 2800, 'Affordable homes now', 'paid'),
(1, 'Bella Harris', 'bella@example.com', 1200, NULL, 'paid'),
(2, 'Carlos Rivera', 'carlos@example.com', 850, 'Education is key', 'paid'),
(3, 'Diana Foster', 'diana@example.com', 3000, 'Health for all', 'paid'),
(4, 'Ethan Blake', 'ethan@example.com', 500, 'Green planet', 'paid'),
(5, 'Faye Cooper', 'faye@example.com', 1750, 'Water access', 'paid'),
(6, 'Gideon Day', 'gideon@example.com', 2200, 'End hunger', 'paid'),
(7, 'Helena Evans', 'helena@example.com', 900, 'Animal rights', 'paid'),
(8, 'Isaac Ford', 'isaac@example.com', 1100, 'Women thrive', 'paid'),
(9, 'Jessica Grant', 'jessica@example.com', 650, 'Mental wellness', 'paid'),
(10, 'Kevin Holmes', 'kevin@example.com', 3200, 'Community spaces', 'paid'),
(11, 'Luna Ingram', 'luna@example.com', 4000, 'Renewable power', 'paid'),
(12, 'Marcus James', 'marcus@example.com', 550, 'Senior support', 'paid'),
(13, 'Nora King', 'nora@example.com', 1450, 'Literacy programs', 'paid'),
(14, 'Owen Lewis', 'owen@example.com', 1850, 'Disaster relief', 'paid'),
(15, 'Priya Mitchell', 'priya@example.com', 2350, 'Refugee aid', 'paid'),
(16, 'Quinn Nelson', 'quinn@example.com', 1700, 'Inclusive jobs', 'paid'),
(17, 'Ryan Olson', 'ryan@example.com', 3100, 'Housing solutions', 'paid'),
(1, 'Stella Parker', 'stella@example.com', 1025, 'Emergency support', 'paid'),
(2, 'Thomas Quinn', 'thomas@example.com', 875, 'Schools matter', 'paid'),
(3, 'Ursula Roberts', 'ursula@example.com', 2650, 'Healthcare access', 'paid'),
(4, 'Victor Smith', 'victor@example.com', 725, 'Plant trees', 'paid'),
(5, 'Wendy Taylor', 'wendy@example.com', 1925, 'Pure water', 'paid'),
(6, 'Xavier Underwood', 'xavier@example.com', 2575, 'Food aid', 'paid'),
(7, 'Yara Valdez', 'yara@example.com', 1325, 'Animal care', 'paid'),
(8, 'Zeke Wagner', 'zeke@example.com', 1475, 'Women support', 'paid'),
(9, 'Amber Xavier', 'amber@example.com', 825, 'Mental health', 'paid'),
(10, 'Bruno Yates', 'bruno@example.com', 3400, 'Youth programs', 'paid'),
(11, 'Chloe Zimmerman', 'chloe@example.com', 4200, 'Solar power', 'paid'),
(12, 'Dominic Austin', 'dominic@example.com', 675, 'Elderly aid', 'paid'),
(13, 'Elena Brooks', 'elena@example.com', 1575, 'Read more books', 'paid'),
(14, 'Felix Carter', 'felix@example.com', 2025, 'Emergency prep', 'paid'),
(15, 'Gina Davis', 'gina@example.com', 2475, 'Welcome refugees', 'paid'),
(16, 'Henry Evans', 'henry@example.com', 1825, 'Equal employment', 'paid'),
(17, 'Iris Foster', 'iris@example.com', 3300, 'Build homes', 'paid'),
(1, 'Jack Garcia', 'jack@example.com', 1150, 'Crisis aid', 'paid'),
(2, 'Karen Hall', 'karen@example.com', 950, 'Learning programs', 'paid'),
(3, 'Leo Ingram', 'leo@example.com', 2800, 'Medical care', 'paid'),
(4, 'Maya James', 'maya@example.com', 625, 'Environment', 'paid'),
(5, 'Nathan King', 'nathan@example.com', 2000, 'Water wells', 'paid'),
(6, 'Olivia Lewis', 'olivia@example.com', 2300, 'Nutrition', 'paid'),
(7, 'Peter Mitchell', 'peter@example.com', 1200, 'Pet shelter', 'paid'),
(8, 'Quinn Nelson', 'quinn.n@example.com', 1350, 'Girl power', 'paid');
