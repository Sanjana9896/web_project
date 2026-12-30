USE medicare_pharmacy;

ALTER TABLE accounts MODIFY role ENUM('admin', 'delivery', 'salesperson') NOT NULL DEFAULT 'admin';
INSERT INTO accounts (name, email, username, password_hash, role)
VALUES ('Salesperson', 'salesperson@example.test', 'salesperson', '$2y$12$H7pqJ8WEE.JfJjkk/oMOzOoH11GqSFpjsr1JfTj9p06aQCWPbtDtu', 'salesperson')
ON DUPLICATE KEY UPDATE id = id;

CREATE TABLE IF NOT EXISTS sales_medicines (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  category VARCHAR(50) NOT NULL,
  stock INT UNSIGNED NOT NULL,
  unit VARCHAR(20) NOT NULL,
  price DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS sales_orders (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_code VARCHAR(12) NOT NULL UNIQUE,
  customer_name VARCHAR(100) NOT NULL,
  address VARCHAR(200) NOT NULL,
  phone VARCHAR(25) NOT NULL,
  item_count INT UNSIGNED NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  delivery_fee DECIMAL(10,2) NOT NULL DEFAULT 60,
  status ENUM('Pending','Processing','Ready','Notified') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS sales_order_items (
  order_code VARCHAR(12) NOT NULL,
  position INT UNSIGNED NOT NULL,
  name VARCHAR(100) NOT NULL,
  description VARCHAR(100) NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  checked TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (order_code, position),
  FOREIGN KEY (order_code) REFERENCES sales_orders(order_code) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS sales_order_events (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_code VARCHAR(12) NOT NULL,
  action_type VARCHAR(50) NOT NULL,
  status VARCHAR(50) NOT NULL,
  total_items INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB;
INSERT IGNORE INTO sales_medicines (name, category, stock, unit, price) VALUES
('Napa Extra 500mg','Pain relief',18,'pcs',1.50),
('Seclo 20mg','Gastro',26,'pcs',6.00),
('Fexo 120mg','Allergy',210,'pcs',8.00),
('Amoxicillin 500mg','Antibiotic',145,'pcs',7.50),
('Insulin Mixtard 30/70','Diabetes care',4,'vials',420.00),
('Antacid Plus Syrup','Gastro',88,'btl',95.00),
('Losectil 20mg','Gastro',132,'pcs',9.00);
INSERT IGNORE INTO sales_orders (order_code, customer_name, address, phone, item_count, total, status) VALUES
('1042','Fahim Ferdous','House 12, Road 4, Banani, Dhaka','01711000001',4,640,'Pending'),
('1037','Tonmoy Paul','House 8, Road 2, Dhanmondi, Dhaka','01711000002',4,860,'Pending'),
('1040','Shariqah Ruhee','House 12, Road 4, Banani, Dhaka','01711000003',2,1120,'Pending'),
('1038','Maria Binte Haque','Road 7, Uttara, Dhaka','01711000004',2,420,'Processing'),
('1031','Puja Saha','House 9, Road 2, Uttara','01711000005',2,480,'Ready'),
('1029','Toufik Rahman','Shop 4, Mirpur 10','01711000006',2,265,'Ready'),
('1026','Sohan Ahmed','House 21, Road 7, Dhanmondi','01711000007',2,305,'Ready');
INSERT IGNORE INTO sales_order_items (order_code, position, name, description, quantity, checked) VALUES
('1042',0,'Napa Extra 500mg','Strip of 10 tablets',2,0),
('1042',1,'Antacid Plus Syrup','200ml bottle',1,0),
('1042',2,'Fexo 120mg','Strip of 10 tablets',1,0),
('1037',0,'Napa Extra 500mg','Strip of 10 tablets',2,0),
('1037',1,'Losectil 20mg','Strip of 10 tablets',2,0),
('1040',0,'Seclo 20mg','Strip of 10 tablets',1,0),
('1040',1,'Fexo 120mg','Strip of 10 tablets',1,0),
('1038',0,'Amoxicillin 500mg','Strip of 10 capsules',2,0),
('1031',0,'Seclo 20mg','Strip of 10 tablets',1,1),
('1031',1,'Fexo 120mg','Strip of 10 tablets',1,1),
('1029',0,'Seclo 20mg','Strip of 10 tablets',2,1),
('1026',0,'Fexo 120mg','Strip of 10 tablets',2,1);
