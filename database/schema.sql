CREATE DATABASE IF NOT EXISTS ictbiz_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ictbiz_db;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL UNIQUE,
  type ENUM('product','software') NOT NULL
);

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL,
  stock_qty INT NOT NULL DEFAULT 0,
  image VARCHAR(255) DEFAULT NULL,
  is_featured TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  slug VARCHAR(150) NOT NULL UNIQUE,
  description TEXT,
  objectives TEXT,
  entry_requirements TEXT,
  duration VARCHAR(100),
  fee DECIMAL(10,2),
  training_mode VARCHAR(150),
  provider_type ENUM('own','accredited') NOT NULL DEFAULT 'own',
  accrediting_body VARCHAR(150) DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE course_units (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT NOT NULL,
  unit_code VARCHAR(30),
  unit_title VARCHAR(200) NOT NULL,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE course_materials (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT NOT NULL,
  title VARCHAR(200) NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  is_public TINYINT(1) NOT NULL DEFAULT 1,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE software (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  description TEXT,
  purpose VARCHAR(255),
  system_requirements TEXT,
  official_url VARCHAR(255) NOT NULL,
  is_free TINYINT(1) NOT NULL DEFAULT 1,
  FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  description TEXT,
  price_from DECIMAL(10,2) DEFAULT NULL,
  icon VARCHAR(10) DEFAULT '🛠️'
);

CREATE TABLE posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  slug VARCHAR(200) NOT NULL UNIQUE,
  excerpt VARCHAR(300),
  body MEDIUMTEXT,
  image VARCHAR(255) DEFAULT NULL,
  published_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE enquiries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150),
  phone VARCHAR(20),
  subject VARCHAR(150),
  message TEXT NOT NULL,
  status ENUM('new','read','replied') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE registrations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT NOT NULL,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(150),
  phone VARCHAR(20) NOT NULL,
  education_level VARCHAR(100),
  preferred_mode VARCHAR(50),
  status ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (course_id) REFERENCES courses(id)
);

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  email VARCHAR(150),
  address VARCHAR(255),
  total DECIMAL(10,2) NOT NULL,
  payment_method ENUM('cash_on_delivery','mpesa','whatsapp') DEFAULT 'whatsapp',
  payment_status ENUM('unpaid','paid') NOT NULL DEFAULT 'unpaid',
  order_status ENUM('new','processing','delivered','cancelled') DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  product_name VARCHAR(150) NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  quantity INT NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Sample data (delete or edit later in the admin panel)
INSERT INTO categories (name, slug, type) VALUES
 ('Laptops','laptops','product'),
 ('Accessories','accessories','product'),
 ('Networking','networking','product'),
 ('Web Development','web-development','software'),
 ('Programming','programming','software'),
 ('Databases','databases','software');

INSERT INTO products (category_id,name,description,price,stock_qty,is_featured) VALUES
 (1,'Refurbished Laptop 8GB RAM','Core i5, 256GB SSD, 14-inch. Ideal for students.',32000,5,1),
 (2,'Wireless Mouse','2.4GHz wireless optical mouse.',800,25,1),
 (2,'16GB Flash Drive','USB 3.0 high-speed flash drive.',1200,40,1),
 (3,'WiFi Router Dual Band','Fast home and office router.',4500,10,1);

INSERT INTO services (title,description,price_from,icon) VALUES
 ('Website Design','Professional business websites.',15000,'🌐'),
 ('Computer Repair','Hardware and software troubleshooting.',500,'🔧'),
 ('Networking','LAN, WiFi and CCTV setup.',3000,'📡');
