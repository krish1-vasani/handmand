<?php
session_start();
$pdo=new PDO('mysql:host=localhost;dbname=handmade_crafts;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
define('BASE', rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'] ?? '/handmade/')), '/').'/');
// Keep payment credentials out of source control. Configure these as environment variables.
if (!defined('RAZORPAY_KEY_ID')) define('RAZORPAY_KEY_ID', getenv('RAZORPAY_KEY_ID') ?: 'rzp_test_REPLACE_ME');
if (!defined('RAZORPAY_KEY_SECRET')) define('RAZORPAY_KEY_SECRET', getenv('RAZORPAY_KEY_SECRET') ?: 'REPLACE_ME');
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function user(){
    static $loaded=false, $current=null;
    if($loaded) return $current;
    $loaded=true;
    if(empty($_SESSION['u']['id'])) return null;

    // The database may have been re-imported while the browser still has an old PHP session.
    // Validate the session user against the current database before using the ID as a foreign key.
    $r=q("SELECT userID,name,email,phone,role,address,status FROM users WHERE userID=?",[(int)$_SESSION['u']['id']])->fetch();
    if(!$r || $r['status']!=='Active'){
        unset($_SESSION['u']);
        return null;
    }
    $_SESSION['u']=[
        'id'=>(int)$r['userID'],
        'name'=>$r['name'],
        'role'=>$r['role']
    ];
    $current=$_SESSION['u'];
    return $current;
}
function q($sql,$a=[]){global $pdo;$s=$pdo->prepare($sql);$s->execute($a);return $s;}
function go($p){header('Location: '.BASE.$p);exit;}
function flash($m){$_SESSION['f']=$m;}
function need($role=null){$u=user();if(!$u||($role&&$u['role']!==$role))go('login.php');}
function csrf(){return '<input type="hidden" name="t" value="'.($_SESSION['t']??=bin2hex(random_bytes(16))).'">';}
function notify($uid,$title,$msg,$type='System'){q("INSERT INTO notifications(userID,title,message,notificationType)VALUES(?,?,?,?)",[$uid,$title,$msg,$type]);}
function updateBadge($aid){
 $r=q("SELECT COALESCE(AVG(rating),0) r,COUNT(*) n FROM reviews WHERE artisanID=?",[$aid])->fetch();
 $c=(int)q("SELECT completedOrders FROM artisans WHERE artisanID=?",[$aid])->fetch()['completedOrders'];
 $avg=round($r['r'],1);$b='New Onboard';
 if($c>=3&&$r['n']>=1)$b=($avg>=4.8&&$c>=10)?'Elite':($avg>=4.5?'3 Star':($avg>=4?'2 Star':'1 Star'));
 q("UPDATE artisans SET averageRating=?,badgeLevel=? WHERE artisanID=?",[$avg,$b,$aid]);}
if($_SERVER['REQUEST_METHOD']==='POST'&&!hash_equals($_SESSION['t']??'x',$_POST['t']??'')){http_response_code(400);die('Invalid security token. Go back and retry.');}
