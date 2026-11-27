<?php require_once __DIR__.'/../config.php';
function head($t){$u=user();$c=0;$n=0;
 if($u){$n=q("SELECT COUNT(*) n FROM notifications WHERE userID=? AND isRead=0",[$u['id']])->fetch()['n'];
  if($u['role']==='Customer')$c=q("SELECT COALESCE(SUM(qty),0) n FROM cart_items WHERE customerID=?",[$u['id']])->fetch()['n'];}
 echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($t).' | Handmade Crafts</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"><link rel="stylesheet" href="'.BASE.'assets/style.css"></head><body><div class="announcement"><span>MADE BY HAND · MADE TO BE KEPT</span><span>Thoughtful finds from independent artisans <b>✦</b></span></div><header><a class="logo" href="'.BASE.'"><span class="logo-mark">m</span><span class="logo-type"><strong>Mitti &amp; Made</strong><small>THE HANDMADE MARKETPLACE</small></span></a><button class="burger" onclick="document.querySelector(\'nav\').classList.toggle(\'open\')">☰</button><nav><a href="'.BASE.'">Home</a><a href="'.BASE.'#products">Shop</a><a href="'.BASE.'#categories">Categories</a><a href="'.BASE.'search.php">Search</a><a href="'.BASE.'#artisans">Artisans</a><a href="'.BASE.'about.php">Our Story</a><a href="'.BASE.'contact.php">Contact</a>';
 if(!$u)echo '<a href="'.BASE.'login.php">Login</a><a class="btn" href="'.BASE.'register.php">Join Us</a>';
 else{
  if($u['role']==='Customer')echo '<a href="'.BASE.'profile.php">My Profile</a><a href="'.BASE.'wishlist.php">♡ Wishlist</a><a href="'.BASE.'cart.php">🛒 Cart ('.$c.')</a><a href="'.BASE.'orders.php">Orders</a>';
  if($u['role']==='Artisan')echo '<a href="'.BASE.'artisan.php">Artisan Dashboard</a>';
  if($u['role']==='Delivery Boy')echo '<a href="'.BASE.'delivery_boy.php">Delivery Dashboard</a>';
  if($u['role']==='Admin')echo '<a href="'.BASE.'admin.php">Admin Dashboard</a>';
  echo '<a href="'.BASE.'notifications.php">🔔 '.$n.'</a><a href="'.BASE.'logout.php">Logout</a>';}
 echo '</nav></header><main>';
 if(!empty($_SESSION['f'])){echo '<div class="flash">'.e($_SESSION['f']).'</div>';unset($_SESSION['f']);}}
function foot(){echo '</main><footer><div class="footer-brand"><span class="logo-mark">m</span><div><strong>Mitti &amp; Made</strong><small>Thoughtfully made. Beautifully found.</small></div></div><p>Unique pieces, meaningful stories, and the hands that make them.</p><div class="footer-links"><a href="'.BASE.'about.php">Our Story</a><a href="'.BASE.'search.php">Shop Collection</a><a href="'.BASE.'contact.php">Contact</a></div><small>© '.date('Y').' Handmade Crafts Marketplace · Built with PHP, MySQL &amp; care.</small></footer><script src="'.BASE.'assets/app.js"></script></body></html>';}
function badge($b){return '<span class="badge b'.preg_replace('/\W/','',$b).'">'.($b==='Elite'?'👑 ':($b==='New Onboard'?'🌱 ':'⭐ ')).e($b).'</span>';}
function product_image_src($product){
 $raw=trim(explode(',',(string)($product['images']??''))[0]);
 $name=mb_strtolower(trim((string)($product['productName']??'')));
 $localMap=[
  'terracotta planter'=>'assets/images/products/terracotta-vase.webp',
  'indigo cotton throw'=>'assets/images/products/woven-jute-bag.webp',
  'woven table runner'=>'assets/images/products/rattan-storage-basket.webp',
  'carved sheesham serving tray'=>'assets/images/products/carved-wooden-tray.webp',
  'wooden elephant figurine'=>'assets/images/products/carved-wooden-elephant.webp',
  'beaded tassel necklace'=>'assets/images/products/oxidized-silver-earrings.webp',
  'ceramic wind chime'=>'assets/images/products/handmade-candle.webp'
 ];
 $legacyPhotoIds=['1701383700322-007c0fe0a154','1762764214015-d5c22646465b','1728162800252-b65d0548efea','1648288718348-4b6d53755716','1742402512037-01abfdb81535','1667059564698-33b42431e44a','1759847365004-8c17665602a6','1758487424832-a53ae6cdefdb','1758366279159-cc85ee15dca5','1689079565165-2aab0d935c12','1661009603404-200d20353dac','1762102866829-427130c23d12'];
 $isLegacy=false;
 foreach($legacyPhotoIds as $photoId){if($raw!=='' && strpos($raw,$photoId)!==false){$isLegacy=true;break;}}
 if(isset($localMap[$name]) && ($raw==='' || $isLegacy)) return BASE.$localMap[$name];
 // The old seeded shelf image was also duplicated; use its distinct wood-shelf photo.
 if($name==='teak wall shelf' && ($raw==='' || $isLegacy)) return 'https://images.unsplash.com/photo-1758366279159-cc85ee15dca5?auto=format&fit=crop&fm=jpg&q=85&w=1200';
 if($raw==='') return BASE.'assets/images/handmade-crafts-collection.webp';
 if(preg_match('#^https?://#i',$raw)) return $raw;
 return BASE.ltrim($raw,'/');
}
function card($p){
 $img=product_image_src($p);$fallback=BASE.'assets/images/handmade-crafts-collection.webp';
 $onerror='this.onerror=null;this.src="'.e($fallback).'"';
 $rating=(float)($p['productRating']??$p['averageRating']??0);$reviews=(int)($p['reviewCount']??0);
 echo '<a class="card product-card" href="'.BASE.'product.php?id='.$p['productID'].'"><div class="img"><img loading="lazy" src="'.e($img).'" onerror="'.e($onerror).'" alt="'.e($p['productName']).'"><span class="product-tag">ARTISAN PICK</span><span class="quick-heart">♡</span></div><div class="product-card-body"><p class="maker-line">'.e($p['businessName']).'</p><h3>'.e($p['productName']).'</h3><div class="product-rating"><span>★★★★★</span><b>'.number_format($rating,1).'</b><small>'.($reviews?$reviews.' reviews':'Artisan rated').'</small></div><b class="price">₹'.number_format($p['price'],2).'</b><p class="delivery-note">✓ Handmade · Ready to ship</p><span class="card-badge">'.e($p['badgeLevel']).' artisan</span></div></a>';
}

function tbl($rows,$fn=null){if(!$rows){echo '<p>No records.</p>';return;}echo '<div class="scroll box"><table><tr>';foreach(array_keys($rows[0]) as $k)echo '<th>'.e($k).'</th>';if($fn)echo '<th>Actions</th>';echo '</tr>';
 foreach($rows as $r){echo '<tr>';foreach($r as $v)echo '<td>'.e($v).'</td>';if($fn)echo '<td>'.$fn($r).'</td>';echo '</tr>';}echo '</table></div>';}
function pf($name,$id,$inner){return '<form method="post" style="display:inline">'.csrf().'<input type="hidden" name="do" value="'.$name.'"><input type="hidden" name="id" value="'.$id.'">'.$inner.'</form>';}
