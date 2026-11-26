CREATE DATABASE IF NOT EXISTS itally CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE itally;

CREATE TABLE tenants (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  slug VARCHAR(100) NOT NULL UNIQUE,
  status ENUM('active','suspended','trial') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE branches (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  tenant_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(160) NOT NULL,
  code VARCHAR(40),
  is_default TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE
);

CREATE TABLE users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  tenant_id BIGINT UNSIGNED NOT NULL,
  branch_id BIGINT UNSIGNED NULL,
  name VARCHAR(160) NOT NULL,
  email VARCHAR(190) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('tenant_admin','cashier','cashier_inventory','inventory') NOT NULL DEFAULT 'tenant_admin',
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_tenant_email (tenant_id,email),
  FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
  FOREIGN KEY (branch_id) REFERENCES branches(id) ON DELETE SET NULL
);

CREATE TABLE tenant_settings (
  tenant_id BIGINT UNSIGNED PRIMARY KEY,
  display_name VARCHAR(160) NOT NULL DEFAULT 'iTally',
  tagline VARCHAR(255) NOT NULL DEFAULT 'Retail, made simpler.',
  logo_path VARCHAR(255) NULL,
  favicon_path VARCHAR(255) NULL,
  primary_color CHAR(7) NOT NULL DEFAULT '#0B5ED7',
  secondary_color CHAR(7) NOT NULL DEFAULT '#0EA5E9',
  dark_color CHAR(7) NOT NULL DEFAULT '#0B3B82',
  currency_code CHAR(3) NOT NULL DEFAULT 'PHP',
  currency_symbol VARCHAR(8) NOT NULL DEFAULT '₱',
  receipt_header TEXT NULL,
  receipt_footer TEXT NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE
);

-- Seed workspace, branch, tenant settings and demo administrator.
INSERT INTO tenants (name, slug, status) VALUES ('Demo Retail Store', 'demo-retail', 'active');
SET @tenant_id = LAST_INSERT_ID();

INSERT INTO branches (tenant_id, name, code, is_default)
VALUES (@tenant_id, 'Main Store', 'MAIN', 1);
SET @branch_id = LAST_INSERT_ID();

INSERT INTO tenant_settings (tenant_id, display_name, tagline)
VALUES (@tenant_id, 'iTally', 'Retail, made simpler.');

INSERT INTO users (tenant_id, branch_id, name, email, password_hash, role)
VALUES (@tenant_id, @branch_id, 'Local Administrator', 'admin@itally.local',
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4o6b2F3jN7p5Z6Qq7Z3Q6wQ6V7Q6Q6Q', 'tenant_admin');

-- Seed password hash above is a known placeholder; run the PHP seed script after importing
-- to replace it with the valid hash for "password".
