<?php require 'includes/header.php';
$a=q("SELECT a.*,u.name,i.craftDetails,i.materialsUsed,i.certifications FROM artisans a JOIN users u ON u.userID=a.artisanID LEFT JOIN artisan_information i ON i.artisanID=a.artisanID WHERE a.artisanID=? AND a.verificationStatus='Approved'",[(int)($_GET['id']??0)])->fetch();
if(!$a){flash('Artisan not found.');go('');}
$ps=q("SELECT p.*,?AS businessName,?AS badgeLevel,?AS averageRating FROM products p WHERE artisanID=? AND status='Available'",[$a['businessName'],$a['badgeLevel'],$a['averageRating'],$a['artisanID']])->fetchAll();
head($a['businessName']);?>
<div class="box"><h1><?=e($a['businessName'])?> <?=badge($a['badgeLevel'])?></h1><p><?=e($a['craftType'])?> · <?=$a['experience']?> yrs · ★ <?=$a['averageRating']?> · <?=$a['completedOrders']?> completed orders</p><p><?=e($a['bio'])?></p><p><b>Craft details:</b> <?=e($a['craftDetails'])?><br><b>Materials:</b> <?=e($a['materialsUsed'])?><br><b>Certifications:</b> <?=e($a['certifications'])?></p></div>
<div class="grid"><?php foreach($ps as $p)card($p);?></div><?php foot();
