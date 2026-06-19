<?php
session_start();
$host = "localhost";
$username = "zpuser";
$password = "Nagarzp@1990";
$database = "zp2"; 
//$conn = new mysqli($host, $username, $password, $database);
   $conn=mysql_connect($host,$username,$password);
mysql_select_db($database,$conn);
if ($conn->connect_error) {
	trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
}
?>

