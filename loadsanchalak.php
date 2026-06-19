<?php
  require('config.php');
          
  if($_POST['action'] == "show")
  {     
     $id=$_POST['id'];
	 
	  $data=array();
	   $qry=mysql_query("SET NAMES utf8");
	  $sq="select * from sanchalak where sid='".$id."'";
	  $qry = mysql_query($sq);
	  while($row=mysql_fetch_array($qry))
	  {
	   $data['sname']=$row['sname'];
	   $data['phone']=$row['mobileno'];
	   $data['path']=$row['path'];
	  
	    $data['type']=$row['type'];
	  }
	  	echo json_encode($data);
	}
?>	
	