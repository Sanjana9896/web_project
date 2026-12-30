CREATE DATABASE IF NOT EXISTS medicare_pharmacy
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE medicare_pharmacy;

CREATE TABLE IF NOT EXISTS accounts (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(254) NOT NULL UNIQUE,
  username VARCHAR(40) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  password_updated_at DATETIME NULL
) ENGINE=InnoDB;

INSERT INTO accounts (name, email, username, password_hash) VALUES ('Administrator', 'admin@example.test', 'admin', '$2y$12$q7uJ5dlzJjnUQSfau3wk0ur04dhkqoe5PE7ItQix9LtAGYNQewTqS') ON DUPLICATE KEY UPDATE id = id;

CREATE TABLE IF NOT EXISTS recovery_requests (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  account_id INT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (account_id) REFERENCES accounts(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS staff (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  role ENUM('Salesperson', 'Pharmacist') NOT NULL,
  branch VARCHAR(100) NOT NULL,
  mobile VARCHAR(25) NOT NULL,
  email VARCHAR(254) NOT NULL UNIQUE,
  status ENUM('Active', 'Invited') NOT NULL DEFAULT 'Invited'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS customers (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  mobile VARCHAR(25) NOT NULL,
  email VARCHAR(254) NOT NULL UNIQUE,
  joined_on DATE NOT NULL,
  total_orders INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS prescriptions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  reference VARCHAR(20) NOT NULL UNIQUE,
  customer_id INT UNSIGNED NOT NULL,
  submitted_at DATE NOT NULL,
  status ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
  file_name VARCHAR(180) NULL,
  file_mime VARCHAR(30) NULL,
  file_content MEDIUMBLOB NULL,
  FOREIGN KEY (customer_id) REFERENCES customers(id)
) ENGINE=InnoDB;

 
INSERT INTO staff (name, role, branch, mobile, email, status) VALUES
  ('Tasnim Noor', 'Pharmacist', 'Uttara', '', 'tasnim.noor@example.test', 'Invited'),
  ('Fahim Hasan', 'Pharmacist', 'Gulshan', '', 'fahim.hasan@example.test', 'Active'),
  ('Puja Saha', 'Salesperson', 'Dhanmondi', '', 'puja.saha@example.test', 'Active')
ON DUPLICATE KEY UPDATE id = id;

INSERT INTO customers (name, mobile, email, joined_on, total_orders) VALUES
  ('Maria Akter', '01000 000001', 'maria@example.test', '2025-03-01', 41),
  ('Kamal Uddin', '01000 000002', 'kamal@example.test', '2025-01-01', 40),
  ('Fahim Hasan', '01000 000003', 'fahim@example.test', '2024-12-01', 45),
  ('Lubna Akter', '01000 000004', 'lubna@example.test', '2024-08-01', 47),
  ('Rafiul Islam', '01000 000005', 'rafiul@example.test', '2025-04-01', 44),
  ('Afsana Mimi', '01000 000006', 'afsana@example.test', '2025-05-01', 0),
  ('Jahid Hasan', '01000 000007', 'jahid@example.test', '2025-06-01', 0)
ON DUPLICATE KEY UPDATE id = id;

INSERT INTO prescriptions (reference, customer_id, submitted_at, status)
SELECT seed.reference, customers.id, seed.submitted_at, seed.status
FROM (
  SELECT 'RX-2089' AS reference, 'rafiul@example.test' AS email, '2026-08-20' AS submitted_at, 'Approved' AS status
  UNION ALL SELECT 'RX-2091', 'lubna@example.test', '2026-08-21', 'Approved'
  UNION ALL SELECT 'RX-2094', 'jahid@example.test', '2026-08-20', 'Pending'
  UNION ALL SELECT 'RX-2097', 'afsana@example.test', '2026-08-22', 'Pending'
  UNION ALL SELECT 'RX-2098', 'kamal@example.test', '2026-08-24', 'Pending'
) AS seed JOIN customers ON customers.email = seed.email
ORDER BY seed.reference
ON DUPLICATE KEY UPDATE prescriptions.id = prescriptions.id;
