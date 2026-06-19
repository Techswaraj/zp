<?php
			include_once("config.php");
	
			$sqlSelect=mysql_query("SET NAMES utf8");

			$sqlSelect = "SELECT * from members WHERE userType = 0 and userId!='1' ";
			$result=mysql_query($sqlSelect);
				echo "<option value='0'>-------निवडा--------</option>";		
			while($rowCat =mysql_fetch_array($result))
			{
							
		echo "<option value='".$rowCat['userId']."'>".$rowCat["userName"]."</option>";
			}
			if($_SESSION['id']!="")
				echo '`'.$_SESSION['id'];
				 $_SESSION['id']="";
?>
