<?php require 'includes/header.php';need('Customer');$u=user();
if($_SERVER['REQUEST_METHOD']==='POST'){$d=$_POST['do'];
 $own=fn($t)=>q("SELECT 1 FROM customer_teams WHERE teamID=? AND customerID=?",[$t,$u['id']])->fetch();
 if($d==='new'&&trim($_POST['name'])!=='')q("INSERT INTO customer_teams(customerID,teamName)VALUES(?,?)",[$u['id'],trim($_POST['name'])]);
 if($d==='add'&&$own($_POST['team'])&&q("SELECT 1 FROM artisans WHERE artisanID=? AND verificationStatus='Approved'",[$_POST['artisan']])->fetch())q("INSERT IGNORE INTO team_members(teamID,artisanID)VALUES(?,?)",[$_POST['team'],$_POST['artisan']]);
 if($d==='rm'&&$own($_POST['team']))q("DELETE FROM team_members WHERE teamID=? AND artisanID=?",[$_POST['team'],$_POST['id']]);
 if($d==='def'&&$own($_POST['id'])){q("UPDATE customer_teams SET isDefault=0 WHERE customerID=?",[$u['id']]);q("UPDATE customer_teams SET isDefault=1 WHERE teamID=?",[$_POST['id']]);}
 if($d==='del'&&$own($_POST['id']))q("DELETE FROM customer_teams WHERE teamID=?",[$_POST['id']]);
 go('teams.php');}
$ts=q("SELECT * FROM customer_teams WHERE customerID=? ORDER BY isDefault DESC",[$u['id']])->fetchAll();
$ar=q("SELECT artisanID,businessName,craftType,badgeLevel FROM artisans WHERE verificationStatus='Approved' ORDER BY businessName")->fetchAll();
head('My teams');?><h1>My artisan teams</h1><p>Group trusted artisans so you can reorder from the same people.</p>
<div class="box"><form method="post" style="display:flex;gap:8px"><?=csrf()?><input type="hidden" name="do" value="new"><input name="name" placeholder="New team name" required maxlength="50"><button>Create</button></form></div>
<?php foreach($ts as $t){$m=q("SELECT a.* FROM team_members tm JOIN artisans a ON a.artisanID=tm.artisanID WHERE tm.teamID=?",[$t['teamID']])->fetchAll();?>
<div class="box"><h3><?=e($t['teamName'])?> <?=$t['isDefault']?'<span class="badge">Default</span>':''?></h3>
<?php foreach($m as $x)echo '<p><a href="artisan_profile.php?id='.$x['artisanID'].'">'.e($x['businessName']).'</a> ('.e($x['craftType']).') '.badge($x['badgeLevel']).' '.pf('rm',$x['artisanID'],'<input type="hidden" name="team" value="'.$t['teamID'].'"><button class="sm red">Remove</button>').'</p>';?>
<form method="post" style="display:flex;gap:8px"><?=csrf()?><input type="hidden" name="do" value="add"><input type="hidden" name="team" value="<?=$t['teamID']?>"><select name="artisan"><?php foreach($ar as $x)echo '<option value="'.$x['artisanID'].'">'.e($x['businessName'].' — '.$x['craftType'].' ('.$x['badgeLevel'].')').'</option>';?></select><button>Add artisan</button></form>
<?=pf('def',$t['teamID'],'<button class="btn2 sm">Make default</button>')?> <?=pf('del',$t['teamID'],'<button class="red sm">Delete team</button>')?></div><?php }foot();
