<?php
  require('config.php');
          
  if($_POST['action'] == "show")
  {     
     $id=$_POST['id'];
	 
	  $data=array();
	   $qry=mysql_query("SET NAMES utf8");
	  $sq="select * from gallery where  imgid ='".$id."'";
	  $qry = mysql_query($sq);
	  while($row=mysql_fetch_array($qry))
	  {

	   $data['path']=$row['path'];
	  
	    $data['desc']=$row['descr'];
	  }
	  	echo json_encode($data);
	}
?>	
	