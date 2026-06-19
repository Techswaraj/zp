<?php
  require('config.php');
          
  if($_POST['action'] == "show")
  {     
     $id=$_POST['id'];
	 
	  $data=array();
	   $qry=mysql_query("SET NAMES utf8");
	  $sq="select * from vasulimonth where id='".$id."'";
	  $qry = mysql_query($sq);
	  while($row=mysql_fetch_array($qry))
	  {
	   $data['vasulimonth']=$row['vasulimonth'];
	 
	  }
	  	echo json_encode($data);
	}
?>	
	