<?php	

include_once("config.php");	
$result=mysql_query("SET NAMES utf8");
$query=mysql_query("SET NAMES utf8");
if(isset($_POST["recordToView"]) && strlen($_POST["recordToView"])>0)
{
$recordToView = $_POST["recordToView"];
$query = " update  loanapplication set applicationstatus = 1 WHERE application_id = '".$recordToView."' ";
$result=mysql_query($query);  
 
			echo $recordToView; 
}
else
{
echo "Invalid Operation";
}
 
?>