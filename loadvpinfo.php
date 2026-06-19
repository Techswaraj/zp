<?php
  require('config.php');
          
  if($_POST['action'] == "show")
  {     
     $id=$_POST['id'];
	 
	  $data=array();
	   $qry=mysql_query("SET NAMES utf8");
	  $sq="select * from  vasulipatrak where vid='".$id."'";
	  $qry = mysql_query($sq);
	  while($row=mysql_fetch_array($qry))
	  {
	   $data['dispname']=$row['dispname'];
	 $data['id']=$row['id'];
	 $data['path']=$row['path'];
	  }
	  	echo json_encode($data);
	}
?>	
	