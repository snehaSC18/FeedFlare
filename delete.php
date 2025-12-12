<?php
$ADMIN_USER='admin'; $ADMIN_PASS='password';
if (!isset($_SERVER['PHP_AUTH_USER'])||$_SERVER['PHP_AUTH_USER']!==$ADMIN_USER||$_SERVER['PHP_AUTH_PW']!==$ADMIN_PASS){
header('WWW-Authenticate: Basic realm="Feedback Admin"'); header('HTTP/1.0 401 Unauthorized'); exit("Auth required");}
require_once 'db.php';
$id=(int)($_GET['id']??0); if($id>0){ $stmt=$mysqli->prepare("DELETE FROM feedback WHERE id=?"); $stmt->bind_param('i',$id); $stmt->execute(); }
header("Location: admin.php"); exit; ?>