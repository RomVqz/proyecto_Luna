-- Fase 1: Schema completo MySQL 8+
-- Charset utf8mb4, FKs, índices, soft delete donde aplica.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS proyecto_luna
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_unicode_ci;
USE proyecto_luna;

-- -----------------------------------------------
-- UserAdmin: administradores del sistema
-- -----------------------------------------------
CREATE TABLE user_admin (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    name VARCHAR(255) NOT NULL DEFAULT '',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_user_admin_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------
-- PrivacyNotice: avisos de privacidad (pertenecen a UserAdmin)
-- -----------------------------------------------
CREATE TABLE privacy_notice (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_admin_id INT UNSIGNED NOT NULL,
    title VARCHAR(500) NOT NULL,
    content LONGTEXT NOT NULL,
    version VARCHAR(50) NOT NULL DEFAULT '1.0',
    effective_date DATE NULL,
    deleted_at DATETIME NULL DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_privacy_notice_user_admin (user_admin_id),
    KEY idx_privacy_notice_deleted (deleted_at),
    CONSTRAINT fk_privacy_notice_user_admin
        FOREIGN KEY (user_admin_id) REFERENCES user_admin (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------
-- Campaign: campañas de firma (pertenecen a PrivacyNotice)
-- -----------------------------------------------
CREATE TABLE campaign (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    privacy_notice_id INT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'draft',
    starts_at DATETIME NULL,
    ends_at DATETIME NULL,
    deleted_at DATETIME NULL DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_campaign_privacy_notice (privacy_notice_id),
    KEY idx_campaign_status (status),
    KEY idx_campaign_deleted (deleted_at),
    CONSTRAINT fk_campaign_privacy_notice
        FOREIGN KEY (privacy_notice_id) REFERENCES privacy_notice (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------
-- Person: personas que firman (reutilizable entre campañas)
-- -----------------------------------------------
CREATE TABLE person (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    identifier VARCHAR(100) NULL COMMENT 'RFC, CURP u otro identificador',
    deleted_at DATETIME NULL DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_person_email (email),
    KEY idx_person_deleted (deleted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------
-- Signature: firma de una persona en una campaña (1 por persona por campaña)
-- -----------------------------------------------
CREATE TABLE signature (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    campaign_id INT UNSIGNED NOT NULL,
    person_id INT UNSIGNED NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'pending',
    signed_at DATETIME NULL,
    ip_address VARCHAR(45) NULL,
    user_agent VARCHAR(500) NULL,
    deleted_at DATETIME NULL DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_signature_campaign_person (campaign_id, person_id),
    KEY idx_signature_campaign (campaign_id),
    KEY idx_signature_person (person_id),
    KEY idx_signature_status (status),
    KEY idx_signature_deleted (deleted_at),
    CONSTRAINT fk_signature_campaign
        FOREIGN KEY (campaign_id) REFERENCES campaign (id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_signature_person
        FOREIGN KEY (person_id) REFERENCES person (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------
-- SignatureFile: archivo asociado a la firma (ej. documento firmado)
-- -----------------------------------------------
CREATE TABLE signature_file (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    signature_id INT UNSIGNED NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    mime_type VARCHAR(100) NOT NULL,
    file_size INT UNSIGNED NOT NULL DEFAULT 0,
    hash_sha256 CHAR(64) NULL COMMENT 'SHA-256 del contenido',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_signature_file_signature (signature_id),
    CONSTRAINT fk_signature_file_signature
        FOREIGN KEY (signature_id) REFERENCES signature (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------
-- PublicAcuse: acuse público de recepción/firma
-- -----------------------------------------------
CREATE TABLE public_acuse (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    signature_id INT UNSIGNED NOT NULL,
    content LONGTEXT NOT NULL,
    hash_sha256 CHAR(64) NULL COMMENT 'SHA-256 del contenido',
    generated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_public_acuse_signature (signature_id),
    CONSTRAINT fk_public_acuse_signature
        FOREIGN KEY (signature_id) REFERENCES signature (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
