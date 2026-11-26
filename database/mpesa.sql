-- Run in phpMyAdmin (ictbiz_db > SQL tab). Stores every M-Pesa payment attempt.
USE ictbiz_db;

CREATE TABLE IF NOT EXISTS mpesa_payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  phone VARCHAR(20) NOT NULL,
  amount INT NOT NULL,
  merchant_request_id VARCHAR(100) DEFAULT NULL,
  checkout_request_id VARCHAR(100) NOT NULL UNIQUE,
  status ENUM('pending','success','failed','cancelled') NOT NULL DEFAULT 'pending',
  result_code INT DEFAULT NULL,
  result_desc VARCHAR(255) DEFAULT NULL,
  receipt VARCHAR(30) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);
