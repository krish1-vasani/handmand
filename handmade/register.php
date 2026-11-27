<?php require 'includes/header.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $n=trim($_POST['name']);$em=strtolower(trim($_POST['email']));$pw=$_POST['password'];$role=in_array($_POST['role']??'', ['Artisan','Delivery Boy'], true)?$_POST['role']:'Customer';$ph=trim($_POST['phone']);
 if(strlen($n)<2||!filter_var($em,FILTER_VALIDATE_EMAIL)||strlen($pw)<8||!preg_match('/^[0-9+ -]{7,15}$/',$ph))flash('Please enter a valid name, email, phone and a password of 8+ characters.');
 elseif(q("SELECT 1 FROM users WHERE email=?",[$em])->fetch())flash('Email already registered.');
 elseif($role==='Artisan'&&(trim($_POST['biz'])===''||trim($_POST['craft'])===''))flash('Business name and craft type are required for artisans.');
 else{q("INSERT INTO users(name,email,password,phone,role,address)VALUES(?,?,?,?,?,?)",[$n,$em,password_hash($pw,PASSWORD_DEFAULT),$ph,$role,trim($_POST['address'])]);$id=$pdo->lastInsertId();
  if($role==='Artisan'){q("INSERT INTO artisans(artisanID,businessName,craftType,bio,experience)VALUES(?,?,?,?,?)",[$id,trim($_POST['biz']),trim($_POST['craft']),trim($_POST['bio']),max(0,(int)$_POST['exp'])]);q("INSERT INTO artisan_information(artisanID,craftDetails)VALUES(?,?)",[$id,trim($_POST['craft'])]);
   foreach(q("SELECT userID FROM users WHERE role='Admin'")->fetchAll() as $a)notify($a['userID'],'New artisan','Artisan '.$n.' awaits verification.','System');}
  elseif($role==='Customer'){q("INSERT INTO customers(customerID,defaultAddress)VALUES(?,?)",[$id,trim($_POST['address'])]);q("INSERT INTO customer_teams(customerID,teamName,isDefault)VALUES(?,?,1)",[$id,'My Favourite Artisans']);}
  notify($id,'Welcome!','Your account has been created.');flash('Registration successful. Please login.');go('login.php');}}
head('Register');?>
<div class="box form"><h2>Create account</h2><form method="post"><?=csrf()?>
<label>Register as</label><select name="role" onchange="document.getElementById('ar').style.display=this.value=='Artisan'?'block':'none'"><option>Customer</option><option>Artisan</option><option>Delivery Boy</option></select>
<input name="name" placeholder="Full name" required maxlength="50"><input type="email" name="email" placeholder="Email" required><input type="password" name="password" placeholder="Password (min 8)" required minlength="8"><input name="phone" placeholder="Phone" required><input name="address" placeholder="Address">
<div id="ar" style="display:none"><input name="biz" placeholder="Business name"><input name="craft" placeholder="Craft type (e.g. Pottery)"><input type="number" name="exp" min="0" placeholder="Years of experience"><textarea name="bio" placeholder="About your craft"></textarea><small>Artisan accounts need admin approval before products go live. Delivery Boy accounts can be assigned to orders by the admin.</small></div>
<button>Register</button></form></div><?php foot();
