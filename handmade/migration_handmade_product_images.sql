-- Mitti & Made product-photo update
-- Safe/non-destructive: updates only the images column for named demo products.
-- Does not delete or recreate products, users, orders, reviews, or other records.
USE handmade_crafts;

UPDATE products SET images='assets/images/products/terracotta-vase.webp'
 WHERE LOWER(productName)='terracotta planter';
UPDATE products SET images='assets/images/products/woven-jute-bag.webp'
 WHERE LOWER(productName)='indigo cotton throw';
UPDATE products SET images='assets/images/products/rattan-storage-basket.webp'
 WHERE LOWER(productName)='woven table runner';
UPDATE products SET images='assets/images/products/carved-wooden-tray.webp'
 WHERE LOWER(productName)='carved sheesham serving tray';
UPDATE products SET images='https://images.unsplash.com/photo-1758366279159-cc85ee15dca5?auto=format&fit=crop&fm=jpg&q=85&w=1200'
 WHERE LOWER(productName)='teak wall shelf';
UPDATE products SET images='assets/images/products/carved-wooden-elephant.webp'
 WHERE LOWER(productName)='wooden elephant figurine';
UPDATE products SET images='assets/images/products/oxidized-silver-earrings.webp'
 WHERE LOWER(productName)='beaded tassel necklace';
UPDATE products SET images='assets/images/products/handmade-candle.webp'
 WHERE LOWER(productName)='ceramic wind chime';
