<?php
$host = "localhost";
$user = "rsoa_rsoa340_50";
$pass = "123456";
$db   = "rsoa_rsoa340_50";

$conn = mysqli_connect($host, $user, $pass, $db);
if(!$conn){
    die("Database Connection Failed: ".mysqli_connect_error());
}
?>
