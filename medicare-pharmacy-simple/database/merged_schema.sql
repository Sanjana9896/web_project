USE medicare_pharmacy;

ALTER TABLE accounts ADD COLUMN IF NOT EXISTS role ENUM('admin', 'delivery') NOT NULL DEFAULT 'admin';

 
INSERT INTO accounts (name, email, username, password_hash, role)
VALUES ('Delivery Person', 'deliveryperson@example.test', 'deliveryperson', '$2y$12$n0Lp2.kMY6BZTwlvB/j1DuUfpNm.g8O.uW5jaG002NpEqOT.sF2NC', 'delivery')
ON DUPLICATE KEY UPDATE id = id;

CREATE TABLE IF NOT EXISTS remember_tokens (
  selector CHAR(32) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
  validator_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  account_id INT UNSIGNED NOT NULL,
  expires_at BIGINT UNSIGNED NOT NULL,
  INDEX (account_id),
  INDEX (expires_at),
  FOREIGN KEY (account_id) REFERENCES accounts(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS delivery_orders (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_code VARCHAR(20) NOT NULL UNIQUE,
  customer_name VARCHAR(100) NOT NULL,
  address VARCHAR(200) NOT NULL,
  phone VARCHAR(25) NOT NULL,
  items VARCHAR(100) NOT NULL,
  otp_hash VARCHAR(255) NOT NULL,
  status ENUM('Shipping', 'Delivered') NOT NULL DEFAULT 'Shipping',
  attempts INT UNSIGNED NOT NULL DEFAULT 0,
  locked_until BIGINT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS project_migrations (
  name VARCHAR(100) PRIMARY KEY,
  applied_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
