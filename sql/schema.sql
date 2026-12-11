CREATE DATABASE IF NOT EXISTS agos_db;
USE agos_db;

CREATE TABLE users (
    users_id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    contact_number VARCHAR(11) NOT NULL,
    address VARCHAR(255) NOT NULL,
    status ENUM('pending', 'verified', 'suspended') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE barangay_officials (
    officials_id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('official', 'admin') NOT NULL DEFAULT 'official',
    contact_number VARCHAR(100) NOT NULL,
    status ENUM('active', 'deactivated') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE ticket (
    ticket_id INT AUTO_INCREMENT PRIMARY KEY,
    users_id INT NOT NULL,
    officials_id INT DEFAULT NULL,
    merged_id INT DEFAULT NULL,
    issue_category VARCHAR(100) NOT NULL,
    description VARCHAR(255) NOT NULL,
    address VARCHAR(255) NOT NULL,
    severity_level ENUM('low', 'medium', 'high', 'critical') NOT NULL DEFAULT 'low',
    status ENUM('pending', 'verified', 'in_progress', 'resolved', 'rejected', 'cancelled', 'merged') NOT NULL DEFAULT 'pending',
    remarks TEXT DEFAULT NULL,
    is_archived TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_ticket_users FOREIGN KEY (users_id) REFERENCES users(users_id) ON DELETE CASCADE,
    CONSTRAINT fk_ticket_officials FOREIGN KEY (officials_id) REFERENCES barangay_officials(officials_id) ON DELETE SET NULL,
    CONSTRAINT fk_ticket_merged FOREIGN KEY (merged_id) REFERENCES ticket(ticket_id) ON DELETE SET NULL
);

CREATE TABLE ticket_attachment (
    attachment_id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id INT NOT NULL,
    attachment_name TEXT NOT NULL,
    type ENUM('before', 'after') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_attachment_ticket FOREIGN KEY (ticket_id) REFERENCES ticket(ticket_id) ON DELETE CASCADE
);

CREATE TABLE announcement (
    announcement_id INT AUTO_INCREMENT PRIMARY KEY,
    officials_id INT NOT NULL,
    title VARCHAR(64) NOT NULL,
    type ENUM('flood_warning', 'weather_alert', 'maintenance') NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_announcement_officials FOREIGN KEY (officials_id) REFERENCES barangay_officials(officials_id) ON DELETE CASCADE
);

-- =========================================================
-- SEED DATA: Default Single Administrator Account
-- Email: admin@agos.local | Password: AGOS_admin2026
-- =========================================================
INSERT INTO barangay_officials (email, password, full_name, role, contact_number, status)
VALUES (
    'admin@agos.local',
    '$argon2id$v=19$m=65536,t=4,p=1$cDR5elRFQTliQUR2aDgxSw$hpYx/tUrnnwr7lSNCCPtM2YH1QDQzDVZ6nHj3MBAGpU',
    'System Administrator',
    'admin',
    '09123456789',
    'active'
);