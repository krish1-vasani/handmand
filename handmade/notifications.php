<?php require 'includes/header.php';need();$u=user();
$ns=q("SELECT * FROM notifications WHERE userID=? ORDER BY createdAt DESC LIMIT 100",[$u['id']])->fetchAll();
q("UPDATE notifications SET isRead=1 WHERE userID=?",[$u['id']]);
head('Notifications');?><h1>Notifications</h1><?php foreach($ns as $n)echo '<div class="box"'.($n['isRead']?'':' style="border-left:4px solid #9c4a1a"').'><b>'.e($n['title']).'</b> <span class="badge">'.e($n['notificationType']).'</span><br>'.e($n['message']).'<br><small>'.e($n['createdAt']).'</small></div>';if(!$ns)echo '<p>Nothing yet.</p>';foot();
