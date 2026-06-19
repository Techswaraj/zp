<?php	

include_once("config.php");	
$result=mysql_query("SET NAMES utf8");
$query=mysql_query("SET NAMES utf8");
if(isset($_POST["recordToView"]) && strlen($_POST["recordToView"])>0)
{
$recordToView = $_POST["recordToView"];
$query = "SELECT  * FROM members WHERE userid = '".$recordToView."' LIMIT 1";
$result=mysql_query($query);  
 
			  
	while($rowItem = mysql_fetch_array($result)){
		$position = $rowItem["occupation"]; 
		$username = $rowItem["userName"]; 
		 $address = $rowItem["address"];     
	 
          
		} 
		
		echo $position;
		echo '`'.$username;
		echo '`'.$address;
		 
		 
		
}
else
{
echo "Invalid Operation";
}
 
?>