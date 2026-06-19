<?php
     require('config.php');
  if($_POST['action'] == "Image")
	{
		$sql=mysql_query("SET NAMES utf8");
		$sql = "select path from gallery ";
		$qry = mysql_query($sql);
		$data = array();
        $i=1;
		while ($row = mysql_fetch_array($qry))
		 {  $path=$row['path'];
		 		$newpath=str_replace("../","", $path);
		 		if($i==1)
		 	{
		 		
		 	echo " <img src='".$newpath."' style='width: 299px;margin-top: 1px;margin-left: 1px;height: 270px;' onclick='redirecttogal()' id='myimg' >";
			echo "<input type='hidden' class='gal active' value='".$newpath."'>";
			}
			else
			{
				echo "<input type='hidden' class='gal' value='".$newpath."'>";
			}
			settype($i, 'int');
			$i++;
		 }

	}	
?>