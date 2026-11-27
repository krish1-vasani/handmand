<?php require 'includes/header.php'; need('Customer'); $u=user();
$details=q("SELECT u.name,u.email,u.phone,u.address,up.profilePhoto FROM users u LEFT JOIN user_profiles up ON up.userID=u.userID WHERE u.userID=?",[$u['id']])->fetch();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $do=$_POST['do']??'';
 if($do==='profile'){
  $name=trim($_POST['name']??''); $phone=trim($_POST['phone']??'');
  if(strlen($name)<2 || strlen($name)>50){flash('Name must be between 2 and 50 characters.');go('profile.php');}
  $photo=$details['profilePhoto']??null;
  if(!empty($_FILES['photo']['name'])){
   if($_FILES['photo']['error']!==UPLOAD_ERR_OK || $_FILES['photo']['size']>3*1024*1024){flash('Choose an image smaller than 3 MB.');go('profile.php');}
   $finfo=new finfo(FILEINFO_MIME_TYPE);$mime=$finfo->file($_FILES['photo']['tmp_name']);$ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;
   if(!$ext){flash('Only JPG, PNG or WEBP images are allowed.');go('profile.php');}
   $dir=__DIR__.'/uploads/profiles';if(!is_dir($dir))mkdir($dir,0755,true);
   $filename='user_'.$u['id'].'_'.bin2hex(random_bytes(5)).'.'.$ext;
   if(!move_uploaded_file($_FILES['photo']['tmp_name'],$dir.'/'.$filename)){flash('Could not save profile photo.');go('profile.php');}
   if($photo && str_starts_with($photo,'uploads/profiles/')){@unlink(__DIR__.'/'.$photo);} $photo='uploads/profiles/'.$filename;
  }
  q("UPDATE users SET name=?,phone=? WHERE userID=?",[$name,$phone,$u['id']]);
  q("INSERT INTO user_profiles(userID,profilePhoto) VALUES(?,?) ON DUPLICATE KEY UPDATE profilePhoto=VALUES(profilePhoto)",[$u['id'],$photo]);
  $_SESSION['u']['name']=$name;flash('Profile updated successfully.');go('profile.php');
 }
 if($do==='address'){
  $line=trim($_POST['addressLine']??'');$label=trim($_POST['label']??'Home');$landmark=trim($_POST['landmark']??'');$lat=$_POST['latitude']??'';$lng=$_POST['longitude']??'';
  if(strlen($line)<8){flash('Please enter a complete delivery address.');go('profile.php');}
  $lat= is_numeric($lat)&&abs((float)$lat)<=90?(float)$lat:null; $lng=is_numeric($lng)&&abs((float)$lng)<=180?(float)$lng:null;
  $pdo->beginTransaction();try{if(isset($_POST['isDefault']))q("UPDATE user_addresses SET isDefault=0 WHERE userID=?",[$u['id']]);q("INSERT INTO user_addresses(userID,label,recipientName,phone,addressLine,landmark,latitude,longitude,isDefault) VALUES(?,?,?,?,?,?,?,?,?)",[$u['id'],$label,$details['name'],$details['phone'],$line,$landmark,$lat,$lng,isset($_POST['isDefault'])?1:0]);if(isset($_POST['isDefault']))q("UPDATE users SET address=? WHERE userID=?",[$line.($landmark?' · '.$landmark:''),$u['id']]);$pdo->commit();flash('Address saved.');}catch(Throwable $e){$pdo->rollBack();flash('Could not save address. Please run migration_live_features.sql first.');}go('profile.php');
 }
 if($do==='delete_address'){q("DELETE FROM user_addresses WHERE addressID=? AND userID=?",[(int)$_POST['id'],$u['id']]);flash('Address removed.');go('profile.php');}
}
$addresses=q("SELECT * FROM user_addresses WHERE userID=? ORDER BY isDefault DESC, addressID DESC",[$u['id']])->fetchAll();head('My profile');
?>
<div class="page-heading"><span class="eyebrow">YOUR ACCOUNT</span><h1>My profile</h1><p>Keep your details and delivery addresses up to date.</p></div>
<div class="profile-layout"><section class="box profile-card"><h2>Personal details</h2><form method="post" enctype="multipart/form-data"><?=csrf()?><input type="hidden" name="do" value="profile"><div class="profile-photo-wrap"><?php if(!empty($details['profilePhoto'])): ?><img class="profile-photo" src="<?=e($details['profilePhoto'])?>" alt="Profile photo"><?php else: ?><div class="profile-photo profile-photo-empty">👤</div><?php endif; ?><label class="btn2 photo-picker">Change photo<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" hidden></label><small>JPG, PNG or WEBP · up to 3 MB</small></div><label>Full name</label><input name="name" maxlength="50" required value="<?=e($details['name'])?>"><label>Email address</label><input value="<?=e($details['email'])?>" disabled><small>Email changes are disabled for account security.</small><label>Phone number</label><input name="phone" maxlength="15" value="<?=e($details['phone'])?>"><button>Save profile</button></form></section>
<section class="box"><h2>Saved delivery addresses</h2><p class="muted">Save a home or work address for faster checkout.</p><?php foreach($addresses as $a): ?><div class="saved-address"><b><?=e($a['label'])?> <?=((int)$a['isDefault']===1)?'<span class="status-pill">Default</span>':''?></b><p><?=e($a['addressLine'])?><?=($a['landmark']?' · '.e($a['landmark']):'')?></p><?php if($a['latitude']!==null): ?><small>📍 Map pin saved</small><?php endif; ?><?=pf('delete_address',$a['addressID'],'<button class="sm red">Remove</button>')?></div><?php endforeach; ?>
<h3>Add an address</h3><form method="post" id="addressForm"><?=csrf()?><input type="hidden" name="do" value="address"><input type="hidden" name="latitude" id="addrLat"><input type="hidden" name="longitude" id="addrLng"><label>Label</label><select name="label"><option>Home</option><option>Work</option><option>Other</option></select><label>Complete address</label><textarea name="addressLine" id="addressLine" required minlength="8" placeholder="House / flat, street, area, city, PIN code"></textarea><label>Landmark (optional)</label><input name="landmark" placeholder="Near a known place"><button type="button" class="btn2" id="getAddressLocation">📍 Use my current location</button><p id="locationStatus" class="muted" aria-live="polite"></p><label class="checkline"><input type="checkbox" name="isDefault" value="1"> Set as my default address</label><button>Save address</button></form></section></div>
<script>document.getElementById('getAddressLocation').addEventListener('click',()=>{const s=document.getElementById('locationStatus');if(!navigator.geolocation){s.textContent='Location is not supported by this browser.';return;}s.textContent='Requesting location permission…';navigator.geolocation.getCurrentPosition(p=>{document.getElementById('addrLat').value=p.coords.latitude;document.getElementById('addrLng').value=p.coords.longitude;s.textContent='Location pin saved. Please also enter your full address above.';},e=>{s.textContent=e.code===1?'Permission denied. Enter the address manually.':'Could not get location. Try again or enter it manually.';},{enableHighAccuracy:true,timeout:12000,maximumAge:60000});});document.querySelector('input[name="photo"]').addEventListener('change',e=>{if(e.target.files[0])document.querySelector('.photo-picker').firstChild.textContent=' '+e.target.files[0].name;});</script><?php foot(); ?>