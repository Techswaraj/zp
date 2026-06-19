<?php
  require('config.php');
          
  if($_POST['action'] == "show")
  {     
     $id=$_POST['id'];
	 
	  $data=array();
	   $qry=mysql_query("SET NAMES utf8");
	  $sq="select * from karmachari where kid='".$id."'";
	  $qry = mysql_query($sq);
	  while($row=mysql_fetch_array($qry))
	  {
	   $data['kname']=$row['kname'];
	   $data['path']=$row['path'];
	   $data['koccupation']=$row['koccupation'];
	   $data['mobileno']=$row['mobileno'];
	  }
	  	echo json_encode($data);
	}
?>	
	