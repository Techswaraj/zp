<?php
session_start();
$path=$_POST['path'];
if( (isset($_SESSION['uid'])&& $_SESSION['uid']!="") || $path=="login.php")
{
 
	echo "1";
 
}
else
{
	echo "0";
}
?>