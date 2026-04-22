<?php
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Local MySQL bundled in container
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'transauct_user');
define('DB_PASS', 'TransAuct2024!');
define('DB_NAME', 'transauct');
define('SITE_NAME','TransAuct');
define('CURRENCY','&#8377;');

$conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if($conn->connect_error) {
    die('<!DOCTYPE html><html><head><meta charset="UTF-8">
    <style>*{box-sizing:border-box;margin:0;padding:0}body{font-family:sans-serif;background:#080810;color:#f0f0f8;display:flex;align-items:center;justify-content:center;min-height:100vh;padding:2rem}.box{background:#1a1a2e;border:1px solid rgba(255,255,255,0.1);border-radius:12px;padding:2rem;max-width:500px;width:100%}h2{color:#ff6b6b;margin-bottom:1rem}code{background:#0e0e1a;padding:3px 8px;border-radius:4px;font-size:13px;color:#a89cff}p{color:#a0a0c0;margin-bottom:.75rem;font-size:14px;line-height:1.6}</style>
    </head><body><div class="box"><h2>DB Error</h2><p><code>' . htmlspecialchars($conn->connect_error) . '</code></p></div></body></html>');
}
$conn->set_charset('utf8mb4');

function isLoggedIn(){ return isset($_SESSION['user_id']); }
function requireLogin(){ if(!isLoggedIn()){ $_SESSION['redirect']=$_SERVER['REQUEST_URI']??''; header('Location: /login.php'); exit; } }
function requireRole($r){ requireLogin(); if($_SESSION['role']!==$r){ header('Location: /index.php'); exit; } }
function isAdmin(){ return isset($_SESSION['role'])&&$_SESSION['role']==='admin'; }
function isSeller(){ return isset($_SESSION['role'])&&$_SESSION['role']==='seller'; }
function isBuyer(){ return isset($_SESSION['role'])&&$_SESSION['role']==='buyer'; }
function uid(){ return $_SESSION['user_id']??0; }
function fp($n){ return '&#8377;'.number_format((float)$n,0); }
function timeLeft($end){
    $d=strtotime($end)-time();
    if($d<=0)return '<span style="color:#ff6b6b">Ended</span>';
    $days=floor($d/86400);$h=floor(($d%86400)/3600);$m=floor(($d%3600)/60);
    if($days>0)return "{$days}d {$h}h";
    if($h>0)return "{$h}h {$m}m";
    return "<span style='color:#f59e0b'>{$m}m</span>";
}
function timeLeftRaw($end){ $d=strtotime($end)-time(); return $d>0?$d:0; }
function addNotification($conn,$uid,$type,$msg,$link=''){
    $stmt=$conn->prepare("INSERT INTO notifications (user_id,type,message,link) VALUES (?,?,?,?)");
    $stmt->bind_param('isss',$uid,$type,$msg,$link);
    $stmt->execute();
}
function unreadNotifs($conn,$uid){
    $r=$conn->query("SELECT COUNT(*) c FROM notifications WHERE user_id=".intval($uid)." AND is_read=0");
    return $r?$r->fetch_assoc()['c']:0;
}
function initials($name){
    $parts=explode(' ',trim($name));
    $i=strtoupper(substr($parts[0],0,1));
    if(isset($parts[1]))$i.=strtoupper(substr($parts[1],0,1));
    return $i;
}
function auctionEmoji($type,$cat=''){
    $map=['Pickup Truck'=>'&#128667;','Heavy Truck'=>'&#128667;','Bus'=>'&#128652;','Car'=>'&#128664;','Van'=>'&#128656;','Full Truckload'=>'&#128230;','Container Freight'=>'&#128674;','Part Truckload'=>'&#128236;','Air Freight'=>'&#9992;'];
    return $map[$cat]??($type==='vehicle'?'&#128667;':'&#128230;');
}
