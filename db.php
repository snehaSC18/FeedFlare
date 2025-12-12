<?php
$DB_HOST = 'sql303.infinityfree.com';   // Your MySQL Hostname
$DB_USER = 'if0_40661579';      // Your MySQL Username
$DB_PASS = 'HVTm7a6Se4';       // Your MySQL Password
$DB_NAME = 'if0_40661579_firstTime';  // Your DB name

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($mysqli->connect_errno) {
    die("Database connection failed: " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8mb4");
?>
