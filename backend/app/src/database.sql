-- ============================================================
-- Donation Page — Database Schema
-- ============================================================

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id            INT(11)                 NOT NULL AUTO_INCREMENT,
    email         VARCHAR(255)            NOT NULL,
    password_hash VARCHAR(255)            NOT NULL,
    role          ENUM('admin', 'user')   NULL DEFAULT 'user',
    created_at    TIMESTAMP               NULL DEFAULT current_timestamp(),
    PRIMARY KEY (id),
    UNIQUE KEY unique_email (email)
);

-- Campaigns table
CREATE TABLE IF NOT EXISTS campaigns (
    id             INT(11)          NOT NULL AUTO_INCREMENT,
    title          VARCHAR(255)     NOT NULL,
    description    TEXT             NULL,
    goal_amount    DECIMAL(10, 2)   NOT NULL,
    current_amount DECIMAL(10, 2)   NULL DEFAULT 0.00,
    image_url      VARCHAR(500)     NULL,
    is_active      TINYINT(1)       NULL DEFAULT 1,
    created_at     TIMESTAMP        NULL DEFAULT current_timestamp(),
    PRIMARY KEY (id)
);

-- Donations table
CREATE TABLE IF NOT EXISTS donations (
    id                INT(11)                           NOT NULL AUTO_INCREMENT,
    campaign_id       INT(11)                           NOT NULL,
    donor_name        VARCHAR(255)                      NULL,
    donor_email       VARCHAR(255)                      NULL,
    amount            DECIMAL(10, 2)                    NOT NULL,
    message           TEXT                              NULL,
    mollie_payment_id VARCHAR(255)                      NULL,
    status            ENUM('pending', 'paid', 'failed') NULL DEFAULT 'pending',
    created_at        TIMESTAMP                         NULL DEFAULT current_timestamp(),
    PRIMARY KEY (id),
    KEY fk_campaign (campaign_id),
    CONSTRAINT fk_campaign FOREIGN KEY (campaign_id) REFERENCES campaigns (id) ON DELETE CASCADE
);

-- ============================================================
-- Sample data
-- ============================================================

-- Demo accounts
INSERT INTO users (email, password_hash, role) VALUES
('admin@donation.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),  -- password: admin123
('user@donation.com',  '$2b$12$zlHIX1W3z8qbJ8CNd74V6.1vIwqWmG0CsyOhg6DHY.fxyuqx2j7Ny', 'user');   -- password: user123

-- Sample campaigns (demonstration data for a general donation platform)
INSERT INTO campaigns (title, description, goal_amount, current_amount, image_url, is_active) VALUES
('Emergency Relief Fund', 'Provide emergency aid to communities affected by natural disasters.',  10000.00, 8750.00, 'http://localhost/uploads/Emergency%20Relief%20Fund.jpeg', 1),
('Education Initiative',  'Support school supplies and scholarships for underprivileged children.', 5000.00, 4200.00, 'http://localhost/uploads/Education%20Initiative.jpeg', 1),
('Water & Sanitation',    'Build wells and provide clean drinking water to communities in need.',   8000.00, 6500.00, 'http://localhost/uploads/Water%20%26%20Sanitation.jpeg', 1);

-- Sample donations
INSERT INTO donations (campaign_id, donor_name, donor_email, amount, message, status) VALUES
(1, 'Sophie van den Berg', 'sophie@example.com', 100.00, 'Happy to help!',     'paid'),
(1, 'Liam de Vries',       'liam@example.com',   250.00, 'Great cause.',       'paid'),
(2, 'Emma Jansen',         'emma@example.com',   120.00, 'Education matters.', 'paid');
