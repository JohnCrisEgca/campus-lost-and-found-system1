CREATE DATABASE IF NOT EXISTS campus_lost_found
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE campus_lost_found;

CREATE TABLE IF NOT EXISTS items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(120) NOT NULL,
    report_type ENUM('Lost', 'Found') NOT NULL,
    category VARCHAR(60) NOT NULL,
    location_text VARCHAR(150) NOT NULL,
    date_reported DATE NOT NULL,
    description TEXT NOT NULL,
    item_photo VARCHAR(80) NULL,
    reporter_contact VARCHAR(100) NOT NULL DEFAULT '',
    status ENUM('Open', 'Claimed') NOT NULL DEFAULT 'Open',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_items_status_date (status, date_reported),
    INDEX idx_items_type_category (report_type, category)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS claims (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    item_id INT UNSIGNED NOT NULL,
    claimant_name VARCHAR(120) NOT NULL,
    contact_info VARCHAR(100) NOT NULL,
    verification_notes TEXT NOT NULL,
    proof_image VARCHAR(80) NULL,
    claim_status ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
    date_claimed DATE NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_claims_status_created (claim_status, created_at),
    CONSTRAINT fk_claims_item
        FOREIGN KEY (item_id) REFERENCES items(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;
