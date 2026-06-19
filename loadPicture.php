<?php
			include_once("config.php");
			$userId = $_POST['userId'];
			$sqlSelect=mysql_query("SET NAMES utf8");

			$sqlSelect = "SELECT * from members WHERE userType = 0 and userId!='1' and userId='".$userId."'";
			$result=mysql_query($sqlSelect);
						
			while($rowCat =mysql_fetch_array($result))
			{
							
					echo $rowCat["profilepic"];
			}
		
?>

