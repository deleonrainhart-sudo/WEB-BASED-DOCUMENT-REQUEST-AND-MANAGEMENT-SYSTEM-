-- Barangay Alapan 1-B Document Request and Management System
-- Database schema (MySQL / MariaDB, XAMPP). Import this file first, then seed.sql.
-- WARNING: the DROP TABLE lines reset the database. Remove them if you do not want that.

CREATE DATABASE IF NOT EXISTS alapan1b_docs CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE alapan1b_docs;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS request_logs;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS attachments;
DROP TABLE IF EXISTS requests;
DROP TABLE IF EXISTS document_types;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- Residents, barangay staff and the administrator (barangay captain).
-- Compared with the SRS data model, three helper columns were added so the SRS requirements
-- "verify or reject a registration" and "deactivate staff accounts" can be stored:
--   verification_status, verification_remarks, is_active.
CREATE TABLE users (
    user_id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    full_name            VARCHAR(120) NOT NULL,
    email                VARCHAR(150) NOT NULL,
    password             VARCHAR(255) NOT NULL,                      -- bcrypt hash, never plain text
    role                 ENUM('resident','staff','admin') NOT NULL,
    address              VARCHAR(255) NOT NULL,
    birthdate            DATE NOT NULL,
    valid_id_path        VARCHAR(255) NULL,                          -- relative to storage/uploads
    is_verified          TINYINT(1) NOT NULL DEFAULT 0,
    verification_status  ENUM('pending','verified','rejected') NOT NULL DEFAULT 'pending',
    verification_remarks VARCHAR(255) NULL,
    is_active            TINYINT(1) NOT NULL DEFAULT 1,
    created_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_users_email (email),
    KEY idx_users_name_birth (full_name, birthdate)                  -- used by the duplicate-resident check
) ENGINE=InnoDB;

CREATE TABLE document_types (
    document_type_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name             VARCHAR(100) NOT NULL,
    fee              DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    requirements     TEXT NOT NULL,
    is_active        TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (document_type_id),
    UNIQUE KEY uq_document_types_name (name)
) ENGINE=InnoDB;

-- status: pending -> approved -> signed -> released   (or rejected / cancelled)
-- 'signed' and 'cancelled' are the two status values added to the SRS list.
CREATE TABLE requests (
    request_id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id          INT UNSIGNED NOT NULL,
    document_type_id INT UNSIGNED NOT NULL,
    purpose          VARCHAR(255) NOT NULL,
    status           ENUM('pending','approved','signed','rejected','released','cancelled') NOT NULL DEFAULT 'pending',
    reject_reason    VARCHAR(255) NULL,
    pickup_date      DATE NULL,
    created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (request_id),
    KEY idx_requests_user (user_id),
    KEY idx_requests_status (status),
    KEY idx_requests_created (created_at),
    CONSTRAINT fk_requests_user FOREIGN KEY (user_id) REFERENCES users (user_id),
    CONSTRAINT fk_requests_type FOREIGN KEY (document_type_id) REFERENCES document_types (document_type_id)
) ENGINE=InnoDB;

CREATE TABLE attachments (
    attachment_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    request_id    INT UNSIGNED NOT NULL,
    file_path     VARCHAR(255) NOT NULL,
    PRIMARY KEY (attachment_id),
    KEY idx_attachments_request (request_id),
    CONSTRAINT fk_attachments_request FOREIGN KEY (request_id) REFERENCES requests (request_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- One payment per request (UNIQUE request_id). Official receipt numbers are unique too.
CREATE TABLE payments (
    payment_id  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    request_id  INT UNSIGNED NOT NULL,
    amount      DECIMAL(10,2) NOT NULL,
    receipt_no  VARCHAR(50) NOT NULL,
    recorded_by INT UNSIGNED NOT NULL,
    paid_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (payment_id),
    UNIQUE KEY uq_payments_request (request_id),
    UNIQUE KEY uq_payments_receipt (receipt_no),
    CONSTRAINT fk_payments_request FOREIGN KEY (request_id) REFERENCES requests (request_id),
    CONSTRAINT fk_payments_staff FOREIGN KEY (recorded_by) REFERENCES users (user_id)
) ENGINE=InnoDB;

CREATE TABLE request_logs (
    log_id     INT UNSIGNED NOT NULL AUTO_INCREMENT,
    request_id INT UNSIGNED NOT NULL,
    changed_by INT UNSIGNED NOT NULL,
    old_status VARCHAR(20) NULL,
    new_status VARCHAR(20) NOT NULL,
    changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (log_id),
    KEY idx_logs_request (request_id),
    KEY idx_logs_changed (changed_at),
    CONSTRAINT fk_logs_request FOREIGN KEY (request_id) REFERENCES requests (request_id),
    CONSTRAINT fk_logs_user FOREIGN KEY (changed_by) REFERENCES users (user_id)
) ENGINE=InnoDB;
