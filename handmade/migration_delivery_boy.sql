-- Run once in phpMyAdmin on an existing Mitti & Made database. Back up first.
USE handmade_crafts;
ALTER TABLE users MODIFY role ENUM('Customer','Artisan','Admin','Delivery Boy') NOT NULL;
ALTER TABLE orders ADD COLUMN deliveryBoyID INT NULL;
ALTER TABLE orders ADD CONSTRAINT fk_orders_delivery_boy FOREIGN KEY (deliveryBoyID) REFERENCES users(userID) ON DELETE SET NULL;
