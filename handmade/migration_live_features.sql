-- Additive migration for profile photos, saved addresses and live order tracking.
-- Safe to run after importing database.sql; it does not drop or overwrite existing tables.
USE handmade_crafts;
CREATE TABLE IF NOT EXISTS user_profiles (
 userID INT PRIMARY KEY, profilePhoto VARCHAR(255) NULL, updatedAt DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY(userID) REFERENCES users(userID) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS user_addresses (
 addressID INT AUTO_INCREMENT PRIMARY KEY, userID INT NOT NULL, label VARCHAR(40) NOT NULL DEFAULT 'Home', recipientName VARCHAR(100) NULL,
 phone VARCHAR(20) NULL, addressLine VARCHAR(255) NOT NULL, landmark VARCHAR(180) NULL, latitude DECIMAL(10,7) NULL, longitude DECIMAL(10,7) NULL,
 isDefault TINYINT(1) NOT NULL DEFAULT 0, createdAt DATETIME DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_addresses_user(userID), FOREIGN KEY(userID) REFERENCES users(userID) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS order_tracking (
 orderID INT PRIMARY KEY, customerLatitude DECIMAL(10,7) NULL, customerLongitude DECIMAL(10,7) NULL,
 deliveryLatitude DECIMAL(10,7) NULL, deliveryLongitude DECIMAL(10,7) NULL, locationUpdatedAt DATETIME NULL,
 sharingEnabled TINYINT(1) NOT NULL DEFAULT 0, updatedAt DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY(orderID) REFERENCES orders(orderID) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
