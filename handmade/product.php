<?php require 'includes/header.php';
$id=(int)($_GET['id']??0);$u=user();
$p=q("SELECT p.*,a.businessName,a.badgeLevel,a.averageRating,a.craftType,a.experience,c.categoryName FROM products p JOIN artisans a ON a.artisanID=p.artisanID JOIN categories c ON c.categoryID=p.categoryID WHERE p.productID=? AND p.status<>'Inactive' AND a.verificationStatus='Approved'",[$id])->fetch();
if(!$p){flash('Product not found.');go('');}
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!$u||$u['role']!=='Customer'){flash('Please login as a customer.');go('login.php');}
 // Prevent foreign-key errors if a customer record was deleted/re-imported.
 if(!q("SELECT 1 FROM users WHERE userID=? AND role='Customer' AND status='Active'",[$u['id']])->fetch()){
  unset($_SESSION['u']);
  flash('Your session is no longer valid. Please login again.');
  go('login.php');
 }
 $d=$_POST['do'];
 if($d==='cart'){$qty=max(1,(int)$_POST['qty']);if($p['status']!=='Available'||$qty>$p['stockQuantity'])flash('Requested quantity not available.');
  else{q("INSERT INTO cart_items(customerID,productID,qty)VALUES(?,?,?) ON DUPLICATE KEY UPDATE qty=LEAST(qty+VALUES(qty),?)",[$u['id'],$id,$qty,$p['stockQuantity']]);flash('Added to cart.');}}
 if($d==='wish'){q("INSERT IGNORE INTO wishlist(customerID,productID)VALUES(?,?)",[$u['id'],$id]);flash('Saved to wishlist.');}
 if($d==='review'){$r=(int)$_POST['rating'];$ok=q("SELECT 1 FROM order_items oi JOIN orders o ON o.orderID=oi.orderID WHERE o.customerID=? AND oi.productID=? AND o.orderStatus='Delivered'",[$u['id'],$id])->fetch();
  if($r<1||$r>5)flash('Rating must be 1-5.');elseif(!$ok)flash('You can review only delivered purchases.');
  else{q("INSERT INTO reviews(productID,customerID,artisanID,rating,reviewText)VALUES(?,?,?,?,?) ON DUPLICATE KEY UPDATE rating=VALUES(rating),reviewText=VALUES(reviewText)",[$id,$u['id'],$p['artisanID'],$r,trim($_POST['text'])]);updateBadge($p['artisanID']);notify($p['artisanID'],'New review',"A customer rated {$p['productName']} $r/5.",'Product');flash('Thanks for your review!');}}
 go('product.php?id='.$id);}
$rv=q("SELECT r.*,u.name FROM reviews r JOIN users u ON u.userID=r.customerID WHERE productID=? ORDER BY createdAt DESC",[$id])->fetchAll();
$img=product_image_src($p);$imageFallback=BASE.'assets/images/handmade-crafts-collection.webp';
head($p['productName']);?>
<div class="two"><div class="img" style="height:340px"><img src="<?=e($img)?>" onerror="this.onerror=null;this.src='<?=e($imageFallback)?>'" alt="<?=e($p['productName'])?>"></div>
<div class="box"><small><?=e($p['categoryName'])?></small><h1><?=e($p['productName'])?></h1><h2 class="price">₹<?=number_format($p['price'],2)?></h2><p><?=nl2br(e($p['description']))?></p><p><b>Material:</b> <?=e($p['material'])?> · <b>Stock:</b> <?=$p['stockQuantity']?> (<?=e($p['status'])?>)</p>
<p>Artisan: <a href="artisan_profile.php?id=<?=$p['artisanID']?>"><?=e($p['businessName'])?></a> <?=badge($p['badgeLevel'])?> ★ <?=$p['averageRating']?> · <?=e($p['craftType'])?>, <?=$p['experience']?> yrs</p>
<?php if(!$u||$u['role']==='Customer'):?><form method="post"><?=csrf()?><input type="hidden" name="do" value="cart"><input type="number" name="qty" value="1" min="1" max="<?=max(1,$p['stockQuantity'])?>" style="width:90px"> <button <?=$p['status']!=='Available'?'disabled':''?>>Add to cart</button></form>
<?=pf('wish',$id,'<button class="btn2">♡ Add to wishlist</button>')?><?php endif;?></div></div>
<div class="box"><h2>Reviews (<?=count($rv)?>)</h2><?php foreach($rv as $r)echo '<p><b>'.e($r['name']).'</b> '.str_repeat('★',$r['rating']).str_repeat('☆',5-$r['rating']).'<br>'.e($r['reviewText']).'</p>';?>
<?php if($u&&$u['role']==='Customer'):?><h3>Write a review</h3><form method="post"><?=csrf()?><input type="hidden" name="do" value="review"><select name="rating"><?php for($i=5;$i>=1;$i--)echo "<option>$i</option>";?></select><textarea name="text" placeholder="Share your experience"></textarea><button>Submit review</button></form><?php endif;?></div><?php foot();
