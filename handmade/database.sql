-- Fresh-install schema and demo data. This script no longer drops the database.
-- Back up existing data and review migrations before importing into an existing installation.
CREATE DATABASE IF NOT EXISTS handmade_crafts CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE handmade_crafts;
CREATE TABLE users(userID INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(50) NOT NULL,email VARCHAR(100) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL,phone VARCHAR(15),role ENUM('Customer','Artisan','Admin','Delivery Boy') NOT NULL,address VARCHAR(255),createdAt DATETIME DEFAULT CURRENT_TIMESTAMP,status ENUM('Active','Blocked','Suspended') DEFAULT 'Active');
CREATE TABLE artisans(artisanID INT PRIMARY KEY,businessName VARCHAR(100) NOT NULL,craftType VARCHAR(100) NOT NULL,bio TEXT,experience INT DEFAULT 0,badgeLevel ENUM('New Onboard','1 Star','2 Star','3 Star','Elite') DEFAULT 'New Onboard',averageRating FLOAT(2,1) DEFAULT 0.0,completedOrders INT DEFAULT 0,verificationStatus ENUM('Pending','Approved','Rejected') DEFAULT 'Pending',FOREIGN KEY(artisanID) REFERENCES users(userID) ON DELETE CASCADE);
CREATE TABLE customers(customerID INT PRIMARY KEY,defaultAddress VARCHAR(255),totalOrders INT DEFAULT 0,createdAt DATETIME DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(customerID) REFERENCES users(userID) ON DELETE CASCADE);
CREATE TABLE admins(adminID INT PRIMARY KEY,permissions VARCHAR(255) NOT NULL,managedUsers INT DEFAULT 0,managedProducts INT DEFAULT 0,createdAt DATETIME DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(adminID) REFERENCES users(userID) ON DELETE CASCADE);
CREATE TABLE artisan_information(informationID INT AUTO_INCREMENT PRIMARY KEY,artisanID INT NOT NULL UNIQUE,craftDetails TEXT NOT NULL,materialsUsed VARCHAR(255),workHistory TEXT,certifications VARCHAR(255),updatedAt DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,FOREIGN KEY(artisanID) REFERENCES artisans(artisanID) ON DELETE CASCADE);
CREATE TABLE customer_teams(teamID INT AUTO_INCREMENT PRIMARY KEY,customerID INT NOT NULL,teamName VARCHAR(50) NOT NULL,isDefault TINYINT(1) DEFAULT 0,createdAt DATETIME DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(customerID) REFERENCES users(userID) ON DELETE CASCADE);
CREATE TABLE team_members(teamID INT,artisanID INT,PRIMARY KEY(teamID,artisanID),FOREIGN KEY(teamID) REFERENCES customer_teams(teamID) ON DELETE CASCADE,FOREIGN KEY(artisanID) REFERENCES artisans(artisanID) ON DELETE CASCADE);
CREATE TABLE categories(categoryID INT AUTO_INCREMENT PRIMARY KEY,categoryName VARCHAR(50) NOT NULL UNIQUE,description TEXT,image VARCHAR(255),status ENUM('Active','Inactive') DEFAULT 'Active',createdAt DATETIME DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE products(productID INT AUTO_INCREMENT PRIMARY KEY,artisanID INT NOT NULL,categoryID INT NOT NULL,productName VARCHAR(100) NOT NULL,description TEXT NOT NULL,price DECIMAL(10,2) NOT NULL,stockQuantity INT DEFAULT 0,images TEXT,material VARCHAR(100),status ENUM('Available','Out of Stock','Inactive') DEFAULT 'Available',createdAt DATETIME DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(artisanID) REFERENCES artisans(artisanID),FOREIGN KEY(categoryID) REFERENCES categories(categoryID));
CREATE TABLE cart_items(customerID INT,productID INT,qty INT NOT NULL DEFAULT 1,updatedAt DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,PRIMARY KEY(customerID,productID),FOREIGN KEY(customerID) REFERENCES users(userID) ON DELETE CASCADE,FOREIGN KEY(productID) REFERENCES products(productID) ON DELETE CASCADE);
CREATE TABLE wishlist(wishlistID INT AUTO_INCREMENT PRIMARY KEY,customerID INT NOT NULL,productID INT NOT NULL,addedAt DATETIME DEFAULT CURRENT_TIMESTAMP,UNIQUE(customerID,productID),FOREIGN KEY(customerID) REFERENCES users(userID) ON DELETE CASCADE,FOREIGN KEY(productID) REFERENCES products(productID) ON DELETE CASCADE);
CREATE TABLE orders(orderID INT AUTO_INCREMENT PRIMARY KEY,customerID INT NOT NULL,artisanID INT NOT NULL,totalAmount DECIMAL(10,2) NOT NULL,shippingAddress VARCHAR(255) NOT NULL,orderStatus ENUM('Pending','Confirmed','Processing','Shipped','Delivered','Cancelled') DEFAULT 'Pending',orderDate DATETIME DEFAULT CURRENT_TIMESTAMP,deliveryDate DATETIME NULL,deliveryBoyID INT NULL,FOREIGN KEY(deliveryBoyID) REFERENCES users(userID) ON DELETE SET NULL,FOREIGN KEY(customerID) REFERENCES users(userID),FOREIGN KEY(artisanID) REFERENCES artisans(artisanID));
CREATE TABLE IF NOT EXISTS order_tracking (
 orderID INT PRIMARY KEY,
 customerLatitude DECIMAL(10,7) NULL,
 customerLongitude DECIMAL(10,7) NULL,
 deliveryLatitude DECIMAL(10,7) NULL,
 deliveryLongitude DECIMAL(10,7) NULL,
 locationUpdatedAt DATETIME NULL,
 sharingEnabled TINYINT(1) NOT NULL DEFAULT 0,
 updatedAt DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY(orderID) REFERENCES orders(orderID) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE order_items(orderItemID INT AUTO_INCREMENT PRIMARY KEY,orderID INT NOT NULL,productID INT NOT NULL,quantity INT NOT NULL,unitPrice DECIMAL(10,2) NOT NULL,FOREIGN KEY(orderID) REFERENCES orders(orderID) ON DELETE CASCADE,FOREIGN KEY(productID) REFERENCES products(productID));
CREATE TABLE payments(paymentID INT AUTO_INCREMENT PRIMARY KEY,orderID INT NOT NULL,customerID INT NOT NULL,amount DECIMAL(10,2) NOT NULL,paymentMethod ENUM('UPI','Card','Net Banking','Cash on Delivery','Razorpay') NOT NULL,transactionID VARCHAR(100) UNIQUE NULL,paymentStatus ENUM('Pending','Successful','Failed','Refunded') DEFAULT 'Pending',paymentDate DATETIME NULL,FOREIGN KEY(orderID) REFERENCES orders(orderID) ON DELETE CASCADE,FOREIGN KEY(customerID) REFERENCES users(userID));
CREATE TABLE reviews(reviewID INT AUTO_INCREMENT PRIMARY KEY,productID INT NOT NULL,customerID INT NOT NULL,artisanID INT NOT NULL,rating TINYINT NOT NULL CHECK(rating BETWEEN 1 AND 5),reviewText TEXT,createdAt DATETIME DEFAULT CURRENT_TIMESTAMP,UNIQUE(productID,customerID),FOREIGN KEY(productID) REFERENCES products(productID) ON DELETE CASCADE,FOREIGN KEY(customerID) REFERENCES users(userID),FOREIGN KEY(artisanID) REFERENCES artisans(artisanID));
CREATE TABLE notifications(notificationID INT AUTO_INCREMENT PRIMARY KEY,userID INT NOT NULL,title VARCHAR(100) NOT NULL,message TEXT NOT NULL,notificationType ENUM('Order','Payment','Product','System') NOT NULL,isRead TINYINT(1) DEFAULT 0,createdAt DATETIME DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(userID) REFERENCES users(userID) ON DELETE CASCADE);
-- DEMO DATA (all passwords: password123)
INSERT INTO users(userID,name,email,password,phone,role,address) VALUES
(1,'Site Admin','admin@handmade.test','$2y$12$gKzthU977Vkr3R7lrR.gP.h15eEySM0GxjRdNqt6pUykDdTzY9H.O','9000000001','Admin','HQ Office, Ahmedabad'),
(2,'Asha Patel','asha@handmade.test','$2y$12$gKzthU977Vkr3R7lrR.gP.h15eEySM0GxjRdNqt6pUykDdTzY9H.O','9000000002','Artisan','12 Potter Lane, Kalol, Gujarat'),
(3,'Meera Shah','meera@handmade.test','$2y$12$gKzthU977Vkr3R7lrR.gP.h15eEySM0GxjRdNqt6pUykDdTzY9H.O','9000000003','Artisan','45 Weaver Street, Surat'),
(4,'Dev Joshi','dev@handmade.test','$2y$12$gKzthU977Vkr3R7lrR.gP.h15eEySM0GxjRdNqt6pUykDdTzY9H.O','9000000004','Artisan','8 Carpenter Road, Rajkot'),
(5,'Riya Mehta','riya@handmade.test','$2y$12$gKzthU977Vkr3R7lrR.gP.h15eEySM0GxjRdNqt6pUykDdTzY9H.O','9000000005','Customer','21 Lake View Apartments, Gandhinagar, Gujarat'),
(6,'Karan Desai','karan@handmade.test','$2y$12$gKzthU977Vkr3R7lrR.gP.h15eEySM0GxjRdNqt6pUykDdTzY9H.O','9000000006','Customer','77 Green Park Society, Vadodara, Gujarat'),
(7,'Nila Rao','nila@handmade.test','$2y$12$gKzthU977Vkr3R7lrR.gP.h15eEySM0GxjRdNqt6pUykDdTzY9H.O','9000000007','Artisan','3 Candle Court, Pune');
INSERT INTO admins VALUES(1,'users,artisans,products,categories,orders,payments,reviews',0,0,NOW());
INSERT INTO artisans(artisanID,businessName,craftType,bio,experience,badgeLevel,averageRating,completedOrders,verificationStatus) VALUES
(2,'Asha Pottery Studio','Pottery','Wheel-thrown stoneware inspired by Gujarati village traditions.',14,'Elite',4.8,24,'Approved'),
(3,'Meera Weaves','Textiles','Hand-loomed cotton and silk using natural dyes.',9,'3 Star',4.6,12,'Approved'),
(4,'Dev Woodcraft','Woodwork','Sustainable sheesham and teak home decor.',2,'New Onboard',0.0,0,'Approved'),
(7,'Nila Candles','Candles','Soy wax candles with essential oils.',1,'New Onboard',0.0,0,'Pending');
INSERT INTO customers VALUES(5,'21 Lake View Apartments, Gandhinagar, Gujarat',2,NOW()),(6,'77 Green Park Society, Vadodara, Gujarat',0,NOW());
INSERT INTO artisan_information(artisanID,craftDetails,materialsUsed,certifications) VALUES(2,'Food-safe glazed stoneware fired at 1200°C.','Stoneware clay, lead-free glaze','State Handicrafts Award 2021'),(3,'Handloom weaving with azo-free natural dyes.','Cotton, silk, indigo, madder','Handloom Mark'),(4,'Furniture-grade hand carving.','Sheesham, teak, beeswax polish','Craft Council Member'),(7,'Small-batch poured candles.','Soy wax, cotton wick, essential oils','');
INSERT INTO customer_teams(teamID,customerID,teamName,isDefault) VALUES(1,5,'My Favourite Artisans',1),(2,6,'My Favourite Artisans',1);
INSERT INTO team_members VALUES(1,2),(1,3);
INSERT INTO categories(categoryID,categoryName,description) VALUES(1,'Pottery','Hand-thrown ceramics and clay ware'),(2,'Textiles','Woven, embroidered and dyed fabrics'),(3,'Woodcraft','Carved and turned wooden goods'),(4,'Jewellery','Handmade ornaments'),(5,'Home Decor','Decorative handmade accents');
INSERT INTO products(productID,artisanID,categoryID,productName,description,price,stockQuantity,material,status) VALUES
(1,2,1,'Blue Glazed Tea Set','Teapot with four cups, hand-painted cobalt glaze.',1850.00,12,'Stoneware','Available'),
(2,2,1,'Terracotta Planter','Breathable planter with drainage hole, 8 inch.',450.00,30,'Terracotta','Available'),
(3,2,1,'Rustic Dinner Plate (Set of 4)','Food-safe plates in earthy brown glaze.',1400.00,8,'Stoneware','Available'),
(4,3,2,'Indigo Cotton Throw','Hand-loomed throw dyed with natural indigo.',2200.00,10,'Cotton, Indigo','Available'),
(5,3,2,'Silk Hand-Block Scarf','Block-printed pure silk scarf.',1650.00,15,'Silk','Available'),
(6,3,2,'Woven Table Runner','Geometric pattern cotton runner, 6 ft.',890.00,20,'Cotton','Available'),
(7,4,3,'Carved Sheesham Serving Tray','Hand-carved tray with brass handles.',1250.00,9,'Sheesham','Available'),
(8,4,3,'Teak Wall Shelf','Floating shelf with beeswax finish.',1750.00,5,'Teak','Available'),
(9,4,5,'Wooden Elephant Figurine','Hand-carved decorative elephant.',650.00,0,'Sheesham','Out of Stock'),
(10,3,4,'Beaded Tassel Necklace','Handmade beaded necklace with silk tassel.',950.00,18,'Glass beads, silk','Available'),
(11,2,5,'Ceramic Wind Chime','Hand-glazed ceramic chime with soothing tone.',720.00,14,'Ceramic','Available');
INSERT INTO orders(orderID,customerID,artisanID,totalAmount,shippingAddress,orderStatus,orderDate,deliveryDate) VALUES
(1,5,2,2300.00,'21 Lake View Apartments, Gandhinagar, Gujarat','Delivered','2026-08-10 11:00:00','2026-08-15 16:00:00'),
(2,5,3,2200.00,'21 Lake View Apartments, Gandhinagar, Gujarat','Delivered','2026-08-20 09:30:00','2026-08-26 14:00:00'),
(3,6,2,1400.00,'77 Green Park Society, Vadodara, Gujarat','Shipped','2026-09-28 18:00:00',NULL);
INSERT INTO order_items(orderID,productID,quantity,unitPrice) VALUES(1,1,1,1850.00),(1,2,1,450.00),(2,4,1,2200.00),(3,3,1,1400.00);
INSERT INTO payments(orderID,customerID,amount,paymentMethod,transactionID,paymentStatus,paymentDate) VALUES(1,5,2300.00,'UPI','TXN8A1F00C2D3E4','Successful','2026-08-10 11:02:00'),(2,5,2200.00,'Card','TXN7B2E11D3E4F5','Successful','2026-08-20 09:33:00'),(3,6,1400.00,'Cash on Delivery',NULL,'Pending',NULL);
INSERT INTO reviews(productID,customerID,artisanID,rating,reviewText) VALUES(1,5,2,5,'Gorgeous glaze and sturdy. Arrived well packed!'),(4,5,3,5,'Soft, beautiful colour and genuinely handmade.');
INSERT INTO notifications(userID,title,message,notificationType) VALUES(5,'Order delivered','Your order #2 was delivered. Please leave a review.','Order'),(2,'New order','You received order #3 (₹1400).','Order'),(1,'New artisan','Artisan Nila Rao awaits verification.','System');

-- LOCAL PRODUCT PHOTOS (bundled in assets/images/products; no remote download required)
-- Artisan-uploaded images and all existing products are retained.
UPDATE products SET images='https://images.unsplash.com/photo-1606723893028-3e3ba2eac9bf?auto=format&fit=crop&fm=jpg&q=85&w=1200' WHERE productID=1;
UPDATE products SET images='assets/images/products/terracotta-vase.webp' WHERE productID=2;
UPDATE products SET images='https://images.unsplash.com/photo-1759847365004-8c17665602a6?auto=format&fit=crop&fm=jpg&q=85&w=1200' WHERE productID=3;
UPDATE products SET images='assets/images/products/woven-jute-bag.webp' WHERE productID=4;
UPDATE products SET images='https://images.unsplash.com/photo-1728162800252-b65d0548efea?auto=format&fit=crop&fm=jpg&q=85&w=1200' WHERE productID=5;
UPDATE products SET images='assets/images/products/rattan-storage-basket.webp' WHERE productID=6;
UPDATE products SET images='assets/images/products/carved-wooden-tray.webp' WHERE productID=7;
UPDATE products SET images='https://images.unsplash.com/photo-1758366279159-cc85ee15dca5?auto=format&fit=crop&fm=jpg&q=85&w=1200' WHERE productID=8;
UPDATE products SET images='assets/images/products/carved-wooden-elephant.webp' WHERE productID=9;
UPDATE products SET images='assets/images/products/oxidized-silver-earrings.webp' WHERE productID=10;
UPDATE products SET images='assets/images/products/handmade-candle.webp' WHERE productID=11;

-- Contact form submissions (used by contact.php).
CREATE TABLE IF NOT EXISTS contact_messages (
  messageID INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  subject VARCHAR(180) NOT NULL,
  message TEXT NOT NULL,
  status ENUM('New','Reviewed','Closed') NOT NULL DEFAULT 'New',
  createdAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_contact_status_created (status, createdAt)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
