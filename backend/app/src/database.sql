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

-- Admin user  (password: admin123)
INSERT INTO users (email, password_hash, role) VALUES
('admin@donation.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Sample campaigns
INSERT INTO campaigns (title, description, goal_amount, current_amount, image_url, is_active) VALUES
('Help Me Graduate',  'Supporting my final year tuition and study materials.', 2000.00, 350.00, 'https://images.unsplash.com/photo-1523050854058-7baa8b00f635?w=400&h=300&fit=crop', 1),
('New Laptop Fund',   'My laptop broke — need a replacement to keep studying.',  800.00, 120.00, 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=400&h=300&fit=crop', 1),
('Study Abroad Trip', 'Raising funds for an exchange semester in Barcelona.',   3500.00,   0.00, 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=400&h=300&fit=crop', 1);

-- Sample donations
INSERT INTO donations (campaign_id, donor_name, donor_email, amount, message, status) VALUES
(1, 'Sophie van den Berg', 'sophie@example.com', 100.00, 'Good luck with your studies!', 'paid'),
(1, 'Liam de Vries',       'liam@example.com',   250.00, 'Keep going!',                  'paid'),
(2, 'Emma Jansen',         'emma@example.com',   120.00, 'Hope this helps!',             'paid');
