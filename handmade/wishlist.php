<?php require 'includes/header.php';need('Customer');$u=user();
if($_SERVER['REQUEST_METHOD']==='POST'){$id=(int)$_POST['id'];
 if($_POST['do']==='rm')q("DELETE FROM wishlist WHERE customerID=? AND productID=?",[$u['id'],$id]);
 if($_POST['do']==='move'){q("INSERT INTO cart_items(customerID,productID,qty)VALUES(?,?,1) ON DUPLICATE KEY UPDATE qty=qty",[$u['id'],$id]);q("DELETE FROM wishlist WHERE customerID=? AND productID=?",[$u['id'],$id]);flash('Moved to cart.');}
 go('wishlist.php');}
$ps=q("SELECT p.*,a.businessName,a.badgeLevel,a.averageRating FROM wishlist w JOIN products p ON p.productID=w.productID JOIN artisans a ON a.artisanID=p.artisanID WHERE w.customerID=?",[$u['id']])->fetchAll();
head('Wishlist');?><h1>My wishlist</h1><div class="grid"><?php foreach($ps as $p){echo '<div>';card($p);echo pf('move',$p['productID'],'<button class="sm">Move to cart</button>').pf('rm',$p['productID'],'<button class="sm red">Remove</button>').'</div>';}?></div><?php if(!$ps)echo '<p>No saved products yet.</p>';foot();
