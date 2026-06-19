<?php
include_once("config.php");	

$query=mysql_query("SET NAMES utf8");
if(isset($_POST["userid"]) && strlen($_POST["userid"])>0)
{
$userId = $_POST['userid'];
$path = $_POST['path'];
$query="update members set profilepic='".$path."' where userId='".$userId."'";
					$stmt = mysql_query($query);
	
				if(!$stmt){
					echo '0';
					}else{
					echo '1';
					}
}					

?>