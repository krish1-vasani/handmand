<?php require 'includes/header.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $u=q("SELECT * FROM users WHERE email=?",[strtolower(trim($_POST['email']))])->fetch();
 if(!$u||!password_verify($_POST['password'],$u['password']))flash('Invalid email or password.');
 elseif($u['status']!=='Active')flash('Your account is '.$u['status'].'. Contact admin.');
 else{session_regenerate_id(true);$_SESSION['u']=['id'=>$u['userID'],'name'=>$u['name'],'role'=>$u['role']];
  go(['Admin'=>'admin.php','Artisan'=>'artisan.php','Customer'=>'orders.php','Delivery Boy'=>'delivery_boy.php'][$u['role']]??'index.php');}}
head('Login');?>
<div class="box form"><h2>Login</h2><form method="post"><?=csrf()?><input type="email" name="email" placeholder="Email" required><input type="password" name="password" placeholder="Password" required><button>Login</button></form>
<p><small>Demo: admin@handmade.test · asha@handmade.test (artisan) · riya@handmade.test (customer) — password: <b>password123</b></small></p></div><?php foot();
