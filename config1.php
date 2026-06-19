<?php 
 $servername = "localhost";
$username = "zpuser";
$password = "Nagarzp@1990";
$db = "zp2";
// Create connection
$mysqli = new mysqli("localhost", $username, $password, $db);
						$mysqli -> set_charset("utf8");

// Check connection
if (!$mysqli) {
die("Connection failed: " . mysqli_connect_error());
}
//echo "Connected successfully";
?>