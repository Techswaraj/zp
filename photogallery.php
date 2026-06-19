<?php
  require('config1.php');
         
  if($_POST['action'] == "show")
  {    
	  $sq="select * from gallery " ;
	  $qry = $mysqli->query($sq);
	
	  while($row=$qry->fetch_assoc())
	  {
	   
		$newpath=str_replace("../demonstration/","",$row['path']);
		echo "<a href='".$newpath."' data-ngthumb='".$newpath."' data-ngdesc=''>".$row['descr']." </a>";
	  }
	
	}
?>	
	