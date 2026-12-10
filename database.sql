CREATE DATABASE IF NOT EXISTS anonshield
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE anonshield;

CREATE TABLE IF NOT EXISTS complaints (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  tracking_code VARCHAR(48) NOT NULL,
  description TEXT NOT NULL,
  custom_category VARCHAR(160) DEFAULT NULL,
  urgency ENUM('low', 'normal', 'high', 'critical') NOT NULL DEFAULT 'normal',
  status ENUM('received', 'reviewing', 'investigating', 'resolved', 'closed') NOT NULL DEFAULT 'received',
  proof_path VARCHAR(255) DEFAULT NULL,
  proof_original_name VARCHAR(255) DEFAULT NULL,
  proof_mime VARCHAR(100) DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_complaints_tracking_code (tracking_code),
  KEY idx_complaints_created_at (created_at),
  KEY idx_complaints_status (status),
  KEY idx_complaints_urgency (urgency)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS complaint_categories (
  complaint_id BIGINT UNSIGNED NOT NULL,
  category_key VARCHAR(40) NOT NULL,
  PRIMARY KEY (complaint_id, category_key),
  CONSTRAINT fk_categories_complaint
    FOREIGN KEY (complaint_id) REFERENCES complaints (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS messages (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  complaint_id BIGINT UNSIGNED NOT NULL,
  sender ENUM('reporter', 'admin') NOT NULL,
  body TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_messages_complaint_created (complaint_id, created_at, id),
  CONSTRAINT fk_messages_complaint
    FOREIGN KEY (complaint_id) REFERENCES complaints (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admin_credentials (
  id TINYINT UNSIGNED NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
