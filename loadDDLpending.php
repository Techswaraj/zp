<?php
			include_once("config.php");
			$userid1=$_POST['userid1'];
			$userid2=$_POST['userid2'];
			$sqlSelect=mysql_query("SET NAMES utf8");

			$sqlSelect = "SELECT * from members WHERE userType = 0 and userId!='1' and userId!='".$userid1."' and userId!='".$userid2."'";
echo "<option value='0'>-----Select-----</option>";
			$result=mysql_query($sqlSelect);
							
			while($rowCat =mysql_fetch_array($result))
			{
							
			echo "<option value='".$rowCat['userId']."'>".$rowCat["userName"]."</option>";
			}
?>